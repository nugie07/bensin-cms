@extends('layouts.simple')
@section('css_before')
    <link rel="stylesheet" href="{{ asset('/js/plugins/select2/css/select2.min.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('/js/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') }}" />
@endsection
@section('js_before')
    <script src="{{ asset('/js/plugins/select2/js/select2.full.min.js') }}"></script>
    <script src="{{ asset('/js/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}" type="text/javascript"></script>
    <script>jQuery(function(){ Dashmix.helpers(['datepicker', 'select2']); });</script>
@endsection
@section('content')
<!-- Page Content -->
<div class="content">
    <!-- Quick Overview -->
    <h2 class="content-heading">
        <i class="fa fa-angle-right text-muted mr-1"></i> PAYMENT METHOD SETTING / PAYMENT METHOD / ADD
    </h2>
    <!-- END Quick Overview -->
    <div class="block block-rounded invisible" data-toggle="appear">
        
        <div class="block-content">
            <h6 class="text-left">ADD PAYMENT METHOD</h6>
            <hr>
            <form action="/utilities/payment-method/save" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group row">
                    <div class="col-md-3">
                        <label for="">Payment Method Name</label>
                    </div>
                    <div class="col-md-9">
                        <input type="text" class="form-control" id="name" name="name" value="" required>
                    </div>                    
                </div>
                <div class="form-group row">
                    <div class="col-md-3">
                        <label for="">Code</label>
                    </div>
                    <div class="col-md-9">
                        <input type="text" class="form-control" id="code" name="code" value="" required>
                    </div>                    
                </div>
                <div class="form-group row">
                    <div class="col-md-3">
                        <label for="">Currency</label>
                    </div>
                    <div class="col-md-9">
                        <input type="text" class="form-control" id="currency" name="currency" value="IDR" required>
                    </div>                    
                </div>
                <div class="form-group row">
                    <div class="col-md-3">
                        <label for="">Icon</label>
                    </div>
                    <div class="col-md-9">
                        <input type="file" class="form-control" id="icon-file" name="icon-file" required>
                    </div>                    
                </div>
                <hr>
                <div class="form-group row">
                    <div class="col-md-12 text-right">
                        <button class="btn btn-danger">Cancel</button>
                        <button class="btn btn-primary" type="submit">Save</button>
                    </div>              
                </div>
            </form>
        </div>
    </div>
</div>
<!-- END Page Content -->



<script type="text/javascript">
    
    $( document ).ready(function() {
        var table = $('#table_form').DataTable();
    })

    
</script>

@endsection 
