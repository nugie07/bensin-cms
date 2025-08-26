@extends('layouts.simple')

@section('content')
<!-- Page Content -->
<div class="content">
    <!-- Quick Overview -->
    <h2 class="content-heading">
        <i class="fa fa-angle-right text-muted mr-1"></i> PRODUCT SETTINGS 
    </h2>
    <!-- END Quick Overview -->
    <div class="block block-rounded">
        
        <div class="block-content">
            <h6 class="text-left mb-3">DAFTAR ALL PRODUCT SETTINGS</h6>

            <div class="form-group row">
                <div class="block-content">

                    <div class="input-group">
                        <select id="filterByAll" name="filterByAll" class="form-select col-2 filterByAll">
                            <option value="name">Product Name</option>
                            <option value="brand">Brand</option>
                            <option value="harga">Harga Per Liter</option>
                            <option value="status">Status</option>
                        </select>
                        <input type="text" class="form-select col-4" id="srcField5"  placeholder="Search"> 
                        <div class="col-3">
                            <button 
                                id="search-btn-all" 
                                type="button" 
                                class="btn btn-primary w-100">
                                <i class="fas fa-search mr-1"></i> Search
                            </button>
                        </div> 
                        <div class="col-md-3 right-margin">
                            <a href="/product-settings/add-product-settings">
                                <button class="btn btn-success w-100 link-button">
                                    <i class="fa fa-plus"></i> Tambah Data  
                                </button>
                            </a>
                        </div>
                    </div>
                    </div>
            </div>
            <div class="table-responsive">
                    <table id="table_form" class="table table-bordered table-striped table-vcenter " style="width:100%">
                    <thead class="text-center" >
                        <tr>
                            <th>Product Name</th>
                            <th>Brand</th>
                            <th>Harga Per Liter</th>
                            <th>Last Update</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody >
                    </tbody>
                </table>
            </div>

        </div>

    </div>
    @include('product-settings.modal.modal-product-settings')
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

        listdata('', '', 1);
        
        $( "#search-btn-all" ).click(function() {
            var filter_data = $('#srcField5').val();
            var filter      = $('#filterByAll').val();
            if(filter_data != '')
            {
                $('#table_form').DataTable().destroy();
                listdata(filter_data, filter, 1);
            }
            else
            {
                $('#table_form').DataTable().destroy();
                listdata('', '', 1);
            }
        });

        $("#srcField5").on('keyup', function (e) {
            if (e.key === 'Enter' || e.keyCode === 13) {
                var filter_data = $('#srcField5').val();
                var filter      = $('#filterByAll').val();
                if(filter_data != '')
                {
                    $('#table_form').DataTable().destroy();
                    listdata(filter_data, filter, 1);
                }
                else
                {
                    $('#table_form').DataTable().destroy();
                    listdata('', '', 1);
                }
            }
        });

        function listdata(filter_data = '', filter = '', page = 1){
            console.log('listdata called with:', {filter_data, filter, page});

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
                        "url"       : "product-settings/getData",
                        "dataType"  : "json",
                        "type"      : "post",
                        "dataSrc": "data",
                        "data"      : function(d) {
                            d._token = "{{csrf_token()}}";
                            d.search = filter_data;
                            d.filter = filter;
                            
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
                                    tr.append(`<td>${row['Product Name'] || ''}</td>`);
                                    tr.append(`<td>${row['Brand'] || ''}</td>`);
                                    tr.append(`<td>${row['Harga Per Liter'] || ''}</td>`);
                                    tr.append(`<td>${row['Last Update'] || ''}</td>`);
                                    tr.append(`<td>${row['Status'] || ''}</td>`);
                                    tr.append(`<td>${row['Action'] || ''}</td>`);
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
                                        listdata(filter_data, filter, page);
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
                    { "data": "Product Name", "name": "Product Name"},
                    { "data": "Brand", "name": "Brand"},
                    { "data": "Harga Per Liter", "name": "Harga Per Liter"},
                    { "data": "Last Update", "name": "Last Update"},
                    { "data": "Status", "name": "Status"},
                    { "data": "Action", "name": "Action"},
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
</script>
@endsection 
