<!-- Create Modal -->
<form id="form-assign-driver" action="" method="POST" autocomplete="off">
    @csrf
    @method('PUT')

    <div class="modal" id="modal-assign-driver" role="dialog" aria-labelledby="modal-assign-driver" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="block block-themed block-transparent mb-0">
                    <div class="block-header bg-primary">
                        <h3 class="block-title">Update Status</h3>
                        <div class="block-options">
                            <button type="button" class="btn-block-option" data-dismiss="modal" aria-label="Close">
                                <i class="fa fa-fw fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <div class="block-content">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group row">
                                    <label class="col-sm-4 col-form-label">
                                        Nama Driver<span class="text-danger">*</span>
                                    </label>
                                    <label class="col-sm-1 col-form-label">
                                        :
                                    </label>
                                    <div class="col-sm-7 nama_driver_assign">
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group row">
                                    <label class="col-sm-4 col-form-label">
                                        Lokasi Terakhir
                                    </label>
                                    <label class="col-sm-1 col-form-label">
                                        :
                                    </label>
                                    <div class="col-sm-7 lokasi_assign"></div>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="form-group row">
                                    <label class="col-sm-4 col-form-label">
                                        Status
                                    </label>
                                    <label class="col-sm-1 col-form-label">
                                        :
                                    </label>
                                    <div class="col-sm-7 status_assign"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="block-content block-content-full text-center bg-light">
                        <button type="button" class="btn btn-sm btn-danger" data-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- End Create Modal -->
