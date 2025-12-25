@extends('layouts.app')

@section('content')

<div class="container ">
    <div class="row justify-content-center mb-5">
        <div class="col-md-8">
            @if(session('message'))
                <div class="mt-5 alert @if(session('alert_color')) {{session('alert_color')}} @else alert-success @endif" role="alert">
                    {{ session('message') }}
                </div>
            @endif
            <div class="card">
                <div class="card-header">
                    Enter URL of XML file
                </div>
                <div class="card-body">

                    <form action="{{ route('post.xml') }}" method="POST" autocomplete="off">

                        @csrf

                        <div class="form-group">

                            {{-- <label for="fileInput">Data Source: </label> --}}

                            <input id="xml" type="text" class="form-control @error('url') is-invalid @enderror" name="url" value="{{ old('url') }}" required autofocus >
                            
                            @error('url')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <input type="submit" class="btn btn-secondary" value="Get raw data">
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- filter reset button --}}
    @if ($filter)
        <a type="button" href="{{ route('get.xml') }}" class="mb-5 btn btn-primary">Remove Filter</a>
    @endif
    
    {{-- table --}}
    @if (isset($xml))
        <div class="row">
            <div class="col-sm-12">
                <table class="table table-striped table-dark">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">name</th>
                            <th scope="col">Parse Status</th>
                            <th scope="col">generated on</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($xml as $key => $value)
                            <tr>
                                <th scope="row">
                                    <a href="?fd={{ $value->id }}" class="small">
                                        <small>
                                            <span class="badge badge-dark">
                                                <i data-feather="filter"></i>
                                            </span>
                                        </small>
                                    </a>
                                    {{ $key + 1 }}
                                </th>
                                {{-- name --}}
                                <td>
                                    <p>
                                        <a href="{{$value->url}}" target="blank">{{ Str::limit($value->url, 35) }}</a>
                                        <br>
                                        @if ($value->size == 'pending' || $value->size == 'error')
                                            {{ $value->name }}
                                        @else
                                            <a href="{{url("storage/xml/$value->name")}}" target="blank">
                                                {{ $value->name }}
                                            </a>
                                        @endif
                                        <br>
                                        <small>{{ $value->size }}</small>
                                    </p>
                                </td>
                                {{-- Parse Status --}}
                                <td>
                                    {{ $value->parse_status }}
                                    @if ($value->parse_status == "finished")
                                        <small>
                                            <a href="{{url("storage/formated/$value->name")}}" target="blank">View</a>
                                        </small>
                                    @endif
                                </td>
                                {{-- Generated At --}}
                                <td>{{ $value->created_at }}</td>
                                {{-- actions --}}
                                <td>
                                    {{-- jquery selector .tbl-parse-btn --}}
                                    <button type="button" class="btn btn-sm btn-primary tbl-parse-btn" data-id="{{ $value->id }}" >Parse</button>
                                    <a type="button" href="{{ route('update.xml', ['id' => $value->id]) }}" class="btn btn-sm btn-success">Update</a>
                                    <a type="button" href="{{ route('delete.xml', ['id' => $value->id]) }}" class="btn btn-sm btn-danger">Delete</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- modal --}}
    <div class="modal fade" id="ParseModal" tabindex="-1" role="dialog" aria-labelledby="ParseModal" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <form class="parse_form" action="" method="post">
                    <div class="modal-header">
                        <h5 class="modal-title">Parse XML</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <b>URL:</b> 
                        <p class="url"></p>
                        <b>NAME:</b> 
                        <p class="name"></p>
                        <b>SIZE:</b> 
                        <p class="size"></p>
                        <b>GENERATED ON:</b>
                        <p class="go"></p>
                    </div>
                    <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        @csrf
                        <button type="submit" class="btn btn-primary">Parse</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
