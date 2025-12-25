@extends('layouts.app')

@section('title', 'Templates XML Tag Mapping')

@section('content')

<div class="container">
    <div class="row justify-content-center mb-5">
        <div class="col">
            <div class="card">
                <div class="card-header">
                    <div class="card-title float-left">
                        ADD NEW XML TAG MAPPING
                    </div>
                    <div class="text-right">
                        <a href="#" role="button" class="btn btn-success btn-sm"
                                    onclick="document.getElementById('xmlTagMappingForm').submit();">
                            <i class="fa fa-save"></i> Save </a>
                        <a href="{{ route('templates.show', $template).'/#tag_mapping' }}" role="button" class="btn btn-danger btn-sm">
                            <i class="fas fa-window-close"></i> Cancel </a>
                    </div>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('templates.xml_tags_mapping.store', $template) }}" id="xmlTagMappingForm">
                        @csrf

                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="inputEmne">Emne</label>
                                    <input name="emne" type="text" class="form-control" id="inputEmne"
                                            value="{{ old('emne') }}">
                                </div>
                                <div class="form-group">
                                    <label for="inputMaerke">Maerke</label>
                                    <input name="maerke" type="text" class="form-control" id="inputMaerke"
                                            value="{{ old('maerke') }}">
                                </div>
                                <div class="form-group">
                                    <label for="inputEmnetype">Emnetype</label>
                                    <input name="emnetype" type="text" class="form-control" id="inputEmnetype"
                                            value="{{ old('emnetype') }}">
                                </div>
                                <div class="form-group">
                                    <label for="inputAksel">Aksel</label>
                                    <input name="aksel" type="text" class="form-control" id="inputAksel"
                                            value="{{ old('aksel') }}">
                                </div>
                                <div class="form-group">
                                    <label for="inputAargang">Aargang</label>
                                    <input name="aargang" type="text" class="form-control" id="inputAargang"
                                            value="{{ old('aargang') }}">
                                </div>
                                <div class="form-group">
                                    <label for="inputPris">Pris</label>
                                    <input name="pris" type="text" class="form-control" id="inputPris"
                                            value="{{ old('pris') }}">
                                </div>
                                <div class="form-group">
                                    <label for="inputRegdato">Regdato</label>
                                    <input name="regdato" type="text" class="form-control" id="inputRegdato"
                                            value="{{ old('regdato') }}">
                                </div>
                                <div class="form-group">
                                    <label for="inputDatoCreate">DatoCreate</label>
                                    <input name="datoCreate" type="text" class="form-control" id="inputDatoCreate"
                                            value="{{ old('datoCreate') }}">
                                </div>
                                <div class="form-group">
                                    <label for="inputSynet">Synet</label>
                                    <input name="synet" type="text" class="form-control" id="inputSynet"
                                            value="{{ old('synet') }}">
                                </div>
                                <div class="form-group">
                                    <label for="inputBilleder">Billeder</label>
                                    <input name="billeder" type="text" class="form-control" id="inputBilleder"
                                            value="{{ old('billeder') }}">
                                </div>
                                <div class="form-group">
                                    <label for="inputDetaljer">Detaljer</label>
                                    <input name="detaljer" type="text" class="form-control" id="inputDetaljer"
                                            value="{{ old('detaljer') }}">
                                </div>
                                <div class="form-group">
                                    <label for="inputCategories">Categories</label>
                                    <input name="categories" type="text" class="form-control" id="inputCategories"
                                           value="{{ old('categories') }}">
                                </div>
                                <div class="form-group">
                                    <label for="inputKm">KM</label>
                                    <input name="km" type="text" class="form-control" id="inputKm"
                                           value="{{ old('km') }}">
                                </div>
                                <div class="form-group">
                                    <label for="inputHours">Hours</label>
                                    <input name="hours" type="text" class="form-control" id="inputHours"
                                           value="{{ old('hours') }}">
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="inputEmneID">Emne ID</label>
                                    <input name="emneid" type="text" class="form-control" id="inputEmneID"
                                            value="{{ old('emneid') }}">
                                </div>
                                <div class="form-group">
                                    <label for="inputModel">Model</label>
                                    <input name="model" type="text" class="form-control" id="inputModel"
                                            value="{{ old('model') }}">
                                </div>
                                <div class="form-group">
                                    <label for="inputOpbygning">Opbygning</label>
                                    <input name="opbygning" type="text" class="form-control" id="inputOpbygning"
                                            value="{{ old('opbygning') }}">
                                </div>
                                <div class="form-group">
                                    <label for="inputStand">Stand</label>
                                    <input name="stand" type="text" class="form-control" id="inputStand"
                                            value="{{ old('stand') }}">
                                </div>
                                <div class="form-group">
                                    <label for="inputRefnr">Refnr</label>
                                    <input name="refnr" type="text" class="form-control" id="inputRefnr"
                                            value="{{ old('refnr') }}">
                                </div>
                                <div class="form-group">
                                    <label for="inputSaelger">Saelger</label>
                                    <input name="saelger" type="text" class="form-control" id="inputSaelger"
                                            value="{{ old('saelger') }}">
                                </div>
                                <div class="form-group">
                                    <label for="inputRegnr">Regnr</label>
                                    <input name="regnr" type="text" class="form-control" id="inputRegnr"
                                            value="{{ old('regnr') }}">
                                </div>
                                <div class="form-group">
                                    <label for="inputDatoLastEdit">DatoLastEdit</label>
                                    <input name="datoLastEdit" type="text" class="form-control" id="inputDatoLastEdit"
                                            value="{{ old('datoLastEdit') }}">
                                </div>
                                <div class="form-group">
                                    <label for="inputStelnr">Stelnr</label>
                                    <input name="stelnr" type="text" class="form-control" id="inputStelnr"
                                            value="{{ old('stelnr') }}">
                                </div>
                                <div class="form-group">
                                    <label for="inputBeskrivelse">Beskrivelse</label>
                                    <input name="beskrivelse" type="text" class="form-control" id="inputBeskrivelse"
                                            value="{{ old('beskrivelse') }}">
                                </div>
                                <div class="form-group">
                                    <label for="inputMetadata">Metadata</label>
                                    <input name="metadata" type="text" class="form-control" id="inputMetadata"
                                            value="{{ old('metadata') }}">
                                </div>
                                <div class="form-group">
                                    <label for="inputWeight">Weight</label>
                                    <input name="weight" type="text" class="form-control" id="inputWeight"
                                           value="{{ old('weight') }}">
                                </div>
                                <div class="form-group">
                                    <label for="inputNote">Note</label>
                                    <input name="note" type="text" class="form-control" id="inputNote"
                                           value="{{ old('note') }}">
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
