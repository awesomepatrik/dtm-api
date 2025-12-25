@extends('layouts.app')

@section('title', 'Clients')

@section('content')

<div class="container">
    <div class="row justify-content-center mb-5">
        <div class="col">
            <div class="card">
                <div class="card-header">
                    <div class="float-left card-title">
                        EDIT CLIENT: <span>{{ strtoupper($client->name) }}</span>
                    </div>
                    <div class="text-right">
                        <a href="#" role="button" class="btn btn-success btn-sm"
                            onclick="document.getElementById('editClientForm').submit();">
                            <i class="fa fa-save"></i> Save </a>
                        <a href="{{ route('clients.show', $client) }}" role="button" class="btn btn-danger btn-sm">
                            <i class="fas fa-window-close"></i> Cancel </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('clients.update', $client) }}" method="POST" id="editClientForm">
                        @csrf
                        @method('PUT')

                        @include('pages.clients._form')

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
