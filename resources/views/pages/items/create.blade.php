@extends('layouts.app')

@section('title', 'Items')

@section('content')

<div class="container">
    <div class="row justify-content-center mb-5">
        <div class="col">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-sm-6">
                            ADD NEW ITEM
                        </div>
                        <div class="col-sm-6 text-right">
                            <a href="#" role="button" class="btn btn-success btn-sm" onclick="document.getElementById('itemForm').submit();">
                                <i class="fa fa-save"></i> Save </a>
                            <a href="{{ route('items.index') }}" role="button" class="btn btn-danger btn-sm">
                                <i class="fas fa-window-close"></i> Cancel </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('items.store') }}" id="itemForm">
                        @csrf

                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="inputClient">Client</label>
                                    <select name="client" class="custom-select @error('client') is-invalid @enderror" required>
                                        <option value="" selected>Select client...</option>
                                        @foreach($clients as $client)
                                            <option value="{{ $client->id }}" {{ old('client') == $client->id ? 'selected' : ''}}>
                                                {{ $client->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('client')
                                        <div class="text text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="inputEmneID">Item ID</label>
                                    <input name="emneid" type="text" value="{{ old('emneid') }}" class="form-control" id="inputEmneID">
                                </div>
                                <div class="form-group">
                                    <label for="inputEmnetype">Main category</label>
                                    {{-- <input name="emnetype" type="text" value="{{ old('emnetype') }}" class="form-control" id="inputEmnetype"> --}}
                                    <select name="emnetype" class="custom-select @error('emnetype') is-invalid @enderror" required>
                                        <option value="" selected>Select category...</option>
                                        @foreach($categories as $k)
                                            <option value="{{ $k->kategori }}" {{ old('emnetype') == $k->kategori ? 'selected' : ''}}>
                                                {{ $k->kategori }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('emnetype')
                                        <div class="text text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="inputMaerke">Make/Brand</label>
                                    <input name="maerke" type="text" value="{{ old('maerke') }}" class="form-control" id="inputMaerke">
                                </div>
                                <div class="form-group">
                                    <label for="inputModel">Model</label>
                                    <input name="model" type="text" value="{{ old('model') }}" class="form-control" id="inputModel">
                                </div>
                                <div class="form-group">
                                    <label for="inputOpbygning">Structure/Sub-category</label>
                                    <select name="opbygning" class="custom-select" required>
                                        <option value="" selected>Select sub-category...</option>
                                        @foreach($sub_cat as $sub)
                                            <option value="{{ $sub->opbygning }}" {{ old('opbygning') == $sub->opbygning ? 'selected' : ''}}>
                                                {{ $sub->opbygning }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="inputAksel">Dimension</label>
                                    <input name="aksel" type="text" value="{{ old('aksel') }}" class="form-control" id="inputAksel">
                                </div>
                                <div class="form-group">
                                    <label for="inputStand">Condition</label>
                                    <input name="stand" type="text" value="{{ old('stand') }}" class="form-control" id="inputStand">
                                </div>
                                <div class="form-group">
                                    <label for="inputAargang">Year</label>
                                    <input name="aargang" type="text" value="{{ old('aargang') }}"
                                        class="form-control @error('aargang') is-invalid @enderror"
                                        id="inputAargang">
                                    @error('aargang')
                                        <div class="text text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="inputRegdato">Registration No.</label>
                                    <input name="regnr" type="text" value="{{ old('regnr') }}"
                                        class="form-control @error('regnr') is-invalid @enderror" id="inputRegNr">
                                    @error('regnr')
                                        <div class="text text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="inputRegdato">Registration date</label>
                                    <input name="regdato" type="text" value="{{ old('regdato') }}"
                                        class="form-control @error('regdato') is-invalid @enderror" id="inputRegdato">
                                    @error('regdato')
                                        <div class="text text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label for="inputStelnr">Stelnr/Frame number</label>
                                    <input name="stelnr" type="text" value="{{ old('stelnr') }}" class="form-control" id="inputStelnr">
                                </div>
                                <div class="form-group">
                                    <label for="inputSynet">Synet</label>
                                    <input name="synet" type="text" value="{{ old('synet') }}" class="form-control" id="inputSynet">
                                </div>
                                <div class="form-group">
                                    <label for="inputRefnr">Reference number</label>
                                    <input name="refnr" type="text" value="{{ old('refnr') }}" class="form-control" id="inputRefnr">
                                </div>
                                <div class="form-group">
                                    <label for="inputPris">Price</label>
                                    <input name="pris" type="text" value="{{ old('pris') }}"
                                        class="form-control @error('pris') is-invalid @enderror" id="inputPris">
                                    @error('pris')
                                        <div class="text text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="inputDatoLastEdit">Seller:</label>
                                    <div class="form-group row">
                                        <label for="inputSaelgerName" class="col-sm-2">Name</label>
                                        <div class="col">
                                            <input name="saelger_name" type="text" value="{{ old('saelger_name') }}"
                                                class="form-control" id="inputSaelgerName">
                                        </div>
                                    </div>
                                    <div class="form-group row">
                                        <label for="inputSaelgerEmail" class="col-sm-2">Email</label>
                                        <div class="col">
                                            <input name="saelger_email" type="text" value="{{ old('saelger_email') }}"
                                                class="form-control" id="inputSaelgerEmail">
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group mt-2">
                                    <label for="inputBeskrivelse">Description</label>
                                    <textarea name="beskrivelse" class="form-control" id="inputBeskrivelse" rows="10"></textarea>
                                </div>
                                <div class="form-group mt-4" id="imageContainer">
                                    <div>
                                        <label for="inputBellider" class="text-left">Images:</label>
                                        <a href="#" id="addRow" role="button" class="text text-info float-right">
                                            <i class="fas fa-plus-circle"></i> Add
                                        </a>
                                    </div>
                                    <div class="input-group mt-2">
                                        <input name="billeder[]" type="text" value="{{ old('billeder[0]') }}" class="form-control" id="inputBellider" placeholder="Image Url...">
                                        <div class="input-group-append">
                                            <button id="removeRow" type="button" class="btn btn-danger">
                                                <i class="fas fa-window-close"></i>
                                            </button>
                                        </div>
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
        $(this).closest('.input-group').remove();
    });
</script>
@endpush
