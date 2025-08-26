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
        <i class="fa fa-angle-right text-muted mr-1"></i> CMS USER MANAGER 
    </h2>
    <!-- END Quick Overview -->


    <h4 style="color: #707070; !important;">EDIT CMS USER MANAGER</h4>
        <div class="block block-rounded block-bordered text-left">
            <div class="block-content">
            <h6 class="text-left">Produk Information</h6>
            <form method="POST" id="create-user-form" action="/cms-user-manager">
                @method('put')
                @csrf       
                <!-- Basic Elements -->
                                        
                    <input type="hidden"  name="id" value="{{ $value->user_id }}" required>
                    <div class="form-group row">
                        <label class="col-sm-1 "></label>
                        <label class="col-sm-3 ">Name</label>
                        <div class="col-sm-6">
                            <input type="text" 
                                    class="form-control" 
                                    id="nama" 
                                    name="nama" 
                                    placeholder="Nama User" 
                                    value="{{ $value->name ?? old('nama') }}"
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
                                        value="{{ $value->email ?? old('email') }}"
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
                                        <option value="{{$countrys->country_id}}" @if($countrys->country_id == $value->country_id) selected @endif>{{$countrys->name}}</option>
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
                                        value="{{ $value->phone_number ?? old('phone_number') }}"
                                        minlength="3"
                                        maxlength="20"
                                        required>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-1 "></label>
                        <label class="col-sm-3">Password</label>
                        <div class="col-sm-6">
                            <input type="password" 
                                        class="form-control" 
                                        id="password" 
                                        name="password" 
                                        placeholder="Password" 
                                        value="{{ old('password') }}"
                                        minlength="3"
                                        maxlength="6"
                                        required>
                        </div>
                    </div>

                    <div class="form-group">
                        <input type="submit" class="btn btn-primary btn-sm submit-loader" value="Save">
                        <a href="/cms-user-manager">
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
