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
            <div class="card tab-content">
                <div class="card-header">
                    <div class="float-left">
                        @include('pages.templates._tab')
                    </div>
                    <div class="card-title text-right">
                        <span>{{ strtoupper(str_replace('_', ' ', $template->name)) }}</span>
                    </div>
                </div>
                <!-- TAB PANE for TEMPLATE DETAILS -->
                <div class="card-body tab-pane active in" id="details">
                    <div class="mb-5">
                        <div class="float-right">
                            <a href="{{ route('templates.edit', $template) }}" role="button" class="btn btn-primary btn-sm">
                                <i class="fas fa-edit"></i> Edit</a>
                        </div>
                    </div>
                    @include('pages.templates._form')
                </div>
                <!-- TAB PANE for XML TAG MAPPING -->
                <div class="card-body tab-pane fade" id="tag_mapping">
                    @if($mapped_tags)
                        <div class="mb-5">
                            <div class="float-right">
                                <a href="{{ route('templates.xml_tags_mapping.edit', $mapped_tags->id) }}"
                                    role="button" class="btn btn-primary btn-sm">
                                    <i class="fas fa-edit"></i> Edit</a>
                            </div>
                        </div>
                        @include('pages.xml_tags_mapping._form')
                    @else
                        <div class="mb-5">
                            <div class="float-right">
                                <a href="{{ route('templates.xml_tags_mapping.create', $template) }}"
                                    role="button" class="btn btn-primary btn-sm">
                                    <i class="fas fa-user-plus"></i> Add </a>
                            </div>
                        </div>
                    @endif
                </div>
                <!-- TAB PANE for TEXT CHANGES -->
                <div class="card-body tab-pane fade" id="text_changes">
                    <div class="mb-5">
                        <div class="float-right">
                            <a href="{{ route('templates.text_changes.create', $template) }}" id="saveButton" role="button" class="btn btn-primary btn-sm">
                            <i class="fas fa-user-plus"></i> Add </a>
                            @if(!$text_changes->isEmpty())
                                <button class="btn btn-danger btn-sm disabled" id="deleteButton" data-toggle="modal" data-target="#deleteTextChanges" title="Delete">
                                    <i class="fa fa-window-close"></i> Delete
                                </button>
                            @endif
                        </div>
                    </div>
                    @include('pages.text_changes._list')
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('after-scripts')

<script>
    $(document).ready(function () {
        var checkBoxes = $('tbody #textChangesID');
        checkBoxes.on('click', function () {
            if(checkBoxes.filter(':checked').length > 0) {
                $('#text_changes #deleteButton').removeClass('disabled');
                $('#text_changes #saveButton').addClass('disabled');
            } else {
                $('#text_changes #deleteButton').addClass('disabled');
                $('#text_changes #saveButton').removeClass('disabled');
            }
        });

        $('tbody button').on('click', function () {
            var id = $(this).data('id');
            $('#confirmDeleteForm #text_changes').val(id);

            var form_action = '{{ route("templates.text_changes.destroy",":id") }}';
            form_action = form_action.replace(':id', $(this).data('id'));

            $('#deleteTextChanges form').attr('action', form_action);
        });

        // redirect to correct tab
        var hash = window.location.hash;
        if(hash){
            $('[href="' + hash + '"]').tab('show');
        }
    });
</script>

@endpush
