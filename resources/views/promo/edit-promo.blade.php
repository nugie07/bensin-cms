@extends('layouts.simple')


@section('css_before')
    <link rel="stylesheet" href="{{ asset('/js/plugins/magnific-popup/magnific-popup.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('/js/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') }}" />
@endsection
@section('js_before') 
<script src="{{ asset('/js/plugins/magnific-popup/jquery.magnific-popup.min.js') }}"></script>
    <script src="{{ asset('/js/plugins/bootstrap-datepicker/js/bootstrap-datepicker.min.js') }}" type="text/javascript"></script>
    <script>jQuery(function(){ Dashmix.helpers(['datepicker','magnific-popup', 'select2']); });</script>
@endsection

@section('content')
<!-- Page Content -->
<div class="content">
    <!-- Quick Overview -->
    <h2 class="content-heading">
        <i class="fa fa-angle-right text-muted mr-1"></i> PROMO 
    </h2>
    <!-- END Quick Overview -->
    <div class="block block-rounded invisible" data-toggle="appear">
        
        <div class="block-content">
            <h6 class="text-left">EDIT PROMO</h6>
            <form method="POST" id="create-user-form" action="/promo" enctype="multipart/form-data">
                @csrf       
                @method('put')
                <!-- Basic Elements -->
                    <input type="hidden"  name="id" value="{{ $value->id }}" required>

                    <div class="form-group row">
                        <label class="col-sm-1 "></label>
                        <label class="col-sm-3 ">Nama Promo</label>
                        <div class="col-sm-6">
                            <input type="text" 
                                    class="form-control" 
                                    id="promo_name" 
                                    name="promo_name" 
                                    placeholder="Nama Promo" 
                                    value="{{ $value->promo_name ?? old('promo_name') }}"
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
                                        placeholder="Description" required>{{ $value->description ?? old('description') }}</textarea>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-1 "></label>
                        <label class="col-sm-3">Img Thumbnails</label>
                        <div class="col-sm-4">
                            <input type="file" id="img_thumbnails" name="img_thumbnails" class="custom-file"  accept="image/x-png,image/gif,image/jpeg" />
                        </div>
                        <div class="col-sm-2">
                            <div class="row items-push js-gallery">

                                <div class="col-md-6 col-lg-5 col-xl-3 animated fadeIn">
                                    <div class="options-container fx-item-zoom-in fx-overlay-zoom-out">
                                        <img class="img-fluid options-item" src="{{$value->img_thumb }}" alt="">
                                        <div class="options-overlay bg-black-75">
                                            <div class="options-overlay-content">
                                                <h3 class="h4 text-white mb-1">{{$value->img_thumb }}</h3>
                                                <a class="btn btn-sm btn-primary img-lightbox" href="{{$value->img_thumb }}">
                                                    <i class="fa fa-search-plus mr-1"></i> View
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-1 "></label>
                        <label class="col-sm-3">Img Header</label>
                        <div class="col-sm-4">
                            <input type="file" id="img_header" name="img_header" class="custom-file"  accept="image/x-png,image/gif,image/jpeg" />
                        </div>
                        <div class="col-sm-2">
                            <div class="row items-push js-gallery">

                                <div class="col-md-6 col-lg-5 col-xl-3 animated fadeIn">
                                    <div class="options-container fx-item-zoom-in fx-overlay-zoom-out">
                                        <img class="img-fluid options-item" src="{{$value->img_header }}" alt="">
                                        <div class="options-overlay bg-black-75">
                                            <div class="options-overlay-content">
                                                <h3 class="h4 text-white mb-1">{{$value->img_header }}</h3>
                                                <a class="btn btn-sm btn-primary img-lightbox" href="{{$value->img_header }}">
                                                    <i class="fa fa-search-plus mr-1"></i> View
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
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
                                data-week-start="1" 
                                data-autoclose="true" 
                                data-today-highlight="true" 
                                value="{{ date('d-m-Y',strtotime($value->expired_time)) ?? old('expired') }}"
                                placeholder="dd-mm-yyyy" data-date-format="dd-mm-yyyy" />
                                
                        </div>
                    </div>

                    <h6 class="text-left">Promo Settings</h6>

                    <div class="form-group row">
                        <label class="col-sm-1 "></label>
                        <label class="col-sm-3 ">Minimum Pembelian</label>
                        <div class="col-sm-6">
                            <input type="number" 
                                    class="form-control" 
                                    id="minimum_pembelian" 
                                    name="minimum_pembelian" 
                                    placeholder="Minimum Pembelian" 
                                    value="{{ $value->minimum_pembelian ?? old('minimum_pembelian') }}"
                                    min="0"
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
                                    value="{{ $value->max_potongan ?? old('max_potongan') }}"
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
                                    id="percentage" 
                                    name="percentage" 
                                    placeholder="Percentage" 
                                    value="{{ $value->percentage ??  old('percentage') }}"
                                    min="0"
                                    required>
                        </div>
                    </div>
                    

                    <div class="form-group">
                        <input type="submit" class="btn btn-primary btn-sm submit-loader" value="Simpan">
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



<script type="text/javascript">
   
</script>

@endsection 
