<?php

namespace App\Http\Controllers;

use App\Constants\Constant;
use App\Integration\AutocompleteHandler;
use App\Models\Uma\UmaTblUser;
use App\Models\Dma\DmaTblDriver;
use App\Models\Dma\DmaTblDriverSetting;
use App\Models\Gco\GcoTblCountry;
use App\Models\Gco\GcoTblFuelType;
use App\Models\Gco\GcoTblSellerFuel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use DataTables;
use DB;
use App\Services\HashPassword;
use App\Services\TelegramService;
use Symfony\Component\HttpFoundation\JsonResponse;

class DriverManagerController extends Controller
{

    private $hashPasswordService;
    private $telegramService;
    private $googleAutocomplete;

    public function __construct(AutocompleteHandler $googleAutocomplete)
    {
        $this->hashPasswordService = new HashPassword();
        $this->telegramService = new TelegramService();
        $this->googleAutocomplete = $googleAutocomplete;
    }

    public function index()
    {
        $product    = GcoTblFuelType::get();
        return view('driver-manager.main')
            ->with('product', $product);
    }

    public function settingProduk(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $driverSetting = DmaTblDriverSetting::where('driver_id', $id)->first();

            if ($driverSetting === null) {
                $driverSetting = new DmaTblDriverSetting();
            }

            $driverSetting->is_station = $request->is_station;
            $driverSetting->driver_id = $id;
            $driverSetting->standby_start_time = date('Y-m-d H:i:s', strtotime($request->standby_start_time));
            $driverSetting->standby_end_time = date('Y-m-d H:i:s', strtotime($request->standby_end_time));
            $driverSetting->latitude = $request->latitude;
            $driverSetting->longitude = $request->longitude;
            $driverSetting->address = $request->address;
            $driverSetting->product_id = $request->product_id;
            $driverSetting->save();

            $driver = DmaTblDriver::find($id);
            $driver->latitude = $request->latitude;
            $driver->longitude = $request->longitude;
            $driver->save();

            DB::commit();
            Session::flash('success', 'Setting Driver Sukses');
            return redirect('driver-manager');
        } catch (\Throwable $th) {
            DB::rollBack();
            Session::flash('error', 'Setting Driver Gagal');
            return redirect('driver-manager');
        }
    }

    public function getProdukSetting($id)
    {
        $driver_setting = DmaTblDriverSetting::where('driver_id', $id)->first();
        $driver_setting->standby_end_time = date('H:i', strtotime($driver_setting->standby_end_time));
        $driver_setting->standby_start_time = date('H:i', strtotime($driver_setting->standby_start_time));
        return response()->json($driver_setting);
    }

    public function getData(Request $request)
    {
        $columns = array(
            0 => 'uma.uma_tbl_user.name',
            1 => 'uma.uma_tbl_user.email',
            2 => 'gco.gco_tbl_country.name',
            3 => 'uma.uma_tbl_user.phone_number'
        );

        $namaOrder      = $columns[$request->input('order.0.column')];
        $ordering       = $request->input('order.0.dir');
        $limit          = $request->input('length');
        $start          = $request->input('start');
        $search         = $request->search;
        $filter         = $request->filter;

        $response        = DmaTblDriver::select("*")
            ->with('user', 'product_driver');

        if ($request->get('search') != '') {
            $response   = $response->where(function ($query) use ($search) {
                $query->orwhereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%')
                        ->orWhere('phone_number', 'ilike', '%' . $search . '%')
                        ->orwhereHas('country', function ($x) use ($search) {
                            $x->where("name", "like", "%" . $search . "%");
                        });
                });

                $query->orwhereHas('product_driver', function ($q) use ($search) {
                    $q->whereHas('product', function ($x) use ($search) {
                        $x->where("name", "like", "%" . $search . "%");
                    });
                });
            });
        }

        $response = $response->latest()->get();
        return DataTables::of($response)
            ->editColumn('created_at', function ($response) {
                return date('d-m-Y H:i:s', strtotime($response->created_at));
            })
            ->editColumn('updated_at', function ($response) {
                return date('d-m-Y H:i:s', strtotime($response->updated_at));
            })
            ->addColumn('status_keterangan', function ($row) {
                $status = '';
                // tambahan untuk edit
                if ($row->is_delete == '0') {
                    $status = "ACTIVE";
                } else {
                    $status = "INACTIVE";
                }
                return $status;
            })
            ->addColumn('action', function ($row) {
                $action_text        = '';
                $data_id_product       = $row->product_driver->product_id ?? '';
                $action_text        = $action_text . '<button type="button" class="btn btn-sm link-button" onclick="modalEdit(' . $row->driver_id . ',' . $data_id_product . ')">
                                            <i class="fa fa-snowflake"></i>
                                        </button>
                                        <a href="/driver-manager/edit-driver-manager/' . $row->driver_id . '">
                                            <button type="button" class="btn btn-sm btn link-button" data-toggle="tooltip" data-placement="top" title="Edit">
                                                <i class="fa fa-pencil-alt" style="color:#1b3759;"></i>
                                            </button>
                                        </a>
                                        <a href="/driver-manager/reset-pin-driver/' . $row->driver_id . '">
                                            <button type="button" class="btn btn-sm btn link-button" data-toggle="tooltip" data-placement="top" title="Reset Pin">
                                                <i class="fa fa-lock" style="color:#1b3759;"></i>
                                            </button>
                                        </a>
                                        <a href="javascript:void(0)"
                                            data-href="/driver-manager/delete-driver-manager/' . $row->driver_id . '"
                                            data-good=""
                                            data-toggle="modal"
                                            data-target="#delete-driver-manager">
                                            <button type="button" class="btn btn-sm" data-toggle="tooltip" data-placement="top" title="Delete">
                                                <i class="fa fa-trash-alt" style="color:red;"></i>
                                            </button>
                                        </a>';
                return $action_text;
            })
            ->rawColumns(['action'])
            ->make(true);
    }


    public function formAdd()
    {
        $country = GcoTblCountry::get();
        return view('driver-manager.add-driver-manager')
            ->with('country', $country);
    }

    public function productDriver(Request $request)
    {
        try {

            DB::beginTransaction();
            $cek_data = DmaTblDriverSetting::where('driver_id', $request->driver_id)
                ->first();

            if ($cek_data !== null) {
                $cek_data->update([
                    'product_id'            => $request->product_id,
                ]);
            } else {
                $response = DmaTblDriverSetting::create([
                    'driver_id'             => $request->driver_id,
                    'product_id'            => $request->product_id,
                ]);
            }

            DB::commit();
            Session::flash('success', "Update Sukses!");
            return redirect('driver-manager');
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::info('ERROR UPDATE DATA PRODUCT ' . $th);
            Session::flash('error', "Update Gagal!");
            return redirect('driver-manager');
        }
    }

    public function saveData(Request $request)
    {
        try {
            $password       = '1234';
            $login          = $this->hashPasswordService->hashPassword($password);

            if ($login->status == false) {
                Session::flash('error', $login->message);
                return redirect('driver-manager/reset-pin-driver/' . $request->id);
            }

            $password       = $login->data;

            DB::beginTransaction();
            $response = UmaTblUser::create([
                'name'                  => $request->nama,
                'role_id'               => Constant::DRIVER,
                'country_id'            => $request->country,
                'email'                 => $request->email,
                'phone_number'          => $request->phone_number,
                'platform_id'           => Constant::PLATFORM_SATU,
                'password'              => $password,
                'status'                => Constant::STATUS_ACTIVE
            ]);

            $drivers = DmaTblDriver::create([
                'user_id'               => $response->user_id,
                'attend'                => "0",
                'available'             => true,
                'piusi_id'              => $request->piusi_id,
                'device_id'             => $request->device_id
            ]);

            // $login          = $this->telegramService->bothTelegram("Sukses simpan driver :".$request->email." password : 1234");

            DB::commit();
            Session::flash('success', "Insert Sukses!");
            return redirect('driver-manager');
        } catch (\Throwable $th) {
            DB::rollBack();
            Session::flash('error', "Insert Gagal!");
            return redirect('driver-manager/add-driver-manager')->withInput();
        }
    }

    public function formEdit($id)
    {
        $driverData     = DmaTblDriver::where('driver_id', $id)
            ->first();

        if (empty($driverData)) {
            Session::flash('error', "Data driver tidak ditemukan");
            return redirect('driver-manager');
        }

        $detail         = DmaTblDriver::where('driver_id', $id)
            ->with('user')
            ->first();

        $country = GcoTblCountry::get();
        return view('driver-manager.edit-driver-manager')
            ->with('country', $country)
            ->with('value', $detail);
    }

    public function formEditPin($id)
    {
        $driverData     = DmaTblDriver::where('driver_id', $id)
            ->first();

        if (empty($driverData)) {
            Session::flash('error', "Data driver tidak ditemukan");
            return redirect('driver-manager');
        }

        $detail         = DmaTblDriver::where('driver_id', $id)
            ->with('user')
            ->first();

        return view('driver-manager.reset-pin-driver-manager')
            ->with('value', $detail);
    }


    public function editData(Request $request)
    {
        try {

            DB::beginTransaction();

            $driver  = DmaTblDriver::where('driver_id', $request->id)->first();
            $driver->update([
                'user_id'               => $driver->user_id,
                'piusi_id'              => $request->piusi_id,
                'device_id'             => $request->device_id
            ]);

            $detail = UmaTblUser::where('user_id', $driver->user_id)->first();
            $detail->update([
                'name'                  => $request->nama,
                'country_id'            => $request->country,
                'email'                 => $request->email,
                'phone_number'          => $request->phone_number
            ]);

            DB::commit();
            Session::flash('success', "Update Sukses!");
            return redirect('driver-manager');
        } catch (\Throwable $th) {
            DB::rollBack();
            Session::flash('error', "Update Gagal!");
            return redirect('driver-manager/edit-driver-manager/' . $request->id)->withInput();
        }
    }

    public function editPin(Request $request)
    {


        try {

            DB::beginTransaction();

            $login          = $this->hashPasswordService->hashPassword($request->pin);
            $password       = '';
            if ($login->status == false) {
                Session::flash('error', $login->message);
                return redirect('driver-manager/reset-pin-driver/' . $request->id);
            }

            $password       = $login->data;
            $driver  = DmaTblDriver::where('driver_id', $request->id)->first();
            $detail  = UmaTblUser::where('user_id', $driver->user_id)->first();

            $detail->update([
                'password'              => $password
            ]);

            // $login          = $this->telegramService->bothTelegram("Sukses mengubah password " . $request->pin);

            DB::commit();
            Session::flash('success', "Update Pin Sukses!");
            return redirect('driver-manager');
        } catch (\Throwable $th) {
            DB::rollBack();
            Session::flash('error', "Update Gagal!" . $th);
            return redirect('driver-manager/edit-driver-manager/' . $request->id)->withInput();
        }
    }



    public function deleteData($id)
    {

        try {

            DB::beginTransaction();
            $driver                     = DmaTblDriver::find($id);
            $response                   = UmaTblUser::find($driver->user_id);

            $response->update([
                'is_delete'     => Constant::DELETE_IS_DELETE,
            ]);

            $response->delete();

            DB::commit();
            Session::flash('success', 'Delete Data Sukses');
            return redirect('driver-manager');
        } catch (\Throwable $th) {
            DB::rollBack();
            Session::flash('error', 'Delete Data Gagal');
            return redirect('driver-manager');
        }
    }

    public function getPlaceId(Request $request): JsonResponse
    {
        return $this->googleAutocomplete->placeId($request->inputData);
    }

    public function findAddressBasedOnPlaceId(Request $request): JsonResponse
    {
        return $this->googleAutocomplete->addressBasedOnPlaceId($request->placeId);
    }
}
