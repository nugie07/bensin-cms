<?php

namespace App\Http\Controllers;

use App\Models\Gco\GcoTblPaymentMethodCategory;
use App\Models\Gco\GcoTblPaymentMethod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use DB;
use Carbon\Carbon;

class UtilitiesController extends Controller 
{
    public function paymentMethodSetting()
    {
        $data['payment_method_category'] = GcoTblPaymentMethodCategory::all();

        return view('utilities.payment-method-setting.main')->with($data);
    }

    public function paymentMethod()
    {
        $data['payment_method'] = GcoTblPaymentMethod::where('is_delete', 0)->get();
        return view('utilities.payment-method.main')->with($data);
    }

    public function addPaymentMethod(Request $request)
    {
        return view('utilities.payment-method.add');
    }

    public function savePaymentMethod(Request $request)
    {        
        DB::beginTransaction();
        try {

            $path = $request->file('icon-file')->store('public/payment-method-icons');
            $url = ENV('APP_URL') . Storage::url($path);

            $paymentMethod = new GcoTblPaymentMethod();
            // $paymentMethod->category_id = $request->category_id;
            $paymentMethod->name = $request->name;
            $paymentMethod->channel_code = $request->code;
            $paymentMethod->currency = $request->currency;
            $paymentMethod->status = 1;
            $paymentMethod->icon = $url;
            $paymentMethod->save();

            DB::commit();
            return redirect("/utilities/payment-method")
                ->with('success', 'Sukses menyimpan payment method')
                ->withInput();
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::debug('ERROR MENYIMPAN PAYMENT METHOD ' . $request->name. '\n'. $th);
            return back()
                ->with('error', 'Error ketika menyimpan payment method');
        }
    }

    public function editPaymentMethod(Request $request, $id)
    {
        $data['payment_method'] = GcoTblPaymentMethod::find($id);

        return view('utilities.payment-method.edit')->with($data);
    }

    public function updatePaymentMethod(Request $request)
    {        
        DB::beginTransaction();
        try {

            if ($request->file('icon-file') !== null) {
                $path = $request->file('icon-file')->store('public/payment-method-icons');
                $url = ENV('APP_URL') . Storage::url($path);
            } else {
                $url = $request->icon;
            }            

            $paymentMethod = GcoTblPaymentMethod::find($request->id);
            $paymentMethod->category_id = $request->category_id;
            $paymentMethod->name = $request->name;
            $paymentMethod->channel_code = $request->code;
            $paymentMethod->currency = $request->currency;
            $paymentMethod->status = 1;
            $paymentMethod->icon = $url;
            $paymentMethod->save();

            DB::commit();
            return redirect("/utilities/payment-method/{$request->category_id}")
                ->with('success', 'Sukses mengupdate payment method')
                ->withInput();
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::debug('ERROR MENGUPDATE PAYMENT METHOD ' . $request->name. '\n'. $th);
            return back()
                ->with('error', 'Error ketika mengupdate payment method');
        }
    }

    public function deletePaymentMethod($id)
    {
        DB::beginTransaction();
        try {
            $paymentMethod = GcoTblPaymentMethod::find($id);
            $paymentMethod->is_delete = 1;
            $paymentMethod->delete_time = Carbon::now();
            $paymentMethod->save();

            DB::commit();
            return redirect("/utilities/payment-method/{$paymentMethod->category_id}")
                ->with('success', 'Sukses menghapus payment method')
                ->withInput();
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::debug('ERROR MENGHAPUS PAYMENT METHOD ' . $id. '\n'. $th);
            return back()
                ->with('error', 'Error ketika menghapus payment method');
        }
    }

    public function savePaymentMethodSetting(Request $request)
    {
        DB::beginTransaction();
        try {
            $pmc = new GcoTblPaymentMethodCategory();
            $pmc->payment_method_category = $request->payment_method_category;
            $pmc->save();

            DB::commit();
            return redirect("/utilities/payment-method-setting")
                ->with('success', 'Sukses menambahkan kategori payment method')
                ->withInput();
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::debug('ERROR MENAMBAH PAYMENT METHOD CATEGORY ');
            return back()
                ->with('error', 'Error ketika menambah payment method category');
        }
    }

    public function updatePaymentMethodSetting(Request $request)
    {
        DB::beginTransaction();
        try {
            $pmc = GcoTblPaymentMethodCategory::find($request->id);
            $pmc->payment_method_category = $request->payment_method_category;
            $pmc->save();

            DB::commit();
            return redirect("/utilities/payment-method-setting")
                ->with('success', 'Sukses mengupdate kategori payment method')
                ->withInput();
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::debug('ERROR MENGUPDATE PAYMENT METHOD CATEGORY ');
            return back()
                ->with('error', 'Error ketika mengupdate payment method category');
        }
    }

    public function deletePaymentMethodSetting($id)
    {
        DB::beginTransaction();
        try {
            $pmc = GcoTblPaymentMethodCategory::find($id);
            $pmc->is_delete = 1;
            $pmc->delete_time = Carbon::now();
            $pmc->save();

            DB::commit();
            return redirect("/utilities/payment-method/{$pmc->category_id}")
                ->with('success', 'Sukses menghapus payment method category')
                ->withInput();
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::debug('ERROR MENGHAPUS PAYMENT METHOD ' . $id. '\n'. $th);
            return back()
                ->with('error', 'Error ketika menghapus payment method category');
        }
    }
}
