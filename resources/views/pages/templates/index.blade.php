@extends('layouts.app')

@section('title', 'Templates')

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
                    <div class="float-left card-title">
                        <i class="far fa-newspaper"></i> TEMPLATES
                    </div>
                    <div class="text-right">
                        <a href="{{ route('templates.create') }}" role="button" class="btn btn-primary btn-sm">
                        <i class="fas fa-user-plus"></i> Add </a>
                    </div>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-striped table-bordered table-hover table-sm" id="templates-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Item Model</th>
                                <th>Data Source Converter</th>
                                <th>Type</th>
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
        $('#templates-table').DataTable({
            processing: true,
            language: {
                processing: '<i class="text-primary fa fa-spinner fa-spin fa-3x fa-fw"></i><span class="sr-only">Loading..n.</span> '
            },
            serverSide: true,
            order: [],
            ajax: '{!! route('templates.datatables') !!}',
            columns: [
                { data: 'id' },
                { data: 'name' },
                { data: 'itemtype' },
                { data: 'data_source_converter' },
                { data: 'template_type' },
                { data: 'action', className: 'text-center' }
            ]
        });
    });

</script>

@endpush
