@extends('layouts.admin')

@push('style')
    <link rel="stylesheet" href="{{ URL::asset('assets/admin/js/plugins/datatables/datatables.min.css') }}">
@endpush

@section('content')
    <div class="app-content-area">
        <div class="app-content-wrap">
            <div class="container-fluid">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header justify-between">
                            <h4 class="">Companies</h4>

                            <div class="col-auto text-end float-end ms-auto download-grp">
                                <a href="{{ route('company.form') }}" class="btn btn-outline-primary btn-sm modal_open">
                                    Invite User
                                </a>
                            </div>
                        </div>

                        <div class="card-body pt-15">
                            <div class="table-responsive">
                                <table id="datatable" class="display table" cellspacing="0" width="100%">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Total Users</th>
                                            <th>Total Generated Links</th>
                                            <th>Total URL Hits</th>
                                            <th>Created At</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ URL::asset('assets/admin/js/plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ URL::asset('assets/admin/js/plugins/datatables/datatables.min.js') }}"></script>

    <script>
        $(document).ready(function() {

            $('#datatable').DataTable({
                processing: true,
                serverSide: true,
                lengthMenu: [10, 20, 50, 100],

                order: [
                    [6, 'desc']
                ],

                ajax: {
                    url: "{{ route('company.index') }}",
                    type: "GET",
                    error: function(xhr) {
                        console.error(xhr.responseText);
                    }
                },

                columns: [{
                        data: 'id',
                        name: 'id',
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'email',
                        name: 'email'
                    },
                    {
                        data: 'users_count',
                        name: 'users_count',
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'total_generate_link',
                        name: 'total_generate_link',
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'total_url_hit',
                        name: 'total_url_hit',
                        searchable: false,
                        orderable: false
                    },
                    {
                        data: 'created_at',
                        name: 'created_at'
                    }
                ],
            });

        });
    </script>
@endpush
