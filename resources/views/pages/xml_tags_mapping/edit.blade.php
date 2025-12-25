@extends('layouts.app')

@section('title', 'Templates XML Tag Mapping')

@section('content')

<div class="container">
    <div class="row justify-content-center mb-5">
        <div class="col">
            <div class="card">
                <div class="card-header">
                    <div class="card-title float-left">
                        EDIT XML TAGS MAPPING: <span>{{ strtoupper(str_replace('_', ' ', $mapped_tags->template->name)) }}</span>
                    </div>
                    <div class="text-right">
                        <a href="#" role="button" class="btn btn-success btn-sm"
                            onclick="document.getElementById('editXMLTagMappingForm').submit();">
                            <i class="fa fa-save"></i> Save </a>
                        <a href="{{ route('templates.show', $mapped_tags->template) }}" role="button" class="btn btn-danger btn-sm">
                            <i class="fas fa-window-close"></i> Cancel </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('templates.xml_tags_mapping.update', $mapped_tags->id) }}"
                            method="POST" id="editXMLTagMappingForm">

                        @csrf
                        @method('PUT')

                        @include('pages.xml_tags_mapping._form')

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
