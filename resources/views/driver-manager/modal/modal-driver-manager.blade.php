<!-- Modal Setting Product -->
<div class="modal fade " id="setting-produk" tabindex="-1" role="dialog" aria-labelledby="myModalAdd" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent mb-0">
                <div class="block-header bg-primary text-center wd100">
                    <!-- <i class="fa fa-exclamation-triangle fa"></i>&nbsp; -->
                    <h3 class="block-title">Setting Produk</h3>
                    <!-- <div class="block-options">
                        <button type="button" class="btn-block-option" data-dismiss="modal" aria-label="Close">
                            <i class="fa fa-fw fa-times"></i>
                        </button>
                    </div> -->
                </div>
                <div class="block-content">
                    <!-- Basic Elements -->
                    <form action="" method="POST" id="form-setting-produk">
                        @method('PUT')
                        @csrf
                        <div class="mb-3">
                            <label for="fuel_type" class="form-label">Produk</label>
                            <select name="product_id" id="product_id" class="form-control" required>
                                @foreach ($product as $f)
                                    <option value="{!! $f->id !!}">{!! $f->name !!}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="fuel_type" class="form-label">Tipe Operasional</label>
                            <select name="is_station" id="is_station" class="form-control" required>
                                <option value="0">Mobile</option>
                                <option value="1">Station</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="fuel_type" class="form-label">Jam Operasional</label>
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="time" name="standby_start_time" id="standby_start_time"
                                        format="hh:mm" class="form-control" required placeholder="From">
                                </div>
                                <div class="col-md-6">
                                    <input type="time" name="standby_end_time" id="standby_end_time"
                                        class="form-control" placeholder="To" required>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="fuel_type" class="form-label">Alamat</label>
                            <input type="text" name="address" id="address"
                                class="form-control ui-widget autocomplete-google" required>
                        </div>
                        <div class="mb-3">
                            <label for="fuel_type" class="form-label">Titik Koordinat</label>
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="text" name="latitude" id="latitude" class="form-control"
                                        placeholder="Latitude" required readonly>
                                </div>
                                <div class="col-md-6">
                                    <input type="text" name="longitude" id="longitude" class="form-control"
                                        placeholder="Longitude" required readonly>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3 text-right">
                            <button class="btn btn-danger" type="button" onclick="closeProdukSetting()">Cancel</button>
                            <button class="btn btn-primary">Save</button>
                        </div>
                    </form>
                    <!-- END Input Grid Sizes -->
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Modal -->


<!-- Modal Delete User -->
<div class="modal fade " id="delete-driver-manager" tabindex="-1" role="dialog" aria-labelledby="myModalAdd"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="block block-themed block-transparent mb-0">
                <div class="block-header bg-primary text-center wd100">
                    <!-- <i class="fa fa-exclamation-triangle fa"></i>&nbsp; -->
                    <h3 class="block-title text-center">Peringatan!</h3>
                    <!-- <div class="block-options">
                        <button type="button" class="btn-block-option" data-dismiss="modal" aria-label="Close">
                            <i class="fa fa-fw fa-times"></i>
                        </button>
                    </div> -->
                </div>
                <div class="block-content">
                    <!-- Basic Elements -->
                    <div class="row push">
                        <div class="col-lg-8 col-xl-12  float-center">
                            <p class="text-justify">Lanjutkan proses delete data ini ?</p>
                            <div class="form-group text-center wd100">
                                <a class="btn btn-outline-primary w-50 btn-delete link-button">Simpan</a>
                                <!-- <button type="button" class="btn btn-outline-primary" data-dismiss="modal" aria-label="Close">Close</button> -->
                            </div>
                        </div>
                    </div>
                    <!-- END Input Grid Sizes -->
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Modal -->


<script type="text/javascript">
    $(document).ready(function() {
        // delete modal
        $('#delete-driver-manager').on('show.bs.modal', function(e) {
            $(this).find('.btn-delete').attr('href', $(e.relatedTarget).data('href'));
            $(this).find('.user-name').text("");
            $(this).find('.user-name').append($(e.relatedTarget).data('good'));
        });

    });
</script>


<!-- Edit Modal -->
<form id="form-edit" action="driver-manager/product-driver" method="POST" autocomplete="off">
    @method('PUT')
    @csrf


    <div class="modal" id="modal-edit" role="dialog" aria-labelledby="modal-edit" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="block block-themed block-transparent mb-0">
                    <div class="block-header bg-primary">
                        <h3 class="block-title">Edit Driver Product</h3>
                        <div class="block-options">
                            <button type="button" class="btn-block-option" data-dismiss="modal" aria-label="Close">
                                <i class="fa fa-fw fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <div class="block-content">
                        <div class="form-group row">
                            <label class="col-sm-4">
                                Status Penanganan
                            </label>
                            <div class="col-sm-8">
                                <input type="hidden" name="driver_id" id="driver_id">
                                <select class="form-control js-select2" id="product_id" name="product_id"
                                    style="width:100%">
                                    <option value="" hidden>Please Select</option>
                                    @if (isset($product))
                                        @foreach ($product as $prod)
                                            <option value="{{ $prod->id }}">{{ $prod->name }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="block-content block-content-full text-right bg-light">
                        <button type="button" class="btn btn-sm btn-light" data-dismiss="modal">Back</button>
                        <button type="submit" class="btn btn-sm btn-success">Save</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<script src="{{ asset('/js/plugins/select2/js/select2.full.min.js') }}"></script>
<script>
    jQuery(function() {
        Dashmix.helpers(['select2']);
    });
</script>

<script type="text/javascript">
    $('#form-edit').validate({
        errorClass: "is-invalid text-danger",
        errorPlacement: function(err, elm) {
            err.appendTo(elm.parent());
        },
        rules: {
            driver_id: {
                required: true,
            },
            status_penanganan: {
                required: true,
            },
        },
        messages: {},
        submitHandler: function(form) {
            loaderOn();
            form.submit();
        },
    });
</script>

<style>
    .ui-autocomplete {
        z-index: 1051 !important;
        position: absolute;
    }
</style>

<script type="text/javascript">
    $(document).ready(function() {
        $(".autocomplete-google").autocomplete({
            source: function(request, response) {
                $.ajax({
                    url: '/driver-manager/placeid',
                    type: 'GET',
                    dataType: "json",
                    data: {
                        inputData: request.term,
                    },
                    success: function(data) {
                        response(data);
                    }
                });
            },
            select: function(event, ui) {
                var placeId = ui.item.id;
                getAddressDetails(placeId);
            }
        });
    });

    function getAddressDetails(placeId) {
        $.ajax({
            url: "/driver-manager/address",
            type: 'GET',
            dataType: "json",
            data: {
                placeId: placeId,
            },
            success: function(data) {
                $('#latitude').val(data.lat);
                $('#longitude').val(data.lng);
            },
            catch: function(error) {
                console.log('error');
            }
        });
    }
</script>
