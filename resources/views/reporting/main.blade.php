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
        <i class="fa fa-angle-right text-muted mr-1"></i> REPORTING
    </h2>
    <!-- END Quick Overview -->
    <div class="block block-rounded">
        
        <div class="block-content">
            <h6 class="text-left mb-3">REPORTING ORDER</h6>
            <div class="form-group row">
                    <div class="input-group col-md-12">
                        <input type="hidden" class="form-select col-4" id="button_action"  placeholder="Search"> 
                        <input type="text" class="form-select col-4" id="srcField5"  placeholder="Search"> 
                        <div class="col-2">
                            <button 
                                id="search-btn-all" 
                                type="button" 
                                class="btn btn-primary w-100"> Search
                            </button>
                        </div> 
                        <div class="col-md-2">
                        <div class="dropdown push m-0">
                            <button type="button" class="btn btn-primary" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" onclick="$(this).next().toggle()">
                                <i class="fa fa-fw fa-filter mr-1"></i>
                                Filter
                            </button>
                            <div class="dropdown-menu dropdown-menu-lg">
                                <div class="form-group row">
                                    <div class="col-sm-12">
                                        <select id="driver-filter"
                                            class="js-select2 form-control driver-filter" 
                                            style="width: 100%;" 
                                            data-placeholder="Pilih driver">
                                                <option value="">Pilih Driver</option>
                                                @isset($drivers)
                                                    @foreach($drivers as $driver)
                                                        <option value="{{$driver->driver_id}}" >{{$driver->user->name ?? ''}}</option>
                                                    @endforeach
                                                @endisset
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-12 text-center">
                                        Dari Tanggal
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-12">
                                        <input type="text" autocomplete="off" class="text-center js-datepicker form-control w-100" 
                                            required id="tanggal" name="tanggal" data-week-start="1" 
                                            data-autoclose="true" data-today-highlight="true" placeholder="dd-mm-yyyy" 
                                            data-date-format="dd-mm-yyyy" />
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-12 text-center">
                                        s/d
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-12">
                                        <input type="text" autocomplete="off" class="text-center js-datepicker form-control w-100" 
                                            required id="tanggal_end" name="tanggal_end" data-week-start="1" 
                                            data-autoclose="true" data-today-highlight="true" placeholder="dd-mm-yyyy" 
                                            data-date-format="dd-mm-yyyy" />
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-12">
                                        <select id="status-filter"
                                            class="form-control status-filter" 
                                            style="width: 100%;" 
                                            data-placeholder="Pilih status">
                                                <option value="">Pilih Status</option>
                                                @foreach ($status as $idx => $stat)
                                                    <option value="{!! $idx !!}">{!! $stat !!}</option>
                                                @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="text-right mb-1">
                                    <button type="button" class="btn btn-sm text-right btn-primary" id="filter-data">Submit</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-2 input-group-prepend">
                        <button class="btn btn-success w-100 link-button exportOrderManager">
                            <i class="fa fa-excel"></i> Export  
                        </button>
                    </div>
                    </div>
            </div>

            <div class="table-responsive">
                    <table id="table_form" class="table table-bordered table-striped table-vcenter " style="width:100%">
                    <thead class="text-center" >
                        <tr>
                            <th>Order Id</th>
                            <th>Customer Name</th>
                            <th>Customer Phone No</th>
                            <th>Driver Name</th>
                            <th>Tanggal Order</th>
                            <th>Lokasi</th>
                            <th>Detail Order</th>
                            <th>Nominal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody >
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @include('reporting.modal.modal-reporting')
</div>
<!-- END Page Content -->



@endsection

@section('js_after')
<script type="text/javascript">
    // Setup CSRF token for AJAX requests
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $(document).ready(function() {

        listdata('', '', '', '', '', '', 1);
        
        $( "#filter-data" ).click(function() {
            var search = $('#srcField5').val();
            var driver = $('#driver-filter').val();
            var tanggal = $('#tanggal').val();
            var status = $('#status-filter').val();
            var tanggal_end = $('#tanggal_end').val();
            var button = 'filter';
            $('#button_action').val('filter');

            if(driver != '' || tanggal != '' || tanggal_end != '' || status != '')
            {
                $('#table_form').DataTable().destroy();
                listdata(search, driver, tanggal, button, tanggal_end, status, 1);
            }
            else
            {
                $('#table_form').DataTable().destroy();
                listdata('', '', '', '', '', '', 1);
            }
        });

        $( "#search-btn-all" ).click(function() {
            var search = $('#srcField5').val();
            var driver = $('#driver-filter').val();
            var tanggal = $('#tanggal').val();
            var status = $('#status-filter').val();
            var tanggal_end = $('#tanggal_end').val();
            var button = 'search';
            $('#button_action').val('search');

            if(search != '')
            {
                $('#table_form').DataTable().destroy();
                listdata(search, driver, tanggal, button, tanggal_end, status, 1);
            }
            else
            {
                $('#table_form').DataTable().destroy();
                listdata('', '', '', '', '', '', 1);
            }
        });

        $("#srcField5").on('keyup', function (e) {
            if (e.key === 'Enter' || e.keyCode === 13) {
                var search = $('#srcField5').val();
                var driver = $('#driver-filter').val();
                var tanggal = $('#tanggal').val();
                var tanggal_end = $('#tanggal_end').val();
                var status = $('#status-filter').val();
                var button = 'search';
                $('#button_action').val('search');
                if(search != '')
                {
                    $('#table_form').DataTable().destroy();
                    listdata(search, driver, tanggal, button, tanggal_end, status, 1);
                }
                else
                {
                    $('#table_form').DataTable().destroy();
                    listdata('', '', '', '', '', '', 1);
                }
            }
        });

        function listdata(search = '', driver = '', tanggal = '', button = '', tanggal_end = '', status = '', page = 1){
            console.log('listdata called with:', {search, driver, tanggal, button, tanggal_end, status, page});

            // Destroy existing DataTable if it exists
            if ($.fn.DataTable.isDataTable('#table_form')) {
                $('#table_form').DataTable().destroy();
            }

            // create table form using datatable
            console.log('Creating DataTable...');
            var table = $('#table_form').DataTable( {
                processing: true,
                serverSide: true,
                aaSorting:[[0,'asc']],
                columnDefs: [{ 
                            orderable: false, 
                            targets: [-1]
                        }],
                ajax:{
                        "url"       : "reporting/getData",
                        "dataType"  : "json",
                        "type"      : "post",
                        "dataSrc": "data",
                        "data"      : function(d) {
                            d._token = "{{csrf_token()}}";
                            d.search = search;
                            d.driver = driver;
                            d.tanggal = tanggal;
                            d.status = status;
                            d.tanggal_end = tanggal_end;
                            d.button = button;
                            
                            // Calculate DataTables parameters based on page
                            const recordsPerPage = 10;
                            d.start = (page - 1) * recordsPerPage;
                            d.length = recordsPerPage;
                            d.draw = page;
                            
                            console.log('AJAX data sent:', d);
                            return d;
                        },
                        "success": function(data) {
                            console.log('AJAX success:', data);
                            console.log('Data array:', data.data);
                            if (data.data && data.data.length > 0) {
                                console.log('First record:', data.data[0]);
                                console.log('Available keys:', Object.keys(data.data[0]));
                                
                                // Manual table rendering as fallback
                                console.log('Attempting manual table rendering...');
                                const tbody = $('#table_form tbody');
                                tbody.empty();
                                
                                data.data.forEach(function(row) {
                                    const tr = $('<tr>');
                                    tr.append(`<td>${row['Order Id'] || ''}</td>`);
                                    tr.append(`<td>${row['Customer Name'] || ''}</td>`);
                                    tr.append(`<td>${row['Customer Phone No'] || ''}</td>`);
                                    tr.append(`<td>${row['Driver Name'] || ''}</td>`);
                                    tr.append(`<td>${row['Tanggal Order'] || ''}</td>`);
                                    tr.append(`<td>${row['Lokasi'] || ''}</td>`);
                                    tr.append(`<td>${row['Detail Order'] || ''}</td>`);
                                    tr.append(`<td>${row['Nominal'] || ''}</td>`);
                                    tr.append(`<td>${row['Status'] || ''}</td>`);
                                    tbody.append(tr);
                                });
                                
                                // Hide loading indicator
                                $('.dataTables_processing').hide();
                                
                                // Add pagination manually
                                const totalRecords = data.recordsTotal;
                                const recordsPerPage = 10;
                                const currentPage = data.draw || 1;
                                const totalPages = Math.ceil(totalRecords / recordsPerPage);
                                
                                // Remove existing pagination
                                $('.dataTables_paginate').remove();
                                
                                // Create pagination dengan nomor halaman lengkap
                                let paginationHtml = `
                                    <div class="dataTables_paginate paging_simple_numbers">
                                        <ul class="pagination">
                                            <li class="paginate_button previous ${currentPage === 1 ? 'disabled' : ''}">
                                                <a href="#" data-page="${currentPage - 1}">Previous</a>
                                            </li>`;
                                
                                // Generate page numbers
                                const maxVisiblePages = 5;
                                let startPage = Math.max(1, currentPage - Math.floor(maxVisiblePages / 2));
                                let endPage = Math.min(totalPages, startPage + maxVisiblePages - 1);
                                
                                // Adjust start page if we're near the end
                                if (endPage - startPage < maxVisiblePages - 1) {
                                    startPage = Math.max(1, endPage - maxVisiblePages + 1);
                                }
                                
                                // Add page numbers
                                for (let i = startPage; i <= endPage; i++) {
                                    const isActive = i === currentPage ? 'active' : '';
                                    paginationHtml += `
                                        <li class="paginate_button ${isActive}">
                                            <a href="#" data-page="${i}">${i}</a>
                                        </li>`;
                                }
                                
                                // Add ellipsis if needed
                                if (endPage < totalPages) {
                                    paginationHtml += `
                                        <li class="paginate_button disabled">
                                            <span>...</span>
                                        </li>`;
                                }
                                
                                paginationHtml += `
                                            <li class="paginate_button next ${currentPage === totalPages ? 'disabled' : ''}">
                                                <a href="#" data-page="${currentPage + 1}">Next</a>
                                            </li>
                                        </ul>
                                        <div class="dataTables_info">
                                            Showing ${(currentPage - 1) * 10 + 1} to ${Math.min(currentPage * 10, totalRecords)} of ${totalRecords} entries
                                        </div>
                                    </div>`;
                                
                                const pagination = $(paginationHtml);
                                
                                // Add pagination to table
                                $('#table_form_wrapper').append(pagination);
                                
                                // Add custom styling untuk pagination
                                pagination.find('.paginate_button a').addClass('btn btn-outline-primary btn-sm mx-1');
                                pagination.find('.paginate_button.active a').removeClass('btn-outline-primary').addClass('btn-primary');
                                pagination.find('.paginate_button.disabled a').addClass('btn-secondary disabled');
                                
                                // Handle pagination clicks
                                pagination.on('click', 'a', function(e) {
                                    e.preventDefault();
                                    const page = $(this).data('page');
                                    if (page >= 1 && page <= totalPages && !$(this).hasClass('disabled')) {
                                        listdata(search, driver, tanggal, button, tanggal_end, status, page);
                                    }
                                });
                                
                                console.log('Manual rendering completed with pagination');
                            }
                        },
                        "error": function(xhr, status, error) {
                            console.error('AJAX error:', {xhr, status, error});
                            console.log('Response text:', xhr.responseText);
                        }
                    },
                columns: [
                    { "data": "Order Id", "name": "Order Id"},
                    { "data": "Customer Name", "name": "Customer Name"},
                    { "data": "Customer Phone No", "name": "Customer Phone No"},
                    { "data": "Driver Name", "name": "Driver Name"},
                    { "data": "Tanggal Order", "name": "Tanggal Order"},
                    { "data": "Lokasi", "name": "Lokasi"},
                    { "data": "Detail Order", "name": "Detail Order"},
                    { "data": "Nominal", "name": "Nominal"},
                    { "data": "Status", "name": "Status"},
                ],
                language: {
                    search: '',
                    searchPlaceholder: "Search...",
                    paginate: {
                            first: '<i class="fa fa-angle-double-left"></i>',
                            previous: '<i class="fa fa-angle-left"></i>',
                            next: '<i class="fa fa-angle-right"></i>',
                            last: '<i class="fa fa-angle-double-right"></i>'
                        }
                },

            });
            
            // hide Search Datatable
            $('.dataTables_filter').addClass('d-none');
        }
    });

    $(".exportOrderManager").click(function (e) {
        var search  = $('#srcField5').val();
        var driver  = $('#driver-filter').val();
        var tanggal = $('#tanggal').val();
        var status  = $('#status-filter').val();
        var tanggal_end = $('#tanggal_end').val();
        var button  = $('#button_action').val();
        window.location.href = '/reporting/excel?search='+search+'&driver='+driver+'&status='+status+'&tanggal='+tanggal+'&button='+button+'&tanggal_end='+tanggal_end;
    });

</script>
@endsection 
