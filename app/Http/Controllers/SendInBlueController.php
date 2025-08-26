<?php

namespace App\Http\Controllers;

use App\Constants\Constant;
use App\Models\Users;
use App\Models\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use DB;


class SendInBlueController extends Controller
{

    public static function sendEmail($to, $subject, $html_string)
    {
        $url                        = env('SEND_IN_BLUE_API_BASE_URI'); 
        $api_key                    = env('SEND_IN_BLUE_API_KEY');
        $sender_email               = env('SEND_IN_BLUE_EMAIL');
        $sender_name                = env('SEND_IN_BLUE_NAME');

        $client                     = new \GuzzleHttp\Client();
        $to_baru                    = array(array('email'=> $to , 'name'=>'User'));

        $results                    = $client->request('POST', $url, 
                                    [
                                        'headers' => [
                                            "api-key"       => $api_key,
                                            "Content-Type"  => 'application/json',
                                            "Accept"        => 'application/json'
                                        ],
                                        'json' => [
                                            'sender' => [
                                                "name" => $sender_name,
                                                "email"=> $sender_email
                                            ],
                                            "to"          => $to_baru,
                                            'subject'     => $subject,
                                            'htmlContent' => $html_string,
                                        ]
                                    ]);
        $statusCode             = $results->getStatusCode();
        $content                = $results->getBody();
        
        return $statusCode;
    }
}
