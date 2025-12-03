@extends('layouts.admin')

@push('style')
    <link rel="stylesheet" href="{{ URL::asset('assets/admin/js/plugins/datatables/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ URL::asset('assets/admin/js/plugins/datatables/datatables.min.css') }}">
@endpush

@section('content')
    <div class="app-content-area">
        <div class="app-content-wrap">
            <div class="container-fluid">
                <div class="col-xl-12">
                    <div class="card">
                        <div class="card-header justify-between">
                            <h4 class="">Short URLs</h4>
                            <!-- Modal -->
                            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                                aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            ...
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Close</button>
                                            <button type="button" class="btn btn-primary">Save changes</button>
                                        </div>
                                    </div>
                                </div>
                            </div>



                            <div class="col-auto text-end float-end ms-auto download-grp">
                                <a href="{{ route('shorturl.form') }}" class="btn btn-outline-primary btn-sm modal_open">
                                    Add New Link
                                </a>
                            </div>


                        </div>

                        <div class="card-body pt-15">
                            <div class="table-responsive">
                                <table id="datatable" class="display table-responsive" cellspacing="0" width="100%">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Original URL</th>
                                            <th>Short URL</th>
                                            <th>Click Count</th>
                                            <th>Created</th>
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
                    [0, 'desc']
                ], // Sort by Created

                ajax: {
                    url: "{{ route('shorturl.index') }}",
                    error: function(xhr) {
                        console.error(xhr.responseText);
                    }
                },

                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'original_url',
                        name: 'original_url'
                    },
                    {
                        data: 'short_code',
                        name: 'short_code'
                    },
                    {
                        data: 'click_count',
                        name: 'click_count'
                    },
                    {
                        data: 'created_at',
                        name: 'created_at'
                    }
                ],

                columnDefs: [{
                    orderable: false,
                    targets: []
                }]
            });

        });
    </script>
@endpush
