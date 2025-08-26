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
        <i class="fa fa-angle-right text-muted mr-1"></i> ORDER RECONCILIATION 
    </h2>
    <!-- END Quick Overview -->
    <div class="block block-rounded">
        
        <div class="block-content">
            <h6 class="text-left mb-3">DAFTAR ALL ORDER RECONCILIATION</h6>
            <div class="form-group row">
                <div class="input-group col-md-12">
                    <input type="hidden" class="form-control" id="button_action" value="search" >
                    <input type="text" autocomplete="off" class="text-center col-3 js-datepicker form-control w-100" 
                        required id="tanggal" name="tanggal" data-week-start="1" 
                        data-autoclose="true" data-today-highlight="true" placeholder="dd-mm-yyyy" 
                        data-date-format="dd-mm-yyyy" /> 
                    <input type="text" class="form-select col-5" id="srcField5"  placeholder="Search"> 
                    <div class="col-2">
                        <button 
                            id="search-btn-all" 
                            type="button" 
                            class="btn btn-primary w-100"> Search
                        </button>
                    </div> 
                    <div class="col-2 input-group-prepend">
                        <button class="btn btn-success w-100 link-button exportOrderReconciliation">
                            <i class="fa fa-excel"></i> Export  
                        </button>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                    <table id="table_form" class="table table-bordered table-striped table-vcenter " style="width:100%">
                    <thead class="text-center" >
                        <tr>
                            <th class="col-md-2">Date Time</th>
                            <th>SN</th>
                            <th>Pump</th>
                            <th>Reg Number</th>
                            <th>Odometer</th>
                            <th>Measure Unit</th>
                            <th>Driver</th>
                            <th>Quality</th>
                        </tr>
                    </thead>
                    <tbody >
                    </tbody>
                </table>
            </div>
        </div>
    </div>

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

        listdata('', '', '', 1);
        
        $( "#filter-data" ).click(function() {
            var search = $('#srcField5').val();
            var tanggal = $('#tanggal').val();
            var button = 'filter';
            $('#button_action').val('filter');

            if(tanggal != '')
            {
                $('#table_form').DataTable().destroy();
                listdata(search, tanggal, button, 1);
            }
            else
            {
                $('#table_form').DataTable().destroy();
                listdata('', '', '', 1);
            }
        });

        $( "#search-btn-all" ).click(function() {
            var search = $('#srcField5').val();
            var tanggal = $('#tanggal').val();
            var button = 'search';
            $('#button_action').val('search');

            if(search != '' || tanggal != '')
            {
                $('#table_form').DataTable().destroy();
                listdata(search, tanggal, button, 1);
            }
            else
            {
                $('#table_form').DataTable().destroy();
                listdata('', '', '', 1);
            }
        });

        $("#srcField5").on('keyup', function (e) {
            if (e.key === 'Enter' || e.keyCode === 13) {
                var search = $('#srcField5').val();
                var tanggal = $('#tanggal').val();
                var button = 'search';
                $('#button_action').val('search');
                if(search != '' || tanggal != '')
                {
                    $('#table_form').DataTable().destroy();
                    listdata(search, tanggal, button, 1);
                }
                else
                {
                    $('#table_form').DataTable().destroy();
                    listdata('', '', '', 1);
                }
            }
        });

        function listdata(search = '', tanggal = '', button = '', page = 1){
            console.log('listdata called with:', {search, tanggal, button, page});

            // Destroy existing DataTable if it exists
            if ($.fn.DataTable.isDataTable('#table_form')) {
                $('#table_form').DataTable().destroy();
            }

            // create table form using datatable
            console.log('Creating DataTable...');
            var table = $('#table_form').DataTable( {
                processing: true,
                serverSide: true,
                aaSorting:[[0,'desc']],
                columnDefs: [{ 
                            orderable: false, 
                            targets: []
                        }],
                ajax:{
                        "url"       : "order-reconciliation/getData",
                        "dataType"  : "json",
                        "type"      : "post",
                        "dataSrc": "data",
                        "data"      : function(d) {
                            d._token = "{{csrf_token()}}";
                            d.search = search;
                            d.tanggal = tanggal;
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
                            
                            // Hide loading indicator
                            $('.dataTables_processing').hide();
                            
                            // Manual table rendering
                            console.log('Attempting manual table rendering...');
                            const tbody = $('#table_form tbody');
                            tbody.empty();
                            
                            if (data.data && data.data.length > 0) {
                                console.log('First record:', data.data[0]);
                                console.log('Available keys:', Object.keys(data.data[0]));
                                
                                data.data.forEach(function(row) {
                                    const tr = $('<tr>');
                                    tr.append(`<td>${row['Date Time'] || ''}</td>`);
                                    tr.append(`<td>${row['SN'] || ''}</td>`);
                                    tr.append(`<td>${row['Pump'] || ''}</td>`);
                                    tr.append(`<td>${row['Register Number'] || ''}</td>`);
                                    tr.append(`<td>${row['Odometer'] || ''}</td>`);
                                    tr.append(`<td>${row['Measure Unit'] || ''}</td>`);
                                    tr.append(`<td>${row['Driver Name'] || ''}</td>`);
                                    tr.append(`<td>${row['Quality'] || ''}</td>`);
                                    tbody.append(tr);
                                });
                                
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
                                        listdata(search, tanggal, button, page);
                                    }
                                });
                                
                                console.log('Manual rendering completed with pagination');
                            } else {
                                // Show "No data available" message
                                const noDataRow = $('<tr>');
                                const colSpan = $('#table_form thead tr th').length;
                                noDataRow.append(`<td colspan="${colSpan}" class="text-center">No data available</td>`);
                                tbody.append(noDataRow);
                                
                                // Remove existing pagination
                                $('.dataTables_paginate').remove();
                                
                                // Add info showing 0 entries
                                const infoHtml = `
                                    <div class="dataTables_info">
                                        Showing 0 to 0 of 0 entries
                                    </div>`;
                                $('#table_form_wrapper').append(infoHtml);
                                
                                console.log('No data available - showing empty state');
                            }
                        },
                        "error": function(xhr, status, error) {
                            console.error('AJAX error:', {xhr, status, error});
                            console.log('Response text:', xhr.responseText);
                        }
                    },
                columns: [
                    { "data": "Date Time", "name": "Date Time"},
                    { "data": "SN", "name": "SN"},
                    { "data": "Pump", "name": "Pump"},
                    { "data": "Register Number", "name": "Register Number"},
                    { "data": "Odometer", "name": "Odometer"},
                    { "data": "Measure Unit", "name": "Measure Unit"},
                    { "data": "Driver Name", "name": "Driver Name"},
                    { "data": "Quality", "name": "Quality"},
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

    $(".exportOrderReconciliation").click(function (e) {
        var search  = $('#srcField5').val();
        var tanggal = $('#tanggal').val();
        var button  = $('#button_action').val();
        window.location.href = '/order-reconciliation/excel?search='+search+'&tanggal='+tanggal+'&button='+button;
    });

    $('#modal-new-order').find('[name="driver"]').on('change', function() {
        var kode    = $(this).find(':selected').data('lokasi');
        $(".lokasi").text(kode);
        $(".sisa-bensin").text("tes");
        $(".jarak").text("tes");
    })

    $(document).on("click", "#btn-driver-assign", function(e) {
        e.preventDefault();
        const el = $(this);
        var driver = el.data('driver');
        $(".nama_driver_assign").text(driver);
        $(".lokasi_assign").text(driver);
        $(".status_assign").text(driver);
        $('#modal-assign-driver').modal('show');
    });

</script>
@endsection 
