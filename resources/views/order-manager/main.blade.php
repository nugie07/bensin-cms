@extends('layouts.simple')
@section('css_before')
    <link rel="stylesheet" href="{{ asset('/js/plugins/select2/css/select2.min.css') }}" />
    <link rel="stylesheet" type="text/css" href="{{ asset('/js/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') }}" />
@endsection
@section('content')
<!-- Page Content -->
<div class="content">
    <!-- Quick Overview -->
    <h2 class="content-heading">
        <i class="fa fa-angle-right text-muted mr-1"></i> ORDER MANAGER
    </h2>
    <!-- END Quick Overview -->
        <div class="block block-rounded">

        <div class="block-content">
            <h6 class="text-left mb-3">DAFTAR ALL ORDER MANAGER</h6>

            <!-- Search and Filter Section -->
            <div class="row mb-3">
                <div class="col-md-8">
                    <div class="input-group">
                        <input type="hidden" class="form-control" id="button_action" placeholder="Search">
                        <input type="text" class="form-control" id="srcField5" placeholder="Search orders...">
                        <button id="search-btn-all" type="button" class="btn btn-primary">
                            <i class="fas fa-search"></i> Search
                        </button>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="dropdown">
                        <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-filter"></i> Filter
                        </button>
                        <div class="dropdown-menu dropdown-menu-lg p-3" style="width: 300px;">
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select id="status-filter" class="js-select2 form-select" data-placeholder="Pilih status">
                                    <option value="">Pilih Status</option>
                                    <option value="{{ Constant::ORDER_SAMPAI_TUJUAN }}">Driver Assigned</option>
                                    <option value="{{ Constant::ORDER_DONE }}">Completed</option>
                                    <option value="{{ Constant::ORDER_CANCEL }}">Canceled</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tanggal</label>
                                <input type="text" autocomplete="off" class="js-datepicker form-control text-center"
                                    required id="tanggal" name="tanggal" data-week-start="1"
                                    data-autoclose="true" data-today-highlight="true" placeholder="dd-mm-yyyy"
                                    data-date-format="dd-mm-yyyy" />
                            </div>
                            <div class="text-end">
                                <button type="button" class="btn btn-primary btn-sm" id="filter-data">Submit</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-success w-100 exportOrderManager">
                        <i class="fas fa-file-excel"></i> Export
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table id="table_form" class="table table-bordered table-striped table-vcenter" style="width:100%">
                    <thead class="text-center">
                        <tr>
                            <th>Order Id</th>
                            <th>Customer Name</th>
                            <th>Customer Phone No</th>
                            <th>Tanggal Order</th>
                            <th>Lokasi</th>
                            <th>Detail Order</th>
                            <th>Nominal</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @include('order-manager.modal.modal-order-manager')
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

        listdata('', '', '', '', 1);
        $( "#filter-data" ).click(function() {
            var search = $('#srcField5').val();
            var status = $('#status-filter').val();
            var tanggal = $('#tanggal').val();
            var button = 'filter';
            $('#button_action').val('filter');

            if(status != '' || tanggal != '')
            {
                $('#table_form').DataTable().destroy();
                listdata(search,status,tanggal,button, 1);
            }
            else
            {
                $('#table_form').DataTable().destroy();
                listdata('', '', '', '', 1);
            }
        });

        $( "#search-btn-all" ).click(function() {
            var search = $('#srcField5').val();
            var status = $('#status-filter').val();
            var tanggal = $('#tanggal').val();
            var button = 'search';
            $('#button_action').val('search');

            if(search != '')
            {
                $('#table_form').DataTable().destroy();
                listdata(search,status,tanggal,button, 1);
            }
            else
            {
                $('#table_form').DataTable().destroy();
                listdata('', '', '', '', 1);
            }
        });

        $("#srcField5").on('keyup', function (e) {
            if (e.key === 'Enter' || e.keyCode === 13) {
                var search = $('#srcField5').val();
                var status = $('#status-filter').val();
                var tanggal = $('#tanggal').val();
                var button = 'search';
                $('#button_action').val('search');
                if(search != '')
                {
                    $('#table_form').DataTable().destroy();
                    listdata(search,status,tanggal,button, 1);
                }
                else
                {
                    $('#table_form').DataTable().destroy();
                    listdata('', '', '', '', 1);
                }
            }
        });

        function listdata(search = '',status = '', tanggal = '', button = '', page = 1){
            console.log('listdata called with:', {search, status, tanggal, button});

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
                                 "url"       : "order-manager/getData",
                                 "dataType"  : "json",
                                 "type"      : "post",
                                 "dataSrc": "data",
                                                 "data"      : function(d) {
                             d._token = "{{csrf_token()}}";
                             d.search = search;
                             d.status = status;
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
                            if (data.data && data.data.length > 0) {
                                console.log('First record:', data.data[0]);
                                console.log('Available keys:', Object.keys(data.data[0]));
                                console.log('DataTables columns:', table.settings().init().columns);

                                // Debug: Check if data matches column definitions
                                const firstRecord = data.data[0];
                                const columns = table.settings().init().columns;
                                console.log('Column mapping check:');
                                columns.forEach((col, index) => {
                                    console.log(`Column ${index}: "${col.data}" = "${firstRecord[col.data]}"`);
                                });

                                                                 // Manual table rendering as fallback
                                 console.log('Attempting manual table rendering...');
                                 const tbody = $('#table_form tbody');
                                 tbody.empty();

                                 data.data.forEach(function(row) {
                                     const tr = $('<tr>');
                                     tr.append(`<td>${row['Order Id'] || ''}</td>`);
                                     tr.append(`<td>${row['Customer Name'] || ''}</td>`);
                                     tr.append(`<td>${row['Customer Phone No'] || ''}</td>`);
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
                                         listdata('', '', '', '', page);
                                     }
                                 });

                                 console.log('Manual rendering completed with pagination');
                            }
                        },
                        "error": function(xhr, status, error) {
                            console.error('AJAX error:', {xhr, status, error});
                            console.log('Response text:', xhr.responseText);
                        },
                        "initComplete": function(settings, json) {
                            console.log('DataTables init complete:', settings);
                            console.log('DataTables data:', json);
                        }
                    },
                columns: [
                    { "data": "Order Id", "name": "Order Id"},
                    { "data": "Customer Name", "name": "Customer Name"},
                    { "data": "Customer Phone No", "name": "Customer Phone No"},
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
            $('.dataTables_filter').addClass('d-none');
        }

        // hide Search Datatable
        $('.dataTables_filter').addClass('d-none');
        $('.dt-user').addClass("hide");

    });

    $(".exportOrderManager").click(function (e) {
        var search  = $('#srcField5').val();
        var status  = $('#status-filter').val();
        var tanggal = $('#tanggal').val();
        var button  = $('#button_action').val();
        window.location.href = '/order-manager/excel?search='+search+'&status='+status+'&tanggal='+tanggal+'&button='+button;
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

    // Initialize Select2 and Datepicker
    $('.js-select2').select2({
        theme: 'bootstrap-5',
        width: '100%'
    });

    $('.js-datepicker').datepicker({
        format: 'dd-mm-yyyy',
        autoclose: true,
        todayHighlight: true,
        weekStart: 1
    });

    // Initialize Bootstrap 5 dropdowns
    var dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'));
    var dropdownList = dropdownElementList.map(function (dropdownToggleEl) {
        return new bootstrap.Dropdown(dropdownToggleEl);
    });

</script>
@endsection
