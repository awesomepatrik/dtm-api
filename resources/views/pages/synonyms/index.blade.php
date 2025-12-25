@extends('layouts.app')

@section('title', 'Synonyms')

@section('content')
<div class="container">
    <div class="row justify-content-center mb-5">
        <div class="col-lg-2 col-sm-12 mb-5">
            <h4 class="text-center font-weight-bold">Platforms</h4>
            <div class="list-group">
                <a href="#" class="list-group-item active text-center">
                    <i class="fas fa-truck"></i><br/>Lastbilbasen
                </a>
                <a href="#" class="list-group-item text-center">
                    <i class="fas fa-truck"></i><br/>Tachines
                </a>
            </div>
        </div>

        <div class="col-lg-10 col-sm-12 side-tab-content active">
            <h4 class="text-left font-weight-bold">Lastbilbasen</h4>
            @if (session('message'))
                <div class="alert alert-success">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    {{ session('message') }}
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
                        @include('pages.synonyms.tabs._tab')
                    </div>
                    <div class="text-right card-title">
                        <span>SYNONYMS MAPPING</span>
                    </div>
                </div>

                <div class="card-body tab-pane active in" id="categories">
                    <div class="text-right mb-3">
                        <button type="button" id="btnAddCategory" class="btn btn-primary btn-sm" title="Add New Category Synonym"
                                data-toggle="modal"  data-target="#addEditCategory">
                            <i class="fas fa-user-plus"></i> Add
                        </button>

                    </div>
                    @include('pages.synonyms.tabs.lastbilbasen._categories')
                </div>

                <div class="card-body tab-pane fade" id="subcategories">
                    <div class="text-right mb-3">
                        <button type="button" id="btnAddSubCategory" class="btn btn-primary btn-sm" title="Add New SubCategory Synonym"
                                data-toggle="modal"  data-target="#addEditSubCategory">
                            <i class="fas fa-user-plus"></i> Add
                        </button>
                    </div>
                    @include('pages.synonyms.tabs.lastbilbasen._subcategories')
                </div>

                <div class="card-body tab-pane fade" id="brands">
                    <div class="text-right mb-3">
                        <button type="button" id="btnAddBrand" class="btn btn-primary btn-sm" title="Add New SubCategory Synonym"
                                data-toggle="modal"  data-target="#addEditBrand">
                            <i class="fas fa-user-plus"></i> Add
                        </button>
                    </div>
                    @include('pages.synonyms.tabs.lastbilbasen._brands')
                </div>

            </div>
        </div>


        <div class="col-lg-10 col-sm-12 side-tab-content">
            <h4 class="text-left font-weight-bold">Tachines</h4>
            @if (session('message'))
                <div class="alert alert-success">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    {{ session('message') }}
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
                        @include('pages.synonyms.tabs._tab_tachines')
                    </div>
                    <div class="text-right card-title">
                        <span>SYNONYMS MAPPING</span>
                    </div>
                </div>

                <div class="card-body tab-pane active in" id="tachines_categories">
                    <div class="text-right mb-3">
                        <button type="button" id="btnAddCategoryTachines" class="btn btn-primary btn-sm" title="Add New Category Synonym"
                                data-toggle="modal"  data-target="#addEditCategoryTachines">
                            <i class="fas fa-user-plus"></i> Add
                        </button>

                    </div>
                    @include('pages.synonyms.tabs.tachines._categories')
                </div>

                <div class="card-body tab-pane fade" id="tachines_categories2">
                    <div class="text-right mb-3">
                        <button type="button" id="btnAddCategoryTachines2" class="btn btn-primary btn-sm" title="Add New Category Synonym"
                                data-toggle="modal"  data-target="#addEditCategoryTachines2">
                            <i class="fas fa-user-plus"></i> Add
                        </button>

                    </div>
                    @include('pages.synonyms.tabs.tachines._categories2')
                </div>

                <div class="card-body tab-pane fade" id="tachines_categories3">
                    <div class="text-right mb-3">
                        <button type="button" id="btnAddCategoryTachines3" class="btn btn-primary btn-sm" title="Add New Category Synonym"
                                data-toggle="modal"  data-target="#addEditCategoryTachines3">
                            <i class="fas fa-user-plus"></i> Add
                        </button>

                    </div>
                    @include('pages.synonyms.tabs.tachines._categories3')
                </div>

                <div class="card-body tab-pane fade" id="tachines_categories4">
                    <div class="text-right mb-3">
                        <button type="button" id="btnAddCategoryTachines4" class="btn btn-primary btn-sm" title="Add New Category Synonym"
                                data-toggle="modal"  data-target="#addEditCategoryTachines4">
                            <i class="fas fa-user-plus"></i> Add
                        </button>

                    </div>
                    @include('pages.synonyms.tabs.tachines._categories4')
                </div>
            </div>
        </div>


    </div>
</div>
@endsection

@push('after-scripts')
    <script>


        $(document).ready(function(){


            $(".list-group > a").click(function(e) {

                e.preventDefault();
                $(this).siblings('a.active').removeClass("active");
                $(this).addClass("active");
                var index = $(this).index();
                $(".side-tab-content").removeClass("active");
                $(".side-tab-content").eq(index).addClass("active");
            });

            displayCategoryList();
            displaySubCategoryList();
            displayBrands();

            tachinesCategories();
            tachinesCategories2();
            tachinesCategories3();
            tachinesCategories4();
        });

        function displayCategoryList(){
            $('#categories-table').DataTable({
                processing: true,
                language: {
                    processing: '<i class="text-primary fa fa-spinner fa-spin fa-3x fa-fw"></i><span class="sr-only">Loading..n.</span> '
                },
                serverSide: true,
                order: [],
                ajax: '{!! route('synonyms.kategoridatatables') !!}',
                columns: [
                    { data: 'id', name:'id'},
                    { data: 'category', name: 'category', defaultContent: '' },
                    { data: 'kategori', name: 'kategori', defaultContent: '' },
                    { data: 'action', defaultContent: '' },
                ],
            });
        }

        function displaySubCategoryList(){
            $('#subcategories-table').DataTable({
                processing: true,
                language: {
                    processing: '<i class="text-primary fa fa-spinner fa-spin fa-3x fa-fw"></i><span class="sr-only">Loading..n.</span> '
                },
                serverSide: true,
                order: [],
                ajax: '{!! route('synonyms.opbyningdatatables') !!}',
                columns: [
                    { data: 'id', name:'id'},
                    { data: 'subcategory', name: 'subcategory', defaultContent: ''},
                    { data: 'opbygning', name: 'opbygning', defaultContent: '' },
                    { data: 'action', defaultContent: '' },
                ],
            });
        }

        function displayBrands(){
            $('#brands-table').DataTable({
                processing: true,
                language: {
                    processing: '<i class="text-primary fa fa-spinner fa-spin fa-3x fa-fw"></i><span class="sr-only">Loading..n.</span> '
                },
                serverSide: true,
                order: [],
                ajax: '{!! route('synonyms.branddatatables') !!}',
                columns: [
                    { data: 'id', name:'id'},
                    { data: 'brand', name: 'brand', defaultContent: ''},
                    { data: 'maerke', name: 'maerke', defaultContent: '' },
                    { data: 'action', defaultContent: '' },
                ],
            });
        }

        function tachinesCategories(){

            $('#tachines-categories-table').DataTable({
                processing: true,
                language: {
                    processing: '<i class="text-primary fa fa-spinner fa-spin fa-3x fa-fw"></i><span class="sr-only">Loading..n.</span> '
                },
                serverSide: true,
                order: [],
                ajax: '{!! route('synonyms.tachinescategories')!!}',
                columns: [
                    { data: 'id', name:'id'},
                    { data: 'synonym_category', name: 'synonym_category', defaultContent: ''},
                    { data: 'category', name: 'category', defaultContent: '' },
                    { data: 'action', defaultContent: '' },
                ],
            });
        }

        function tachinesCategories2(){

            $('#tachines-categories-table2').DataTable({
                processing: true,
                language: {
                    processing: '<i class="text-primary fa fa-spinner fa-spin fa-3x fa-fw"></i><span class="sr-only">Loading..n.</span> '
                },
                serverSide: true,
                order: [],
                ajax: '{!! route('synonyms.tachinescategories2')!!}',
                columns: [
                    { data: 'id', name:'id'},
                    { data: 'synonym_category', name: 'synonym_category', defaultContent: ''},
                    { data: 'category', name: 'category', defaultContent: '' },
                    { data: 'action', defaultContent: '' },
                ],
            });
        }

        function tachinesCategories3(){

            $('#tachines-categories-table3').DataTable({
                processing: true,
                language: {
                    processing: '<i class="text-primary fa fa-spinner fa-spin fa-3x fa-fw"></i><span class="sr-only">Loading..n.</span> '
                },
                serverSide: true,
                order: [],
                ajax: '{!! route('synonyms.tachinescategories3')!!}',
                columns: [
                    { data: 'id', name:'id'},
                    { data: 'synonym_category', name: 'synonym_category', defaultContent: ''},
                    { data: 'category', name: 'category', defaultContent: '' },
                    { data: 'action', defaultContent: '' },
                ],
            });
        }

        function tachinesCategories4(){

            $('#tachines-categories-table4').DataTable({
                processing: true,
                language: {
                    processing: '<i class="text-primary fa fa-spinner fa-spin fa-3x fa-fw"></i><span class="sr-only">Loading..n.</span> '
                },
                serverSide: true,
                order: [],
                ajax: '{!! route('synonyms.tachinescategories4')!!}',
                columns: [
                    { data: 'id', name:'id'},
                    { data: 'synonym_category', name: 'synonym_category', defaultContent: ''},
                    { data: 'category', name: 'category', defaultContent: '' },
                    { data: 'action', defaultContent: '' },
                ],
            });
        }
    </script>
@endpush
