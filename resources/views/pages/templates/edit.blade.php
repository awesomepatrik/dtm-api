@extends('layouts.app')

@section('title', 'Templates')

@section('content')

<div class="container">
    <div class="row justify-content-center mb-5">
        <div class="col">
            <div class="card">
                <div class="card-header">
                    <div class="card-title float-left">
                        EDIT TEMPLATE: <span>{{ $template->name }}</span>
                    </div>
                    <div class="text-right">
                        <a href="#" role="button" class="btn btn-success btn-sm" onclick="document.getElementById('editTemplateForm').submit();">
                            <i class="fa fa-save"></i> Save </a>
                        <a href="{{ route('templates.show', $template) }}" role="button" class="btn btn-danger btn-sm">
                            <i class="fas fa-window-close"></i> Cancel </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('templates.update', $template) }}" method="POST" id="editTemplateForm">
                        @csrf
                        @method('PUT')

                        @include('pages.templates._form')

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
