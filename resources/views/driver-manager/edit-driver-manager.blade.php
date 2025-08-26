@extends('layouts.simple')

@section('css_before')
    <link rel="stylesheet" type="text/css" href="{{ asset('/js/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') }}" />
@endsection
@section('js_before')
    <script src="{{ asset('/js/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}" type="text/javascript"></script>
    <script>jQuery(function(){ Dashmix.helpers(['datepicker', 'select2']); });</script>
@endsection
@section('content')
<!-- Page Content -->
<div class="content">
    <!-- Quick Overview -->
    <h2 class="content-heading">
        <i class="fa fa-angle-right text-muted mr-1"></i> DRIVER MANAGER 
    </h2>
    <!-- END Quick Overview -->


    <h4 style="color: #707070; !important;">EDIT DRIVER MANAGER</h4>
        <div class="block block-rounded block-bordered text-left">
            <div class="block-content">
            <h6 class="text-left">Detail Driver</h6>
            <form method="POST" id="create-user-form" action="/driver-manager">
                @method('put')
                @csrf       
                <!-- Basic Elements -->
                                        
                    <input type="hidden"  name="id" value="{{ $value->driver_id }}" required>
                    <div class="form-group row">
                        <label class="col-sm-1 "></label>
                        <label class="col-sm-3 ">Name</label>
                        <div class="col-sm-6">
                            <input type="text" 
                                    class="form-control" 
                                    id="nama" 
                                    name="nama" 
                                    placeholder="Nama User" 
                                    value="{{ $value->user->name ?? old('nama') }}"
                                    minlength="3"
                                    maxlength="20"
                                    required>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-1 "></label>
                        <label class="col-sm-3">Email</label>
                        <div class="col-sm-6">
                            <input type="email" 
                                        class="form-control" 
                                        id="email" 
                                        name="email" 
                                        placeholder="Email" 
                                        value="{{ $value->user->email ?? old('email') }}"
                                        minlength="3"
                                        maxlength="100"
                                        pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$"
                                        required>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-1 "></label>
                        <label class="col-sm-3">Country</label>
                        <div class="col-sm-6">
                            <select class="js-select2 form-control" id="country" name="country" style="width: 100%;" data-placeholder="Pilih Brand" required>
                                @isset($country)
                                    @foreach($country as $countrys)
                                        <option value="{{$countrys->country_id}}" @if($countrys->country_id == $value->user->country_id) selected @endif>{{$countrys->name}}</option>
                                    @endforeach
                                @endisset
                            </select>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-1 "></label>
                        <label class="col-sm-3">Phone Number</label>
                        <div class="col-sm-6">
                            <input type="text" 
                                        class="form-control" 
                                        id="phone_number" 
                                        name="phone_number" 
                                        placeholder="Phone Number" 
                                        value="{{ $value->user->phone_number ?? old('phone_number') }}"
                                        minlength="3"
                                        maxlength="20"
                                        required>
                        </div>
                    </div>

                   

                    <div class="form-group row">
                        <label class="col-sm-1 "></label>
                        <label class="col-sm-3">Piusi Id</label>
                        <div class="col-sm-6">
                            <input type="number" 
                                    class="form-control input-number-only" 
                                    id="piusi_id" 
                                    name="piusi_id" 
                                    placeholder="Piusi ID" 
                                    value="{{ $value->piusi_id ?? old('piusi_id') }}"
                                    maxlength="45"
                                    required>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-1 "></label>
                        <label class="col-sm-3">Piusi Device</label>
                        <div class="col-sm-6">
                            <input type="number" 
                                    class="form-control input-number-only" 
                                    id="device_id" 
                                    name="device_id" 
                                    placeholder="Piusi Device" 
                                    value="{{ $value->device_id ?? old('device_id') }}"
                                    maxlength="45"
                                    required>
                        </div>
                    </div>

                    <div class="form-group">
                        <input type="submit" class="btn btn-primary btn-sm submit-loader" value="Save">
                        <a href="/driver-manager">
                            <input type="button" class="btn btn-primary btn-sm submit-loader" value="Batalkan">
                        </a>
                    </div>

                    <!-- END Input Grid Sizes -->
            </form>

        </div>

    </div>
</div>
<!-- END Page Content -->



<script type="text/javascript">
   
</script>

@endsection 
