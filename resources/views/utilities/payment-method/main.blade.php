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
        <i class="fa fa-angle-right text-muted mr-1"></i> PAYMENT METHOD SETTING / PAYMENT METHOD
    </h2>
    <!-- END Quick Overview -->
    <div class="block block-rounded invisible" data-toggle="appear">
        
        <div class="block-content">
            <h6 class="text-left">DAFTAR ALL PAYMENT METHOD</h6>
            <div class="form-group row">
                <div class="input-group col-md-8">
                    <a href="/utilities/payment-method/add" class="btn btn-success link-button exportOrderManager">
                        <i class="fa fa-plus"></i> Add Payment Method  
                    </a>
                    <div class="col-md-2">
                    
                    
                </div>
                <div class="col-md-12 text-right input-group-prepend">
                    
                </div>
                </div>
            </div>

            <div class="table-responsive">
                    <table id="table_form" class="table table-bordered table-striped table-vcenter js-dataTable-full-pagination" style="width:100%">
                    <thead class="text-center" >
                        <tr>
                            <th>Payment Method</th>
                            <th>Code</th>
                            <th>Icon</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($payment_method as $pm)

                        <tr>
                            <td>{!! $pm->name !!}</td>
                            <td class="text-center">{!! $pm->channel_code !!}</td>
                            <td class="text-center">
                                <img src="{!! $pm->icon !!}" alt="Icon" width="100" height="50">
                            </td>
                            <td class="text-center">{!! $pm->status == 1 ? 'Active' : 'Inactive' !!}</td>
                            <td class="text-center">
                                <a href="/utilities/payment-method/edit/{!! $pm->id !!}" class="btn btn-warning" data-toggle="tooltip" data-placement="top" title="Edit Payment Method">
                                    <i class="fa fa-pen"></i>
                                </a>
                                <button class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Delete Payment Method" onclick="deletePaymentMethod('{!! $pm->id !!}')">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </td>
                        </tr>

                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<!-- END Page Content -->



<script type="text/javascript">
    
    $( document ).ready(function() {
        var table = $('#table_form').DataTable();
    });

    function deletePaymentMethod(id) {
        Swal.fire({
            title: 'Confirmation',
            text: 'Do you want to delete this payment method?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes'
        }).then((result) => {
            /* Read more about isConfirmed, isDenied below */
            if (result.value) {
                window.location.href='/utilities/payment-method/delete/'+id;
            } 
        })
    }
    
</script>

@endsection 
