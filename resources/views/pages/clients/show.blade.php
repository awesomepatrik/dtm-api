@extends('layouts.app')

@section('title', 'Clients')

@section('content')

<div class="container">
    <div class="row justify-content-center mb-5">
        <div class="col">
            @if (session('message'))
                <div class="alert alert-success">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <i class="fa fa-check-circle" aria-hidden="true"></i> {{ session('message') }}
                    @if(session('link'))
                        <a href="{{ session('link') }}" target="_blank">
                            {{ session('filename') }}
                        </a>
                    @endif
                </div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <i class="fa fa-exclamation-triangle" aria-hidden="true"></i> {{ session('error') }}
                </div>
            @endif
            <div class="card tab-content">
                <div class="card-header">
                    <div class="float-left">
                        @include('pages.clients._tab')
                    </div>
                    <div class="text-right card-title">
                        <span>{{ strtoupper($client->name) }}</span>
                    </div>
                </div>
                <!-- CLIENT INFO & CONVERSION TAB -->
                <div class="card-body tab-pane active in" id="profile">
                    <div class="mb-5">
                        <div class="float-right">
                            <a href="{{ route('clients.edit', $client) }}" role="button" class="btn btn-primary btn-sm">
                                <i class="fas fa-edit"></i> Edit</a>
                        </div>
                    </div>

                    @include('pages.clients._form')
                    <div class="row mt-3">
                        <div class="col-sm-2">
                        </div>
                        <div class="col-sm-10">

                            @if($client->template()->exists() && $client->data_source_url)
                                @if($client->template->template_type == 'converter')
                                    <a href="{{ route('clients.fetch_and_save', [$client, 0] ) }}"
                                        role="button" class="btn btn-secondary">
                                        Fetch from Storage
                                    </a>
                                    <a href="{{ route('clients.fetch_and_save', $client ) }}"
                                        role="button" class="btn btn-secondary">
                                        Fetch from URL
                                    </a>
                                @else
                                    <a href="{{ route('clients.fetch_and_save', $client ) }}"
                                        role="button" class="btn btn-secondary">
                                        Scrape Data
                                    </a>
                                @endif
                            @endif

                            <a href="{{ route('clients.convert', $client) }}" role="button"
                                class="btn btn-secondary {{ $client->items->isEmpty() ? 'disabled' : '' }}">
                                Convert to XML
                            </a>

                            @if($client->force_upload_url)
                                <a href="{{ $client->force_upload_url }}" target="_blank" role="button"
                                    class="btn btn-secondary">
                                    Sync XML
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
                 <!-- CLIENT'S UNIQUE CATEGORIES TAB - also use to change/move client's item categories that matched to the admin site  -->
                <div class="card-body tab-pane fade" id="categories">
                    @if(!$categories->isEmpty())
                        <div class="float-right mb-3">
                            <a href="#" role="button" class="btn btn-success btn-sm" id="saveButton"
                                onclick="document.getElementById('itemCategoriesForm').submit();">
                                <i class="fa fa-save"></i> Save
                            </a>

                        <button class="btn btn-danger btn-sm disabled" id="deleteButton" data-toggle="modal" data-target="#deleteItemCategory" title="Delete">
                            <i class="fa fa-window-close"></i> Delete
                        </button>
                    </div>
                    @endif
                    @include('pages.client_item_categories._categories')
                </div>
                <!-- PER ITEM CATEGORY MAPPING TAB - also use to change/move client's item categories that matched to the admin site  -->
                <div class="card-body tab-pane fade" id="items">
                    @if(!$mappedItems->isEmpty())
                    <div class="float-right mb-3">
                        <button class="btn btn-danger btn-sm disabled" id="deleteButton" data-toggle="modal" data-target="#deletePerItemCategory" title="Delete">
                            <i class="fa fa-window-close"></i> Delete
                        </button>
                    </div>
                    @endif
                    @include('pages.client_item_categories._item_category_mapping')
                </div>
                <div class="card-body tab-pane fade" id="maerke">
                    @if(!$brands->isEmpty())
                        <div class="float-right mb-3">
                            <a href="#" role="button" class="btn btn-success btn-sm" id="saveBrandButton"
                               onclick="document.getElementById('itemBrandsForm').submit();">
                                <i class="fa fa-save"></i> Save
                            </a>

                            <button class="btn btn-danger btn-sm disabled" id="deleteBrandButton" data-toggle="modal" data-target="#deleteItemBrand" title="Delete">
                                <i class="fa fa-window-close"></i> Delete
                            </button>
                        </div>
                    @endif
                    @include('pages.client_item_brands._brands')
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('after-scripts')

<script>
    $(document).ready(function () {
        // redirect to correct tab
        var hash = window.location.hash;
        if(hash){
            $('[href="' + hash + '"]').tab('show');
        }
    });
    function toggle_del_btn(checkbox_id, tab_id)
    {
        checkbox_id.on('change', function () {
            if(checkbox_id.filter(':checked').length > 0) {
                $(tab_id + ' #deleteButton').removeClass('disabled');
                $(tab_id + ' #saveButton').addClass('disabled');
                $('select').removeAttr('required')
            } else {
                $(tab_id + ' #deleteButton').addClass('disabled');
                $(tab_id + ' #saveButton').removeClass('disabled');
                $('select').attr('required', true);
            }
        });

        checkbox_id.on('change', function () {
            if(checkbox_id.filter(':checked').length > 0) {
                $(tab_id + ' #deleteBrandButton').removeClass('disabled');
                $(tab_id + ' #saveBrandButton').addClass('disabled');
                $('select').removeAttr('required')
            } else {
                $(tab_id + ' #deleteBrandButton').addClass('disabled');
                $(tab_id + ' #saveBrandButton').removeClass('disabled');
                $('select').attr('required', true);
            }
        });
    }
</script>

@endpush
