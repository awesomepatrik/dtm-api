<form action="{{ route('synonyms.category.save') }}" method="POST" id="itemCategoriesForm">
    @csrf
    <table class="table table-striped table-hover table-sm" id="categories-table" style="width:100%">
        <thead>
        <tr>
            <th>ID</th>
            <th>Category</th>
            <th>Lastbilbasen Kategori</th>
            <th>Action</th>
        </tr>
        </thead>
    </table>
</form>

<div id="addEditCategory" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Map Category to Lasbilbasen Kategori</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <!-- Form -->
                <form method='POST' action="">
                    @csrf
                    <div class="form-group">
                        <div class="row">
                            <div class="col-sm-6">
                                <label for="inputCategory">Category</label>
                                <input name="inputCategory" type="text" class="form-control" id="inputCategory" value="">
                            </div>
                            <div class="col-sm-6">
                                <label for="inputKategori">Map to Lasbilbasen kategori</label>
                                <input type="hidden" name="inputCategoryId" value=""  id="inputCategoryId"/>
                                <select name="inputKategori" class="custom-select col" id="inputKategori">
                                    <option value="" selected>Select kategori...</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->kategori }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group pull-right">
                        <input type='submit' class='btn btn-secondary' value='Save' id='btn_SaveCategory'>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@push('after-scripts')
    <script>
        $(document).ready(function(){
            $('#inputKategori').change(function(){

                if($('#inputKategori').val() === '' ||  $('#inputCategory').val() === '')
                    $('#btn_SaveCategory').prop('disabled', true);
                else
                    $('#btn_SaveCategory').prop('disabled', false);
            });

            $('#inputCategory').keyup(function(){

                if($('#inputKategori').val() === '' ||  $('#inputCategory').val() === '')
                    $('#btn_SaveCategory').prop('disabled', true);
                else
                    $('#btn_SaveCategory').prop('disabled', false);
            });

            $('#categories-table').on('click', '#btnEditCategory', function() {
                $('#btn_SaveCategory').prop('disabled', false);
                let row = $(this).closest("tr");
                let category_id = row.data('category_id');
                let kategori_id  = row.data('lastbilbasen_kategorier_id');

                $('#inputCategory').val(row.find("td:eq(1)").text());
                $('#inputKategori').val(kategori_id);
                $('#inputCategoryId').val(category_id);

                let form_action = '{{ route('synonyms.category.save') }}';
                $('#addEditCategory form').attr('action', form_action);
            });

            $('#btnAddCategory').click(function(){
                $('#btn_SaveCategory').prop('disabled', true);
                let form_action = '{{ route('synonyms.category.save') }}';
                $('#addEditCategory form').attr('action', form_action);

                $('#inputCategory').val('');
                $('#inputKategori').val('');
                $('#inputCategoryId').val('');
            });
        });

    </script>
@endpush

