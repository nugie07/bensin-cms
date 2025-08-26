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
        <i class="fa fa-angle-right text-muted mr-1"></i> PRODUCT SETTINGS 
    </h2>
    <!-- END Quick Overview -->


    <h4 style="color: #707070; !important;">EDIT PRODUCT SETTINGS</h4>
        <div class="block block-rounded block-bordered text-left">
            <div class="block-content">
            <h6 class="text-left">Produk Information</h6>
            <form method="POST" id="create-user-form" action="/product-settings/update">
                @method('post')
                @csrf       
                <!-- Basic Elements -->
                                        
                    <input type="hidden"  name="id" value="{{ $value->id }}" required>
                    <div class="form-group row">
                        <label class="col-sm-1 "></label>
                        <label class="col-sm-3 ">Nama Product</label>
                        <div class="col-sm-6">
                            <input type="text" 
                                    class="form-control" 
                                    id="nama_product" 
                                    name="nama_product" 
                                    placeholder="Nama Product" 
                                    value="{{ $value->name ?? old('nama_product') }}"
                                    minlength="3"
                                    maxlength="20"
                                    required>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-1 "></label>
                        <label class="col-sm-3">Deskripsi Product</label>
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
                        <label class="col-sm-3">Brand</label>
                        <div class="col-sm-6">
                            <select class="js-select2 form-control" id="brand" name="brand" style="width: 100%;" data-placeholder="Pilih Brand" required>
                                @isset($brand)
                                    @foreach($brand as $brands)
                                        <option value="{{$brands->id}}" @if($brands->seller_id == $brands->id) selected @endif>{{$brands->name}}</option>
                                    @endforeach
                                @endisset
                            </select>
                        </div>
                    </div>


                    <h6 class="text-left">Product Settings</h6>

                    <div class="form-group row">
                        <label class="col-sm-1 "></label>
                        <label class="col-sm-3 ">Harga Jual</label>
                        <div class="col-sm-6">
                            <input type="number" 
                                    class="form-control" 
                                    id="harga_jual" 
                                    name="harga_jual" 
                                    placeholder="Harga Jual" 
                                    value="{{ $value->price ?? old('harga_jual') }}"
                                    min="0"
                                    required>
                                
                        </div>
                    </div>

                    <div class="form-group">
                        <input type="submit" class="btn btn-primary btn-sm submit-loader" value="Save">
                        <a href="/product-settings">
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
