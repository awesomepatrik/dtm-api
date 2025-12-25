<div class="row">
    <div class="col-sm-6">
        <div class="form-group">
            <label for="inputClient">Client</label>
            <select name="client" class="custom-select @error('client') is-invalid @enderror"  {{ $disabled ? 'disabled' : '' }}>
                <option value="" selected>Select client...</option>
                @foreach($clients as $client)
                    <option value="{{ $client->id }}" {{ old('client', $item->client_id) == $client->id ? 'selected' : ''}}>
                        {{ $client->name }}
                    </option>
                @endforeach
            </select>
            {{-- @error('client')
                <div class="text text-danger">{{ $message }}</div>
            @enderror --}}
        </div>
        <div class="form-group">
            <label for="inputEmneID">Item ID</label>
            <input name="emneid" type="text" class="form-control" id="inputEmneID" value="{{ old('emneid', $item->item_id) }}" {{ $disabled ? 'disabled' : '' }} >
        </div>
        <div class="form-group row">
            <div class="col-sm-6">
                <label for="inputRawEmnetype">Original Category</label>
                <input name="rawEmnetype" type="text" class="form-control" id="inputRawEmnetype" value="{{ $item->raw_emnetype }}" disabled>
            </div>
            <div class="col-sm-6">
                <label for="inputEmnetype">Category</label>
                <select name="emnetype" class="custom-select @error('emnetype') is-invalid @enderror" {{ $disabled ? 'disabled' : '' }}>
                    <option value="" selected>Select category...</option>
                    @foreach($categories as $k)
                        <option value="{{ $k->kategori }}" {{ old('emnetype', $item->emnetype) == $k->kategori ? 'selected' : ''}}>
                            {{ $k->kategori }}
                        </option>
                    @endforeach
                </select>
                @error('emnetype')
                    <div class="text text-danger">{{ $message }}</div>
                @enderror
            </div>
        </div>
        <div class="form-group">
            <label for="inputMaerke">Make/Brand</label>
            <input name="maerke" type="text" class="form-control" id="inputMaerke" value="{{ old('maerke', $item->maerke) }}" {{ $disabled ? 'disabled' : '' }}>
        </div>
        <div class="form-group">
            <label for="inputModel">Model</label>
            <input name="model" type="text" class="form-control" id="inputModel" value="{{ old('model', $item->model) }}" {{ $disabled ? 'disabled' : '' }}>
        </div>
        <div class="form-group">
            <label for="inputOpbygning">Structure/Sub-category</label>
            <select name="opbygning" class="custom-select" required {{ $disabled ? 'disabled' : '' }}>
                <option value="" selected>Select sub-category...</option>
                @foreach($sub_cat as $sub)
                    <option value="{{ old('opbygning', $sub->opbygning) }}" {{ $item->opbygning == $sub->opbygning ? 'selected' : ''}}>
                        {{ $sub->opbygning }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label for="inputAksel">Dimension</label>
            <input name="aksel" type="text" class="form-control" id="inputAksel" value="{{ old('aksel', $item->aksel) }}" {{ $disabled ? 'disabled' : '' }}>
        </div>
        <div class="form-group">
            <label for="inputStand">Condition</label>
            <input name="stand" type="text" class="form-control" id="inputStand" value="{{ old('stand', $item->stand) }}" {{ $disabled ? 'disabled' : '' }}>
        </div>
        <div class="form-group">
            <label for="inputAargang">Year</label>
            <input name="aargang" type="text" class="form-control @error('aargang') is-invalid @enderror" id="inputAargang" value="{{ old('aargang', $item->aargang) }}" {{ $disabled ? 'disabled' : '' }}>
            @error('aargang')
                <div class="text text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label for="inputRegdato">Registration Date</label>
            <input name="regdato" type="text" class="form-control @error('regdato') is-invalid @enderror" id="inputRegdato" value="{{ old('regdato', $item->regdato) }}" {{ $disabled ? 'disabled' : '' }}>
            @error('regdato')
                <div class="text text-danger">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-sm-6">

        <div class="form-group">
            <label for="inputSynet">Synet</label>
            <input name="synet" type="text" class="form-control" id="inputSynet" value="{{ old('synet', $item->synet) }}" {{ $disabled ? 'disabled' : '' }}>
        </div>
        <div class="form-group">
            <label for="inputStelnr">Stelnr/Frame number</label>
            <input name="stelnr" type="text" class="form-control" id="inputStelnr" value="{{ old('stelnr', $item->stelnr) }}" {{ $disabled ? 'disabled' : '' }}>
        </div>
        <div class="form-group">
            <label for="inputRefnr">Reference number</label>
            <input name="refnr" type="text" class="form-control" id="inputRefnr" value="{{ old('refnr', $item->refnr) }}" {{ $disabled ? 'disabled' : '' }}>
        </div>
        <div class="form-group">
            <label for="inputPris">Price</label>
            <input name="pris" type="text" class="form-control @error('pris') is-invalid @enderror" id="inputPris" value="{{ old('pris', $item->pris) }}" {{ $disabled ? 'disabled' : '' }}>
            @error('pris')
                <div class="text text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="form-group">
            <label for="inputDatoCreate">Date Created</label>
            <input name="datoCreate" type="text" class="form-control" id="inputDatoCreate" value="{{ old('datoCreate', $item->datoCreate) }}" {{ $disabled ? 'disabled' : '' }}>
        </div>
        <div class="form-group">
            <label for="inputDatoLastEdit">Date Updated</label>
            <input name="datoLastEdit" type="text" class="form-control" id="inputDatoLastEdit" value="{{ old('datoLastEdit', $item->datoLastEdit) }}" {{ $disabled ? 'disabled' : '' }}>
        </div>
        <div class="form-group">
            <label for="inputDatoLastEdit">Saelger:</label>
            <div class="form-group row">
                <label for="inputSaelgerName" class="col-sm-2">Name</label>
                <div class="col">
                    <input name="saelger_name" type="text" class="form-control" id="inputSaelgerName"
                    value="{{ old('saelger_name', $item->saelger['navn'] ?? '') }}" {{ $disabled ? 'disabled' : '' }}>
                </div>
            </div>
            <div class="form-group row">
                <label for="inputSaelgerEmail" class="col-sm-2">Email</label>
                <div class="col">
                    <input name="saelger_email" type="text" class="form-control" id="inputSaelgerEmail"
                    value="{{ old('saelger_email', $item->saelger['email'] ?? '') }}" {{ $disabled ? 'disabled' : '' }}>
                </div>
            </div>
        </div>
        <div class="form-group mt-3">
            <label for="inputBeskrivelse">Beskrivelse</label>
            <textarea name="beskrivelse" class="form-control" id="inputBeskrivelse" rows="8" {{ $disabled ? 'disabled' : '' }}>{{ html_entity_decode(old('beskrivelse', $item->beskrivelse)) }}</textarea>
        </div>
        @if(!$disabled)
            <div class="form-group mt-4" id="imageContainer">
                <div>
                    <label for="inputBellider" class="text-left">Images:</label>
                    <a href="#" id="addRow" role="button" class="text text-info float-right">
                        <i class="fas fa-plus-circle"></i> Add
                    </a>
                </div>
                <div class="input-group mt-2">
                    <input name="billeder[]" type="text" value="" class="form-control" id="inputBellider" placeholder="Image Url...">
                    <div class="input-group-append">
                        <button id="removeRow" type="button" class="btn btn-danger">
                            <i class="fas fa-window-close"></i>
                        </button>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
<div class="row">
    <div class="col-sm-12">
        <div class="form-group">
            <label for="inputBeskrivelse">Images:</label>
            <div class="row">
            @foreach($item->images as $img)
                <input name="billeder[]" type="hidden" value="{{ $img }}" class="form-control" id="inputBellider">
                <div class="col-sm-2 mb-2">
                    @if(substr($img, 0, 5) == 'data:')
                        <img src="{{ $img }}" alt="base64 image" width="100px" height="100px">
                        {{ Str::limit($img, 15) }}
                    @else
                        <a href="{{ $img}}" target="_blank">
                            <img src="{{ $img }}" alt="{{ $img }}" width="100px" height="100px">
                            {{ Str::limit($img, 15) }}
                        </a>
                    @endif
                </div>
            @endforeach
        </div>
        </div>
    </div>
</div>
