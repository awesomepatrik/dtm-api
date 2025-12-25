<form action="{{ route('synonyms.category.save.tachines') }}" method="POST" id="itemCategoriesForm">
    @csrf
    <table class="table table-striped table-hover table-sm" id="tachines-categories-table4" style="width:100%">
        <thead>
        <tr>
            <th>ID</th>
            <th>Category</th>
            <th>Tachines Category</th>
            <th>Action</th>
        </tr>
        </thead>
    </table>
</form>

<div id="addEditCategoryTachines4" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Map Category to Tachines Category (Sub Level 3)</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <!-- Form -->
                <form method='POST' action="">
                    @csrf
                    <input type="hidden" name="inputCategoryLevel" value="3">
                    <div class="form-group">
                        <div class="row">
                            <div class="col-sm-6">
                                <label for="inputCategoryTachines4">Category</label>
                                <input name="inputCategoryTachines" type="text" class="form-control" id="inputCategoryTachines4" value="">
                            </div>
                            <div class="col-sm-6">
                                <label for="inputTachinesCat4">Map to Tachines Category</label>
                                <input type="hidden" name="inputTachinesCategoryId" value=""  id="inputTachinesCategoryId4"/>
                                <input type="text" name="inputOther" id="inputOther4" class="form-control" value=""/>
                                <select name="inputTachinesCat" class="custom-select col" id="inputTachinesCat4">
                                    <option value="" selected>Select category...</option>
                                    @foreach($tachines_categories as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->category }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-6"></div>
                            <div class="col-sm-6">
                                <input type="checkbox" name="inputOtherCheck" id="inputOtherCheck4" />
                                <label for="inputOtherCheck4">Other</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group pull-right">
                        <input type='submit' class='btn btn-secondary' value='Save' id='btn_SaveCategoryTachines4' disabled>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@push('after-scripts')
    <script>
        $(document).ready(function(){

            $('#inputOther4').hide();

            $('#inputOtherCheck4').change(function(){
                if($('#inputOther4').val() === '' ||  $('#inputCategoryTachines4').val() === '')
                    $('#btn_SaveCategoryTachines4').prop('disabled', true);
                else
                    $('#btn_SaveCategoryTachines4').prop('disabled', false);

                if($(this).is(':checked')){
                    $('#inputOther4').show();
                    $('#inputTachinesCat4').hide();
                }else{
                    $('#inputOther4').hide();
                    $('#inputTachinesCat4').show();
                }
            });

            $('#inputTachinesCat4').change(function(){

                if($('#inputOtherCheck4').is(':checked')){
                    if($(this).val() === '' ||  $('#inputOther4').val() === '')
                        $('#btn_SaveCategoryTachines4').prop('disabled', true);
                    else
                        $('#btn_SaveCategoryTachines4').prop('disabled', false);
                }else{
                    if($('#inputTachinesCat4').val() === '' ||  $('#inputCategoryTachines4').val() === '')
                        $('#btn_SaveCategoryTachines4').prop('disabled', true);
                    else
                        $('#btn_SaveCategoryTachines4').prop('disabled', false);
                }

            });

            $('#inputCategoryTachines4').keyup(function(){


                if($('#inputOtherCheck4').is(':checked')){
                    if($('#inputOther4').val() === '' ||  $(this).val() === '')
                        $('#btn_SaveCategoryTachines4').prop('disabled', true);
                    else
                        $('#btn_SaveCategoryTachines4').prop('disabled', false);
                }else{
                    if($('#inputTachinesCat4').val() === '' ||  $(this).val() === '')
                        $('#btn_SaveCategoryTachines4').prop('disabled', true);
                    else
                        $('#btn_SaveCategoryTachines4').prop('disabled', false);
                }

            });

            $('#inputOther4').keyup(function(){

                if($('#inputCategoryTachines4').val() === '' ||  $(this).val() === '')
                    $('#btn_SaveCategoryTachines4').prop('disabled', true);
                else
                    $('#btn_SaveCategoryTachines4').prop('disabled', false);

            });

            $('#tachines-categories-table4').on('click', '#btnEditCategoryTachines4', function() {

                $('#btn_SaveCategoryTachines4').prop('disabled', false);
                let row = $(this).closest("tr");
                let kategori_id  = row.data('tachines_category_id');
                let category_id = row.data('category_id');

                $('#inputCategoryTachines4').val(row.find("td:eq(1)").text());
                $('#inputTachinesCat4').val(kategori_id);
                $('#inputTachinesCategoryId4').val(category_id)

                let form_action = '{{ route('synonyms.category.save.tachines') }}';
                $('#addEditCategoryTachines4 form').attr('action', form_action);
            });

            $('#btnAddCategoryTachines4').click(function(){
                $('#btn_SaveCategoryTachines4').prop('disabled', true);
                let form_action = '{{ route('synonyms.category.save.tachines') }}';
                $('#addEditCategoryTachines4 form').attr('action', form_action);

                $('#inputCategoryTachines4').val('');
                $('#inputTachinesCat4').val('');
                $('#inputOther4').val('');
                $('#inputTachinesCategoryId4').val('');
            });
        });

    </script>
@endpush

