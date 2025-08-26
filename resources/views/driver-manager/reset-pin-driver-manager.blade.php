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


    <h4 style="color: #707070; !important;">RESET PASSWORD</h4>
        <div class="block block-rounded block-bordered text-left">
            <div class="block-content">
            <h6 class="text-left">Detail Driver</h6>
            <form method="POST" id="create-user-form" action="/driver-manager/save-pin">
                @method('put')
                @csrf       
                <!-- Basic Elements -->
                                        
                    <input type="hidden"  name="id" value="{{ $value->driver_id }}" required>
                    <div class="form-group row">
                        <label class="col-sm-1 "></label>
                        <label class="col-sm-3 ">Name Driver</label>
                        <div class="col-sm-6">{{ $value->user->name ?? old('nama') }}</div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-1 "></label>
                        <label class="col-sm-3">New Pin</label>
                        <div class="col-sm-6">
                            <input type="text" maxlength="4" minlength="4" class="form-control input-number-only form-control-lg py-3 text-center" 
                                id="pin" name="pin" placeholder="xxxx" value="{{ old('pin') }}">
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



<script src="{{ asset('/js/custom/gco/cukx-validate.js') }}" type="text/javascript"></script> 
<script type="text/javascript">
</script>

@endsection 
