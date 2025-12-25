
@if(request()->url() == route('clients.edit', $client))
    <div class="form-group row">
        <label for="inputName" class="col-sm-2 col-form-label">Name</label>
        <div class="col">
            <input name="name" type="text" class="form-control @error('name') is-invalid @enderror" id="inputName"
            value="{{ old('name', $client->name) }}">
        </div>
        @error('name')
            <div class="col-sm-2"></div>
            <div class="col text text-danger">{{ $message }}</div>
        @enderror
    </div>
@endif
<div class="form-group row">
    <label for="inputDataSourceURL" class="col-sm-2 col-form-label">Data Source URL</label>
    <div class="col">
        @if(request()->url() == route('clients.edit', $client))
            <input name="data_source_url" type="text" class="form-control" id="inputDataSourceURL"
            value="{{ old('data_source_url', $client->data_source_url) }}" {{ $disabled ? 'disabled' : '' }}>
        @else
            <a href="{{ $client->data_source_url }}" target="_blank">{{ $client->data_source_url }}</a>
        @endif
    </div>
</div>
<div class="form-group row">
    <label for="inputForceUpload" class="col-sm-2 col-form-label">Force Upload URL</label>
    <div class="col">
        <input name="force_upload_url" type="text" class="form-control" id="inputForceUpload"
        value="{{ old('force_upload_url', $client->force_upload_url) }}" {{ $disabled ? 'disabled' : '' }}>
    </div>
</div>
<div class="row">
    <div class="col-md-8">
        <div class="form-group row">
            <label for="inputCronFrequency" class="col-sm-3 col-form-label">Conversion Frequency</label>
            <div class="col">
                <select name="cron_frequency" class="custom-select @error('cron_frequency') is-invalid @enderror" id="inputCronFrequency" {{ $disabled ? 'disabled' : ''}}>
                    <option value="" selected>Select frequency...</option>
                    @foreach($frequencies as $value => $label)
                        <option value="{{ $value }}" {{ $client->cron_frequency == $value ? 'selected' : ''}}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="form-group row">
            <label for="inputSourceType" class="col-sm-3 col-form-label">Template</label>
            <div class="col">
                @if($client->template()->exists() || request()->url() == route('clients.edit', $client))
                <select name="template" class="custom-select" {{ $disabled ? 'disabled' : '' }}>
                    <option value="" selected>Select template...</option>
                    @foreach($templates as $template)
                        <option value="{{ $template->id }}" {{ old('template', $client->template_id )== $template->id ? 'selected' : ''}}>
                            {{ $template->name }}
                        </option>
                    @endforeach
                </select>
                @else
                    <span class="text-danger">Template not found!</span>
                @endif
            </div>
        </div>
        <div class="form-group row">
            @if(request()->url() == route('clients.show', $client))
                <label for="inputSourceType" class="col-sm-3 col-form-label">Data Source Type</label>
                <div class="col">
                    @if($client->template()->exists())
                        <input type="text" class="form-control" id="inputSourceType" value="{{ $client->template->data_source_converter }}" disabled>
                    @else
                        <span class="text-danger">Template not found!</span>
                    @endif
                </div>

            @endif
        </div>
    </div>
    <div class="col-md-4 px-5">
        <div class="form-group row">
            <div class="custom-control custom-switch">
                <input name="cronjob" type="checkbox" class="custom-control-input" id="customCronJobSwitch"
                    {{ old('cronjob', $client->cronjob) ? 'checked' : '' }} {{ $disabled ? 'disabled' : '' }}>
                <label class="custom-control-label" for="customCronJobSwitch">Auto-convert</label>
            </div>
        </div>
        <div class="form-group row">
            <div class="custom-control custom-switch">
                <input name="active" type="checkbox" class="custom-control-input" id="customActiveSwitch"
                    {{ old('active', $client->active) ? 'checked' : '' }} {{ $disabled ? 'disabled' : '' }}>
                <label class="custom-control-label" for="customActiveSwitch">Active</label>
            </div>
        </div>
        <div class="form-group row">
            <div class="custom-control custom-switch">
                <input name="automap" type="checkbox" class="custom-control-input" id="autoMap"
                     {{ old('auto_map', $client->auto_map) ? 'checked' : '' }} {{ $disabled ? 'disabled' : '' }}>
                <label class="custom-control-label" for="autoMap">Auto Mapping</label>
            </div>
        </div>
        @if(request()->url() == route('clients.show', $client))
            <div class="form-group row">
                <span>Item Count: &nbsp;</span> <strong class="text-success">{{ $client->items->count()}}</strong>
            </div>
            @if (file_exists(public_path().Storage::url('converted_data/'.$client->slug.'.xml')))
            <div class="form-group row">
                <span>Generated XML: &nbsp;</span>
                    <a style="text-decoration: underline" href="{{ Storage::url('converted_data/'.$client->slug.'.xml') }}" target="_blank">
                        {{ $client->slug.'.xml' }}
                    </a>
                </div>
            @endif
        @endif
    </div>
</div>



