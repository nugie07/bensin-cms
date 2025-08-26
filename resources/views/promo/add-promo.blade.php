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
        <i class="fa fa-angle-right text-muted mr-1"></i> PROMO 
    </h2>
    <!-- END Quick Overview -->


    <h4 style="color: #707070; !important;">ADD PROMO</h4>
        <div class="block block-rounded block-bordered text-left">
            <div class="block-content">
            <h6 class="text-left">Promo Information</h6>
            <form method="POST" id="create-user-form" action="/promo" enctype="multipart/form-data">
                @csrf       
                <!-- Basic Elements -->
                                        
                    <div class="form-group row">
                        <label class="col-sm-1 "></label>
                        <label class="col-sm-3 ">Nama Promo</label>
                        <div class="col-sm-6">
                            <input type="text" 
                                    class="form-control" 
                                    id="promo_name" 
                                    name="promo_name" 
                                    placeholder="Nama Promo" 
                                    value="{{ old('promo_name') }}"
                                    minlength="3"
                                    maxlength="20"
                                    required>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-1 "></label>
                        <label class="col-sm-3">Deskripsi Promo</label>
                        <div class="col-sm-6">
                            <textarea class="form-control" 
                                        id="description" 
                                        name="description" 
                                        rows="4" 
                                        placeholder="Description" required>{{ old('description') }}</textarea>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-1 "></label>
                        <label class="col-sm-3">Img Thumbnails</label>
                        <div class="col-sm-6">
                            <input type="file" id="img_thumbnails" name="img_thumbnails" class="custom-file" required accept="image/x-png,image/gif,image/jpeg" />
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-1 "></label>
                        <label class="col-sm-3">Img Header</label>
                        <div class="col-sm-6">
                            <input type="file" id="img_header" name="img_header" class="custom-file" required accept="image/x-png,image/gif,image/jpeg" />
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-1 "></label>
                        <label class="col-sm-3">Masa Berlaku</label>
                        <div class="col-sm-6">
                           
                            <input type="text" 
                                class="js-datepicker form-control w-100" 
                                required 
                                id="expired" 
                                name="expired" 
                                autocomplete="off"
                                data-week-start="1" 
                                data-autoclose="true" 
                                data-today-highlight="true" 
                                value="{{ old('expired') }}"
                                placeholder="dd-mm-yyyy" data-date-format="dd-mm-yyyy" />
                                
                        </div>
                    </div>

                    <h6 class="text-left">Promo Settings</h6>

                    <div class="form-group row">
                        <label class="col-sm-1 "></label>
                        <label class="col-sm-3 ">Minimum Pembelian</label>
                        <div class="col-sm-6">
                            <input type="text" 
                                    class="form-control input-number-only" 
                                    id="minimum_pembelian" 
                                    name="minimum_pembelian" 
                                    placeholder="Minimum Pembelian" 
                                    value="{{ old('minimum_pembelian') }}"
                                    min="0"
                                    maxlength="2"
                                    required>

                                
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-1 "></label>
                        <label class="col-sm-3 ">Max Potongan</label>
                        <div class="col-sm-6">
                            <input type="number" 
                                    class="form-control" 
                                    id="max_potongan" 
                                    name="max_potongan" 
                                    placeholder="Max Potongan" 
                                    value="{{ old('max_potongan') }}"
                                    min="0"
                                    required>
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-sm-1 "></label>
                        <label class="col-sm-3 ">Percentage Potongan</label>
                        <div class="col-sm-6">
                                <input type="text" 
                                    class="form-control" 
                                    class="form-control input-number-only" 
                                    id="percentage" 
                                    name="percentage" 
                                    placeholder="Percentage"  
                                    value="{{ old('percentage') }}"
                                    min="0"
                                    required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <input type="submit" class="btn btn-primary btn-sm submit-loader" value="Save">
                        <a href="/promo">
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
