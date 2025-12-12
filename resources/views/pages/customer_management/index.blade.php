@extends('adminlte::page')

@section('title', 'Customer List')

@section('content_header')
    @php
        $query = http_build_query(request()->only('filter_field', 'filter_value'));
    @endphp

    <div class="btn-group mt-2 mt-md-0">
        <a href="{{ route('customers.export.pdf') . '?' . $query }}" class="btn btn-danger btn-sm" title="Download PDF">
            <i class="fas fa-file-pdf me-1"></i> PDF
        </a>
        <a href="{{ route('customers.export.excel') . '?' . $query }}" class="btn btn-success btn-sm" title="Download Excel">
            <i class="fas fa-file-excel me-1"></i> Excel
        </a>
        <a href="{{ route('customers.create') }}" class="btn btn-primary btn-sm" title="Add New Customer">
            <i class="fas fa-plus me-1"></i> Add Customer
        </a>

        @if (auth()->user()->hasRole('superadmin'))
            <button type="button" id="delete-selected" class="btn btn-danger btn-sm ms-2" title="Delete Selected">
                <i class="fas fa-trash-alt me-1"></i> Delete Selected
            </button>
        @endif
    </div>
@stop

@section('content')
    <div class="card">
        <div class="card-header">
            <form method="GET" action="{{ route('customers.index') }}" id="filterForm">
                <div class="row g-2">
                    <!-- Search Input -->
                    <div class="col-md-10 position-relative">
                        <input type="search" name="q" id="search-input" class="form-control"
                            placeholder="Search customers..." value="{{ request('q') }}" autocomplete="off"
                            aria-label="Search customers" aria-haspopup="listbox" aria-expanded="false"
                            aria-controls="search-suggestions">

                        <!-- Search suggestions container -->
                        <ul id="search-suggestions" class="list-group position-absolute w-100"
                            style="z-index: 1050; display:none; max-height: 200px; overflow-y: auto;"></ul>
                    </div>

                    <!-- Filter Toggle -->
                    <div class="col-md-2">
                        <button type="button" class="btn btn-primary w-100" id="toggleFilter" aria-expanded="false"
                            aria-controls="inlineFilterBox">
                            <i class="fas fa-filter me-1"></i> Filter
                        </button>
                    </div>
                </div>

                <!-- Inline Filter Box -->
                <div id="inlineFilterBox" class="card mt-3 shadow border-0 d-none" aria-hidden="true">
                    <div class="card-header d-flex justify-content-end align-items-center border-0 bg-transparent">
                        <button type="button" class="btn-close" aria-label="Close"
                            onclick="document.getElementById('inlineFilterBox').classList.add('d-none'); document.getElementById('toggleFilter').setAttribute('aria-expanded', 'false');"></button>
                    </div>

                    <div class="card-body">
                        <div class="row">
                            <!-- Filter By -->
                            <div class="form-group col-md-4">
                                <label for="filter_field" class="fw-semibold text-secondary">Filter By</label>
                                <select name="filter_field" id="filter_field" class="form-control">
                                    <option value="">-- Select Field --</option>
                                    <option value="area" {{ request('filter_field') == 'area' ? 'selected' : '' }}>Area
                                    </option>
                                    <option value="city" {{ request('filter_field') == 'city' ? 'selected' : '' }}>City
                                    </option>
                                    <option value="country" {{ request('filter_field') == 'country' ? 'selected' : '' }}>
                                        Country</option>
                                    <option value="source" {{ request('filter_field') == 'source' ? 'selected' : '' }}>
                                        Source</option>
                                    <option value="software" {{ request('filter_field') == 'software' ? 'selected' : '' }}>
                                        Software</option>
                                </select>
                            </div>

                            <!-- Filter Value -->
                            <div class="form-group col-md-4">
                                <label for="filter_value" class="fw-semibold text-secondary">Select</label>
                                <select name="filter_value" id="filter_value" class="form-control">
                                    <option value="">-- Select --</option>
                                    <!-- JS will populate dynamically -->
                                </select>
                            </div>

                            <!-- Apply Button -->
                            <div class="form-group col-md-4 d-flex align-items-end justify-content-end">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-check me-1"></i> Apply Filters
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="card-body table-responsive p-0">
            <table id="customers-table" class="table table-bordered table-hover text-nowrap mb-0" role="grid"
                aria-describedby="customers-table_info">
                <thead>
                    <tr>
                        <th>
                            <input type="checkbox" id="select-all">
                        </th>
                        <th>SL</th>
                        <th>Software</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Company Name</th>
                        <th>Address</th>
                        <th>Area</th>
                        <th>City</th>
                        <th>Country</th>
                        <th>Post Code</th>
                        <th>Note</th>
                        <th>Source</th>
                        {{-- <th>Created At</th> --}}
                        <th>Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
@stop
@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const baseUrl = @json(route('customers.index'));
            const filterBtn = document.getElementById('toggleFilter');
            const filterBox = document.getElementById('inlineFilterBox');
            const input = document.getElementById('search-input');
            const suggestions = document.getElementById('search-suggestions');
            const filterFieldSelect = document.getElementById('filter_field');
            const filterValueSelect = document.getElementById('filter_value');
            const form = document.getElementById('filterForm');
            let debounceTimer;

            // --- Parse URL params for preselect ---
            const urlParams = new URLSearchParams(window.location.search);
            const preField = urlParams.get('filter_field');
            const preValue = urlParams.get('filter_value');

            if (preField && filterFieldSelect) filterFieldSelect.value = preField;

            // Modal for full text
            $('body').append(`
            <div class="modal fade" id="textModal" tabindex="-1" aria-labelledby="textModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="textModalLabel">Full Text</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body" id="textModalBody"></div>
                    </div>
                </div>
            </div>`);

            // DataTable
            const table = $('#customers-table').DataTable({
                searching: false,
                processing: true,
                serverSide: true,
                ajax: {
                    url: baseUrl,
                    data: d => {
                        d.q = input.value || '';
                        d.filter_field = filterFieldSelect.value || '';
                        d.filter_value = filterValueSelect.value || '';
                    },
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                },
                order: [
                    [13, 'desc']
                ],
                columns: [{
                        data: 'id',
                        orderable: false,
                        searchable: false,
                        render: function(data) {
                            return `<input type="checkbox" class="row-checkbox" value="${data}">`;
                        }
                    },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: (data, type, row, meta) => meta.row + meta.settings._iDisplayStart + 1
                    },
                    {
                        data: 'software'
                    },
                    {
                        data: 'name'
                    },
                    {
                        data: 'email'
                    },
                    {
                        data: 'phone'
                    },
                    {
                        data: 'company_name'
                    },
                    {
                        data: 'address',
                        render: renderShortText(3)
                    },
                    {
                        data: 'area'
                    },
                    {
                        data: 'city'
                    },
                    {
                        data: 'country'
                    },
                    {
                        data: 'post_code'
                    },
                    {
                        data: 'note',
                        render: renderShortText(2)
                    },
                    {
                        data: 'source'
                    },
                    {
                        data: 'actions',
                        orderable: false,
                        searchable: false
                    }
                ],
                createdRow: (row, data) => {
                    $(row).find('td').each(function(index) {
                        if (![0, 7, 14].includes(index)) {
                            $(this).css('cursor', 'pointer');
                            $(this).on('click', (e) => {
                                e.preventDefault(); // prevent default just in case

                                const redirect = () => window.location.href =
                                    `/customers/${data.id}`;

                                // Superadmin: mark as read if red
                                if ($(row).hasClass('table-danger')) {
                                    $.ajax({
                                        url: `/customers/${data.id}/mark-read`,
                                        method: 'POST',
                                        headers: {
                                            'X-CSRF-TOKEN': $(
                                                    'meta[name="csrf-token"]')
                                                .attr('content')
                                        },
                                        success: () => {
                                            $(row).removeClass(
                                                'table-danger');
                                            redirect
                                                (); // redirect after marking as read
                                        },
                                        error: () => {
                                            redirect
                                                (); // still redirect even if error
                                        }
                                    });
                                } else {
                                    redirect(); // just redirect if not red
                                }
                            });
                        }
                    });
                }
            });

            function renderShortText(wordLimit) {
                return function(data) {
                    if (!data) return '';
                    const words = data.split(/\s+/);
                    if (words.length > wordLimit) {
                        const shortText = words.slice(0, wordLimit).join(' ') + '...';
                        return `${shortText} <a href="#" class="show-more-text" data-full="${encodeURIComponent(data)}">Show More</a>`;
                    }
                    return data;
                }
            }

            // Toggle all checkboxes
            $('#select-all').on('click', function() {
                const checked = $(this).prop('checked');
                $('.row-checkbox').prop('checked', checked);
            });

            // Uncheck "Select All" if any checkbox is unchecked
            $('#customers-table').on('change', '.row-checkbox', function() {
                if (!$(this).prop('checked')) {
                    $('#select-all').prop('checked', false);
                }
            });

            // Delete selected rows
            $('#delete-selected').on('click', function() {
                const ids = $('.row-checkbox:checked').map(function() {
                    return $(this).val();
                }).get();

                if (ids.length === 0) {
                    alert('Please select at least one row to delete.');
                    return;
                }

                if (!confirm('Are you sure you want to delete selected customers?')) return;

                $.ajax({
                    url: '{{ route('customers.deleteSelected') }}', // create this route
                    method: 'POST',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        ids: ids
                    },
                    success: function(res) {
                        toastr.success(res.message ||
                            'Selected customers deleted successfully.');
                        $('#customers-table').DataTable().ajax.reload();
                        $('#select-all').prop('checked', false);
                    },
                    error: function(err) {
                        toastr.error('Something went wrong!');
                    }
                });
            });
            // Show More modal
            $(document).on('click', '.show-more-text', e => {
                e.preventDefault();
                e.stopPropagation();
                const fullText = decodeURIComponent($(e.currentTarget).data('full'));
                $('#textModalBody').text(fullText);
                $('#textModal').modal('show');
            });

            // Toggle filter box
            filterBtn?.addEventListener('click', () => filterBox.classList.toggle('d-none'));

            // Load filter values dynamically
            const loadFilterValues = (selectedField, callback = null) => {
                filterValueSelect.innerHTML = `<option value="">-- Loading --</option>`;
                if (!selectedField) {
                    filterValueSelect.innerHTML = `<option value="">-- Select --</option>`;
                    if (callback) callback();
                    return;
                }
                fetch(`${baseUrl}?ajax=1&filter_field=${encodeURIComponent(selectedField)}`, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        credentials: 'same-origin'
                    })
                    .then(res => res.ok ? res.json() : Promise.reject())
                    .then(values => {
                        let options = `<option value="">-- Select --</option>`;
                        values.forEach(val => {
                            options +=
                                `<option value="${val}" ${val===preValue?'selected':''}>${val}</option>`;
                        });
                        filterValueSelect.innerHTML = options;
                        if (callback) callback();
                    })
                    .catch(() => {
                        filterValueSelect.innerHTML = `<option value="">Error loading</option>`;
                        if (callback) callback();
                    });
            };

            // On filter_field change
            filterFieldSelect?.addEventListener('change', () => {
                loadFilterValues(filterFieldSelect.value, () => table.ajax.reload());
            });

            // On filter_value change → update URL & reload
            filterValueSelect?.addEventListener('change', () => {
                const field = filterFieldSelect.value;
                const value = filterValueSelect.value;
                const url = new URL(window.location);
                url.searchParams.set('filter_field', field);
                url.searchParams.set('filter_value', value);
                window.history.pushState({}, '', url);
                table.ajax.reload();
            });

            // On form submit → update URL & reload
            form?.addEventListener('submit', e => {
                e.preventDefault();
                const field = filterFieldSelect.value;
                const value = filterValueSelect.value;
                const url = new URL(window.location);
                url.searchParams.set('filter_field', field);
                url.searchParams.set('filter_value', value);
                window.history.pushState({}, '', url);
                table.ajax.reload();
            });

            // Live search suggestions
            const setAriaExpanded = state => input?.setAttribute('aria-expanded', state ? 'true' : 'false');
            input?.addEventListener('input', () => {
                clearTimeout(debounceTimer);
                const query = input.value.trim();
                if (!query) {
                    suggestions.innerHTML = '';
                    suggestions.style.display = 'none';
                    setAriaExpanded(false);
                    table.ajax.reload();
                    return;
                }
                debounceTimer = setTimeout(() => {
                    fetch(`${baseUrl}?ajax=1&q=${encodeURIComponent(query)}`, {
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            credentials: 'same-origin'
                        })
                        .then(res => res.ok ? res.json() : Promise.reject())
                        .then(data => {
                            let html = '';
                            if (!data || Object.keys(data).length === 0) {
                                html =
                                    `<li class="list-group-item text-muted">No results found</li>`;
                                suggestions.innerHTML = html;
                                suggestions.style.display = 'block';
                                setAriaExpanded(true);
                                return;
                            }
                            for (const [label, values] of Object.entries(data)) {
                                html +=
                                    `<li class="list-group-item bg-light fw-bold text-primary">${label}</li>`;
                                values.forEach(val => {
                                    html +=
                                        `<li class="list-group-item list-group-item-action suggestion-item" data-value="${val}" role="option" tabindex="0">${val}</li>`;
                                });
                            }
                            suggestions.innerHTML = html;
                            suggestions.style.display = 'block';
                            setAriaExpanded(true);
                        })
                        .catch(() => {
                            suggestions.innerHTML =
                                `<li class="list-group-item text-danger">Error loading suggestions</li>`;
                            suggestions.style.display = 'block';
                            setAriaExpanded(true);
                        });
                }, 300);
            });

            suggestions?.addEventListener('click', e => {
                const item = e.target.closest('.suggestion-item');
                if (item) {
                    input.value = item.dataset.value;
                    suggestions.style.display = 'none';
                    setAriaExpanded(false);
                    table.ajax.reload();
                }
            });

            document.addEventListener('click', e => {
                if (!input?.contains(e.target) && !suggestions?.contains(e.target)) {
                    suggestions.style.display = 'none';
                    setAriaExpanded(false);
                }
            });

            // Load preselected filter values
            if (preField) loadFilterValues(preField, () => table.ajax.reload());
        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
@stop
