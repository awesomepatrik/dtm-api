@extends('layouts.app')

@section('title', 'Templates')

@section('content')

<div class="container">
    <div class="row justify-content-center mb-5">
        <div class="col">
            <div class="card">
                <div class="card-header">
                    <div class="card-title float-left">
                        EDIT TEXT CHANGES: <span style="text-decoration:underline;"> {{ $text->text }}</span>
                    </div>
                    <div class="text-right">
                        <a href="#" role="button" class="btn btn-success btn-sm" onclick="document.getElementById('textChangesEditForm').submit();">
                            <i class="fa fa-save"></i> Save </a>
                        <a href="{{ route('templates.show', $text->template) }}" role="button" class="btn btn-danger btn-sm">
                            <i class="fas fa-window-close"></i> Cancel </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('templates.text_changes.update', $text) }}" method="POST" id="textChangesEditForm">
                        @csrf
                        <div class="row">
                            <div class="col-sm-6 m-auto">
                                <div class="form-group">
                                    <label for="inputText">Text</label>
                                    <textarea name="text" class="form-control @error('text') is-invalid @enderror" id="inputText">{{ old('text', $text->text) }}</textarea>
                                    @error('text')
                                        <div class="text text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="inputReplace">Replace With</label>
                                    <textarea name="replace" type="text" class="form-control @error('replace') is-invalid @enderror" id="inputReplace">{{ old('replace', $text->replace) }}</textarea>
                                    @error('replace')
                                        <div class="text text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <label for="inputReplace" class="">Scope</label>
                                    <select name="scope" class="custom-select @error('scope') is-invalid @enderror" required>
                                        <option value="" {{ $text->scope == '' ? 'selected' : '' }}>Select...</option>
                                        <option value="all" {{ $text->scope == 'all' ? 'selected' : '' }}>-- all --</option>
                                        @foreach($fields as $field)
                                            <option value="{{ $field}}" {{ $text->scope == $field ? 'selected' : ''}}>
                                                {{ $field }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('scope')
                                        <div class="text text-danger">{{ $message }}</div>
                                    @enderror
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
