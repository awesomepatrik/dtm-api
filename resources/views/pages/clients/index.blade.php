@extends('layouts.app')

@section('title', 'Clients')

@section('content')

<div class="container">
    <div class="row justify-content-center mb-5">
        <div class="col">
            @if (session('message'))
                <div class="alert alert-success">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    {{ session('message') }}
                </div>
            @endif
            <div class="card">
                <div class="card-header">
                    <div class="card-title float-left">
                        <i class="fas fa-user-tie"></i> CLIENTS
                    </div>
                    <div class="text-right">
                        <a href="{{ route('clients.create') }}" role="button" class="btn btn-primary btn-sm">
                        <i class="fas fa-user-plus"></i> Add </a>
                    </div>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-striped table-hover table-bordered table-sm" id="clients-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Template</th>
                                <th>Item Count</th>
                                <th>Active</th>
                                <th>Auto-convert</th>
                                <th>Frequency</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('after-scripts')
    <script>
        $(function() {
            $('#clients-table').DataTable({
                processing: true,
                language:
                    { processing: '<i class="text-primary fa fa-spinner fa-spin fa-3x fa-fw"></i><span class="sr-only">Loading..n.</span> '},
                serverSide: true,
                ajax: '{!! route('clients.datatables') !!}',
                columns: [
                    { data: 'id', name: 'clients.id' },
                    { data: 'name', name: 'clients.name' },
                    { data: 'template.name', name: 'template.name', defaultContent: '' },
                    { data: 'count', className: 'text-center' },
                    { data: 'active', className: 'text-center' },
                    { data: 'cronjob', className: 'text-center' },
                    { data: 'cron_frequency', className: 'text-center' },
                    { data: 'action', className: 'text-center' },
                ],
            });
        });
    </script>

@endpush
