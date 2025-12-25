@extends('layouts.app')

@section('content')

<div class="container">
    <div class="row justify-content-center mb-5">
        <div class="col">
            @if (session('message'))
                <div class="alert alert-success">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    {{ session('message') }}
                </div>
            @endif
            <div class="card">
                <div class="card-header">
                    <div class="card-title float-left">
                        {{ strtoupper($item->name) }}
                    </div>
                    <div class="text-right">
                        <a href="{{ route('items.edit', ['item' => $item]) }}" role="button" class="btn btn-primary btn-sm">
                            <i class="fas fa-edit"></i> Edit</a>
                    </div>
                </div>
                <div class="card-body">
                    @include('pages.items._form')
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
