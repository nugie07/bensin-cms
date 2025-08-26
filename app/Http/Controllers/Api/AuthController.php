<?php

namespace App\Http\Controllers\Api;

use App\Constants\Constant;
use App\Models\Users;
use App\Models\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Services\BCASDK\BCASDKPHP AS BCASDK;

use App\Http\Controllers\SendInBlueController;

class AuthController extends Controller
{
    function validateSignature(Request $request) 
    {
        $public_key_str = $request->public_key;
        $client_id = $request->client_id;
        $iso_time = $request->timestamp;
        $signature = $request->signature;

        $is_valid = false;
        $public_key = <<<EOF
        -----BEGIN PUBLIC KEY-----
        $public_key_str
        -----END PUBLIC KEY-----
        EOF;
        $algo = "SHA256";
        $dataToSign = $client_id . "|" . $iso_time;
		$is_valid = openssl_verify($dataToSign, base64_decode($signature), $public_key, $algo);
        //$is_valid = openssl_verify($dataToSign, hex2bin($signature), $public_key, $algo);
        if($is_valid == 1){
            $is_valid =  true;
        }
        return response()->json([
            'is_valid' => $is_valid
        ]);
    } 

    private function hashbody($body)
    {
        if (empty($body)) {
            $body = '';
        } else {
            //$toStrip = [" ", "\r", "\n", "\t"];
            //$body = str_replace($toStrip, '', $body);
        }
        return strtolower(hash('sha256', $body));
    }

    private function getRelativeUrl($url)
    {
        $path = parse_url($url, PHP_URL_PATH);
        if (empty($path)) {
            $path = '/';
        }

        $query = parse_url($url, PHP_URL_QUERY);
        if ($query) {
            parse_str($query, $parsed);
            ksort($parsed);
            $query = '?' . http_build_query($parsed);
        }
        $formatedUrl = $path . $query;
        return $formatedUrl;
    }

    public function generateServiceSignature($client_secret, $method,$url, $auth_token, $isoTime, $bodyToHash = [])
    {
        $hash = hash("sha256", "");
        if (is_array($bodyToHash)) {
            $encoderData = json_encode($bodyToHash, JSON_UNESCAPED_SLASHES);
            $hash = $this->hashbody($encoderData);
        }
        
        $stringToSign = $method.":".$this->getRelativeUrl($url) . ":" . $auth_token . ":" . $hash . ":" . $isoTime;
        $signature = base64_encode(hash_hmac('sha512', $stringToSign, $client_secret, true));
		//$signature = hash_hmac('sha512', $stringToSign, $client_secret, false);
        return $signature;
    }

    public function validateServiceSignature(Request $request){
        // dd($request->signature);

        $postData = json_decode($request->getContent());
        $client_secret = $request->client_secret;
        $method = "POST";
        $url = $postData->url;
        $auth_token = $request->token;
        $isoTime = $request->timestamp;
        $bodyToHash = $request->body;
        $signature = $request->signature;

        $is_valid = false;
        $signatureStr = $this->generateServiceSignature($client_secret, $method,$url, $auth_token, $isoTime, (array) $postData->body);
       
        if(strcmp($signatureStr, $signature) == 0){
            $is_valid = true;
        }
        return response()->json([
            'is_valid' => $is_valid
        ]);
    }

    public function generateSignature(Request $request){
        
        $client_secret = $request->client_secret;
        $method = "POST";
        $url = $request->current_url;
        $auth_token = $request->token;
        $isoTime = $request->timestamp;
        $bodyToHash = $request->body;
        $signature = $request->signature;

        $is_valid = false;
        $signatureStr = $this->generateServiceSignature($client_secret, $method,$url, $auth_token, $isoTime, $bodyToHash);
        return response()->json([
            'signature' => $signatureStr
        ]);
    }
}