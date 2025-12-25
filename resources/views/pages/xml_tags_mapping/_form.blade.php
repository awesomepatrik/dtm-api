<div class="row">
    <div class="col-sm-6">
        <div class="form-group">
            <label for="inputEmne">Emne</label>
            <input name="emne" type="text" class="form-control" id="inputEmne"
                    value="{{ old('emne', $mapped_tags->emne) }}" {{ $disabled ? 'disabled' : '' }} >
        </div>
        <div class="form-group">
            <label for="inputMaerke">Maerke</label>
            <input name="maerke" type="text" class="form-control" id="inputMaerke"
                    value="{{ old('maerke', $mapped_tags->maerke) }}" {{ $disabled ? 'disabled' : '' }} >
        </div>
        <div class="form-group">
            <label for="inputEmnetype">Emnetype</label>
            <input name="emnetype" type="text" class="form-control" id="inputEmnetype"
                    value="{{ old('emnetype', $mapped_tags->emnetype) }}" {{ $disabled ? 'disabled' : '' }} >
        </div>
        <div class="form-group">
            <label for="inputAksel">Aksel</label>
            <input name="aksel" type="text" class="form-control" id="inputAksel"
                    value="{{ old('aksel', $mapped_tags->aksel) }}" {{ $disabled ? 'disabled' : '' }} >
        </div>
        <div class="form-group">
            <label for="inputAargang">Aargang</label>
            <input name="aargang" type="text" class="form-control" id="inputAargang"
                    value="{{ old('aargang', $mapped_tags->aargang) }}" {{ $disabled ? 'disabled' : '' }} >
        </div>
        <div class="form-group">
            <label for="inputPris">Pris</label>
            <input name="pris" type="text" class="form-control" id="inputPris"
                    value="{{ old('pris', $mapped_tags->pris) }}" {{ $disabled ? 'disabled' : '' }} >
        </div>
        <div class="form-group">
            <label for="inputRegdato">Regdato</label>
            <input name="regdato" type="text" class="form-control" id="inputRegdato"
                    value="{{ old('regdato', $mapped_tags->regdato) }}" {{ $disabled ? 'disabled' : '' }} >
        </div>
        <div class="form-group">
            <label for="inputDatoCreate">DatoCreate</label>
            <input name="datoCreate" type="text" class="form-control" id="inputDatoCreate"
                    value="{{ old('datoCreate', $mapped_tags->datoCreate) }}" {{ $disabled ? 'disabled' : '' }} >
        </div>
        <div class="form-group">
            <label for="inputSynet">Synet</label>
            <input name="synet" type="text" class="form-control" id="inputSynet"
                    value="{{ old('synet', $mapped_tags->synet) }}" {{ $disabled ? 'disabled' : '' }} >
        </div>
        <div class="form-group">
            <label for="inputBilleder">Billeder</label>
            <input name="billeder" type="text" class="form-control" id="inputBilleder"
                    value="{{ old('billeder', $mapped_tags->billeder) }}" {{ $disabled ? 'disabled' : '' }} >
        </div>
        <div class="form-group">
            <label for="inputDetaljer">Detaljer</label>
            <input name="detaljer" type="text" class="form-control" id="inputDetaljer"
                    value="{{ old('detaljer', $mapped_tags->detaljer) }}" {{ $disabled ? 'disabled' : '' }} >
        </div>
        <div class="form-group">
            <label for="inputCategories">Categories</label>
            <input name="categories" type="text" class="form-control" id="inputCategories"
                   value="{{ old('categories', $mapped_tags->categories) }}" {{ $disabled ? 'disabled' : '' }} >
        </div>
        <div class="form-group">
            <label for="inputKm">KM</label>
            <input name="km" type="text" class="form-control" id="inputKm"
                   value="{{ old('km', $mapped_tags->km) }}" {{ $disabled ? 'disabled' : '' }} >
        </div>
        <div class="form-group">
            <label for="inputHours">Hours</label>
            <input name="hours" type="text" class="form-control" id="inputHours"
                   value="{{ old('hours', $mapped_tags->hours) }}" {{ $disabled ? 'disabled' : '' }} >
        </div>
    </div>
    <div class="col-sm-6">
        <div class="form-group">
            <label for="inputEmneID">Emne ID</label>
            <input name="emneid" type="text" class="form-control" id="inputEmneID"
                    value="{{ old('emneid', $mapped_tags->emneid) }}" {{ $disabled ? 'disabled' : '' }} >
        </div>
        <div class="form-group">
            <label for="inputModel">Model</label>
            <input name="model" type="text" class="form-control" id="inputModel"
                    value="{{ old('model', $mapped_tags->model) }}" {{ $disabled ? 'disabled' : '' }} >
        </div>
        <div class="form-group">
            <label for="inputOpbygning">Opbygning</label>
            <input name="opbygning" type="text" class="form-control" id="inputOpbygning"
                    value="{{ old('opbygning', $mapped_tags->opbygning) }}" {{ $disabled ? 'disabled' : '' }} >
        </div>
        <div class="form-group">
            <label for="inputStand">Stand</label>
            <input name="stand" type="text" class="form-control" id="inputStand"
                    value="{{ old('stand', $mapped_tags->stand) }}" {{ $disabled ? 'disabled' : '' }} >
        </div>
        <div class="form-group">
            <label for="inputRefnr">Refnr</label>
            <input name="refnr" type="text" class="form-control" id="inputRefnr"
                    value="{{ old('refnr', $mapped_tags->refnr) }}" {{ $disabled ? 'disabled' : '' }} >
        </div>
        <div class="form-group">
            <label for="inputSaelger">Saelger</label>
            <input name="saelger" type="text" class="form-control" id="inputSaelger"
                    value="{{ old('saelger', $mapped_tags->saelger) }}" {{ $disabled ? 'disabled' : '' }} >
        </div>
        <div class="form-group">
            <label for="inputRegnr">Regnr</label>
            <input name="regnr" type="text" class="form-control" id="inputRegnr"
                    value="{{ old('regnr', $mapped_tags->regnr) }}" {{ $disabled ? 'disabled' : '' }} >
        </div>
        <div class="form-group">
            <label for="inputDatoLastEdit">DatoLastEdit</label>
            <input name="datoLastEdit" type="text" class="form-control" id="inputDatoLastEdit"
                    value="{{ old('datoLastEdit', $mapped_tags->datoLastEdit) }}" {{ $disabled ? 'disabled' : '' }} >
        </div>
        <div class="form-group">
            <label for="inputStelnr">Stelnr</label>
            <input name="stelnr" type="text" class="form-control" id="inputStelnr"
                    value="{{ old('stelnr', $mapped_tags->stelnr) }}" {{ $disabled ? 'disabled' : '' }} >
        </div>
        <div class="form-group">
            <label for="inputBeskrivelse">Beskrivelse</label>
            <input name="beskrivelse" type="text" class="form-control" id="inputBeskrivelse"
                    value="{{ old('beskrivelse', $mapped_tags->beskrivelse) }}" {{ $disabled ? 'disabled' : '' }} >
        </div>
        <div class="form-group">
            <label for="inputMetadata">Metadata</label>
            <input name="metadata" type="text" class="form-control" id="inputMetadata"
                    value="{{ old('metadata', $mapped_tags->metadata) }}" {{ $disabled ? 'disabled' : '' }} >
        </div>
        <div class="form-group">
            <label for="inputWeight">Weight</label>
            <input name="weight" type="text" class="form-control" id="inputWeight"
                   value="{{ old('weight', $mapped_tags->weight) }}" {{ $disabled ? 'disabled' : '' }} >
        </div>
        <div class="form-group">
            <label for="inputNote">Note</label>
            <input name="note" type="text" class="form-control" id="inputNote"
                   value="{{ old('note', $mapped_tags->note) }}" {{ $disabled ? 'disabled' : '' }} >
        </div>
    </div>
</div>
