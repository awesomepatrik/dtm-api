@extends('layouts.app')

@section('title', 'Items')

@section('content')

<div class="container">
    <div class="row justify-content-center mb-5">
        <div class="col">
            <div class="card">
                <div class="card-header">
                    <div class="card-title float-left">
                        EDIT ITEM: <span>{{ $item->name }}</span>
                    </div>
                    <div class="text-right">
                        <a href="#" role="button" class="btn btn-success btn-sm" onclick="document.getElementById('editItemForm').submit();">
                            <i class="fa fa-save"></i> Save </a>
                        <a href="{{ route('items.show', $item) }}" role="button" class="btn btn-danger btn-sm">
                            <i class="fas fa-window-close"></i> Cancel </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('items.update', $item) }}" method="POST" id="editItemForm">
                        @csrf
                        @method('PUT')

                        @include('pages.items._form')

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('after-scripts')
<script type="text/javascript">
    // add row for new image path
    $("#addRow").click(function () {
        var html = '';
        html += '<div class="input-group mt-2">';
        html += '<input name="billeder[]" type="text" class="form-control" id="inputBellider" placeholder="Image Url...">'
        html += '<div class="input-group-append">'
        html += '<button id="removeRow" type="button" class="btn btn-danger">'
        html += '<i class="fas fa-window-close"></i>'
        html += '</button>'
        html += '</div>'
        html += '</div>';

        $('#imageContainer').append(html);
    });

    // remove row
    $(document).on('click', '#removeRow', function () {
        $(this).closest('#inputFormRow').remove();
    });
</script>
@endpush
