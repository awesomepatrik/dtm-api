@extends('layouts.app')

@section('title', 'Items')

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
                        <i class="fas fa-truck"></i> ITEMS
                    </div>
                    <div class="text-right">
                        <a href="{{ route('items.create') }}" role="button" class="btn btn-primary btn-sm" title="Add New Item">
                        <i class="fas fa-user-plus"></i> Add </a>
                    </div>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-striped table-hover table-bordered table-sm" id="items-table">
                        <thead>
                            <tr>
                                <th>Client</th>
                                <th>Item ID</th>
                                <th>Ref.No.</th>
                                <th>Emnetype</th>
                                <th>Mærke</th>
                                <th>Model</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@include('pages.client_item_categories._item_mapping_form')

@endsection

@push('after-scripts')
    <script>
    $(function() {
        $('#items-table').DataTable({
            processing: true,
            language: {
                processing: '<i class="text-primary fa fa-spinner fa-spin fa-3x fa-fw"></i><span class="sr-only">Loading..n.</span> '
                },
            serverSide: true,
            order: [],
            ajax: '{!! route('items.datatables') !!}',
            columns: [
                { data: 'client.name', name: 'client.name' },
                { data: 'item_id' },
                { data: 'referenceno', name: 'body->refnr', defaultContent: '' },
                { data: 'category', name: 'body->emnetype', defaultContent: '' },
                { data: 'make', name: 'body->maerke', defaultContent: '' },
                { data: 'mowdel', name: 'body->model', defaultContent: '', width: '20%' },
                { data: 'action', className: 'text-center' },
            ],
        });
    });

    $(document).ready(function(){
        $('#items-table').on('click', '#btnMapItem', function()
        {
            var row = $(this).closest("tr");
            var id = row.data('client_id');

            $('#inputClient').val(row.find("td:eq(0)").text());
            $('#inputItemID').val(row.find("td:eq(1)").text());
            $('#inputOrigEmnetype').val(row.find("td:eq(3)").text());
            $('#inputMake').val(row.find("td:eq(4)").text());
            $('#inputModel').val(row.find("td:eq(5)").text());
            $('#inputKategori').val(row.data("emnetype"));

            var form_action = '{{ route("clients.items.item_category_mapping", ":client_id") }}';
            form_action = form_action.replace(':client_id', id);

            $('#addItemMapping form').attr('action', form_action);
        });
    });

    function check_undefined($var)
    {
        if (typeof($var) !== 'undefined' || $var !== null)
            return $var;
        else
            return '';
    }
    </script>
@endpush
