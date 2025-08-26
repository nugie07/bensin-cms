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
        <i class="fa fa-angle-right text-muted mr-1"></i> PAYMENT METHOD SETTING
    </h2>
    <!-- END Quick Overview -->
    <div class="block block-rounded">
        
        <div class="block-content">
            <h6 class="text-left mb-3">DAFTAR ALL PAYMENT METHOD CATEGORY</h6>
            <div class="row mb-3">
                    <div class="col-md-12">
                        <button class="btn btn-success w-100" data-bs-toggle="modal" data-bs-target="#addPaymentMethodCategory">
                            <i class="fas fa-plus"></i> Add Payment Method Category  
                        </button>
                    </div>
            </div>

            <div class="table-responsive">
                <table id="table_form" class="table table-bordered table-striped table-vcenter" style="width:100%">
                    <thead class="text-center" >
                        <tr>
                            <th>Payment Method Category</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($payment_method_category as $pmc)

                        <tr>
                            <td>{!! $pmc->payment_method_category !!}</td>
                            <td class="text-center">
                                <a href="/utilities/payment-method/{!! $pmc->id !!}" class="btn btn-success" data-toggle="tooltip" data-placement="top" title="Payment Method">
                                    <i class="fa fa-cash-register"></i>
                                </a>
                                <button class="btn btn-warning" data-toggle="tooltip" data-placement="top" title="Edit Payment Method Category" onclick="showModalEdit('{!! $pmc->id !!}', '{!! $pmc->payment_method_category !!}')">
                                    <i class="fa fa-pen"></i>
                                </button>
                                <button href="#" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Delete Payment Method Category" onclick="deletePaymentMethod('{!! $pmc->id !!}')">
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
<!-- Modal -->
<div class="modal fade" id="addPaymentMethodCategory" tabindex="-1" role="dialog" aria-labelledby="addPaymentMethodCategoryLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addPaymentMethodCategoryLabel">ADD PAYMENT METHOD CATEGORY</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="/utilities/payment-method-setting/save" method="POST">
                    @csrf 
                    <div class="form-group">
                        <label for="payment_method_category">Payment Method Category</label>
                        <input type="text" class="form-control" name="payment_method_category" id="payment_method_category" required>
                    </div>
                    <hr>
                    <div class="form-group">
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editPaymentMethodCategory" tabindex="-1" role="dialog" aria-labelledby="editPaymentMethodCategoryLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editPaymentMethodCategoryLabel">EDIT PAYMENT METHOD CATEGORY</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="/utilities/payment-method-setting/update" method="POST">
                    @csrf 
                    <div class="form-group">
                        <label for="payment_method_category">Payment Method Category</label>
                        <input type="hidden" name="id" id="id">
                        <input type="text" class="form-control" name="payment_method_category" id="payment_method_category" required>
                    </div>
                    <hr>
                    <div class="form-group">
                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-success">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- END Page Content -->



<script type="text/javascript">
    
    $( document ).ready(function() {
        var table = $('#table_form').DataTable();
    });

    function showModalEdit(id, payment_method_category) {
        $('#editPaymentMethodCategory').on('shown.bs.modal', function() {
            $('#editPaymentMethodCategory input#id').val(id);
            $('#editPaymentMethodCategory input#payment_method_category').val(payment_method_category);
        })

        $('#editPaymentMethodCategory').modal('show');
    }

    function deletePaymentMethod(id) {
        Swal.fire({
            title: 'Confirmation',
            text: 'Do you want to delete this payment method category?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes'
        }).then((result) => {
            /* Read more about isConfirmed, isDenied below */
            if (result.value) {
                window.location.href='/utilities/payment-method-setting/delete/'+id;
            } 
        })
    }
</script>

@endsection 
