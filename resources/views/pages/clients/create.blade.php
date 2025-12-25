@extends('layouts.app')

@section('title', 'Clients')

@section('content')

<div class="container">
    <div class="row justify-content-center mb-5">
        <div class="col">
            <div class="card">
                <div class="card-header">
                    <div class="card-title float-left">ADD NEW CLIENT</div>
                    <div class="text-right">
                        <a href="#" role="button" class="btn btn-success btn-sm" onclick="document.getElementById('clientForm').submit();">
                            <i class="fa fa-save"></i> Save </a>
                        <a href="{{ route('clients.index') }}" role="button" class="btn btn-danger btn-sm">
                            <i class="fas fa-window-close"></i> Cancel </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('clients.store') }}" method="POST" id="clientForm">
                        @csrf
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="inputName">Name</label>
                                    <input name="name" type="text" value="{{ old('name') }}"
                                        class="form-control @error('name') is-invalid @enderror" id="inputName">

                                    @error('name') <div class="text text-danger">{{ $message }}</div>  @enderror
                                </div>
                                <div class="form-group">
                                    <label for="inputTemplate">Template</label>
                                    <select name="template" class="custom-select " required>

                                        <option value="" selected>Select template...</option>
                                        @foreach($templates as $template)
                                            <option value="{{ $template->id }}" {{(old('template') == $template->id) ? 'selected' : ''}}>
                                                {{ $template->name }}
                                            </option>
                                        @endforeach

                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="inputCronFrequency">Conversion Frequency</label>
                                    <select name="cron_frequency" class="custom-select @error('cron_frequency') is-invalid @enderror" id="inputCronFrequency">
                                        <option value="" selected>Select frequency...</option>
                                        @foreach($frequencies as $value => $label)
                                            <option value="{{ $value }}" {{ old('cron_frequency')  == $value ? 'selected' : ''}}>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('cron_frequency') <div class="text text-danger">{{ $message }}</div>  @enderror
                                </div>


                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="inputURL">Data Source URL</label>
                                    <input name="data_source_url" type="text" value="{{ old('data_source_url') }}"
                                        class="form-control" id="inputURL">
                                </div>
                                <div class="form-group">
                                    <label for="inputForceUploadUrl">Fource Upload URL</label>
                                    <input name="force_upload_url" type="text" value="{{ old('force_upload_url') }}"
                                        class="form-control" id="inputForceUploadUrl">
                                </div>

                                <div class="form-group">
                                    <div class="custom-control custom-switch">
                                        <input name="cronjob" type="checkbox" value="1"
                                               {{ old('cronjob') ? 'checked' : '' }}
                                               class="custom-control-input" id="customSwitches">
                                        <label class="custom-control-label" for="customSwitches">Auto-convert with cronjob</label>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <div class="custom-control custom-switch">
                                        <input name="automap" type="checkbox" value="1"
                                               {{ old('auto_map') ? 'checked' : '' }}
                                               class="custom-control-input" id="autoMap">
                                        <label class="custom-control-label" for="autoMap">Auto Mapping</label>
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
