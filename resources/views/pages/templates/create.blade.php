@extends('layouts.app')

@section('title', 'Templates')

@section('content')

<div class="container">
    <div class="row justify-content-center mb-5">
        <div class="col">
            <div class="card">
                <div class="card-header">
                    <div class="card-title float-left">
                        ADD NEW TEMPLATE
                    </div>
                    <div class="text-right">
                        <a href="#" role="button" class="btn btn-success btn-sm" onclick="document.getElementById('templateForm').submit();">
                            <i class="fa fa-save"></i> Save </a>
                        <a href="{{ route('templates.index') }}" role="button" class="btn btn-danger btn-sm">
                            <i class="fas fa-window-close"></i> Cancel </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('templates.store') }}" method="POST" id="templateForm">
                        @csrf
                        <div class="row">
                            <div class="col-sm-8">
                                <div class="form-group row">
                                    <label for="inputName" class="col-sm-3 col-form-label">Name</label>
                                    <div class="col">
                                        <input name="name" type="text" class="form-control @error('name') is-invalid @enderror" id="inputName"
                                        value="{{ old('name') }}">
                                        @error('name')
                                            <div class="col-sm-3"></div>
                                            <div class="col text text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="inputItemType" class="col-sm-3 col-form-label">Item Model</label>
                                    <div class="col">
                                        <select name="itemtype" class="custom-select @error('itemtype') is-invalid @enderror" id="inputItemType">
                                            <option value="" selected>Select ...</option>
                                            @foreach($itemModels as $model)
                                                <option value="{{ $model }}" {{ old('itemtype') == $model ? 'selected' : '' }}>
                                                    {{ $model }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('itemtype')
                                            <div class="col-sm-3"></div>
                                            <div class="col text text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="inputTemplateType" class="col-sm-3 col-form-label">Template Type</label>
                                    <div class="col">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="template_type" value="converter"
                                                    class="@error('template_type') is-invalid @enderror"
                                                    {{ old('template_type') == 'converter' ? 'checked' : ''}} >
                                            <label class="form-check-label" for="exampleRadios1">Converter</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="template_type" value="scraper"
                                                    class="@error('template_type') is-invalid @enderror"
                                                    {{ old('template_type') == 'scraper' ? 'checked' : ''}} >
                                            <label class="form-check-label" for="exampleRadios1">Scraper</label>
                                        </div>
                                        @error('template_type')
                                            <div class="col-sm-3"></div>
                                            <div class="col text text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="inputItemType" class="col-sm-3 col-form-label">Data Source Processor</label>
                                    <div class="col">
                                        <select name="data_source_converter" class="custom-select @error('data_source_converter') is-invalid @enderror" id="inputDataSourceConverter">
                                            <option value="" selected>Select processor...</option>
                                            @foreach($processors as $processor)
                                                <option data-type="{{ $processor['type'] }}"
                                                    value="{{ $processor['class'] }}"
                                                    {{ old('data_source_converter') == $processor['class'] ? 'selected' : ''}} >
                                                    {{ $processor['class'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('data_source_converter')
                                            <div class="col-sm-3"></div>
                                            <div class="col text text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-4 px-5">
                                <div class="form-group row">
                                    <div class="custom-control custom-switch">
                                        <input name="allow_xml_tag_mapping" type="checkbox" class="custom-control-input" id="customAllowXmlTagMapping"
                                            {{ old('allow_xml_tag_mapping') ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="customAllowXmlTagMapping">Allow XML Tag Mapping</label>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="custom-control custom-switch">
                                        <input name="delete_replaced_tags" type="checkbox" class="custom-control-input" id="customDeleteReplacedTags"
                                            {{ old('delete_replaced_tags') ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="customDeleteReplacedTags">Delete Replaced Tags</label>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="custom-control custom-switch">
                                        <input name="save_images" type="checkbox" class="custom-control-input" id="customSaveImages"
                                            {{ old('save_images') ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="customSaveImages">Save Images?</label>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="custom-control custom-switch">
                                        <input name="sanitize" type="checkbox" class="custom-control-input" id="customSanitize"
                                            {{ old('sanitize') ? 'checked' : '' }}>
                                        <label class="custom-control-label" for="customSanitize">Sanitize?</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('after-scripts')
<script>
    $(document).ready(function () {

        // template_type
        var template_type = $("input[name='template_type']");
        var target = $("select[name='data_source_converter']");

        display_list(template_type.filter(':checked').val(), target);

        template_type.on('click', function() {
            display_list(template_type.filter(':checked').val(), target);
            target.val(target.children("option:first").val());
        });

        function display_list(type, target)
        {
            target.children().not(':first').hide();
            target.children('option[data-type="'+ type +'"]').show();
        }
    });
</script>
@endpush
