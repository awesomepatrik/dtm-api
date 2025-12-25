<form action="{{ route('synonyms.category.save.tachines') }}" method="POST" id="itemCategoriesForm">
    @csrf
    <table class="table table-striped table-hover table-sm" id="tachines-categories-table2" style="width:100%">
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

<div id="addEditCategoryTachines2" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Map Category to Tachines Category (Sub Level 1)</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <!-- Form -->
                <form method='POST' action="">
                    @csrf
                    <input type="hidden" name="inputCategoryLevel" value="1">
                    <div class="form-group">
                        <div class="row">
                            <div class="col-sm-6">
                                <label for="inputCategoryTachines2">Category</label>
                                <input name="inputCategoryTachines" type="text" class="form-control" id="inputCategoryTachines2" value="">
                            </div>
                            <div class="col-sm-6">
                                <label for="inputTachinesCat2">Map to Tachines Category</label>
                                <input type="hidden" name="inputTachinesCategoryId" value=""  id="inputTachinesCategoryId2"/>
                                <input type="text" name="inputOther" id="inputOther2" class="form-control" value=""/>
                                <select name="inputTachinesCat" class="custom-select col" id="inputTachinesCat2">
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
                                <input type="checkbox" name="inputOtherCheck" id="inputOtherCheck2" />
                                <label for="inputOtherCheck2">Other</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group pull-right">
                        <input type='submit' class='btn btn-secondary' value='Save' id='btn_SaveCategoryTachines2' disabled>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@push('after-scripts')
    <script>
        $(document).ready(function(){

            $('#inputOther2').hide();

            $('#inputOtherCheck2').change(function(){
                if($('#inputOther2').val() === '' ||  $('#inputCategoryTachines2').val() === '')
                    $('#btn_SaveCategoryTachines2').prop('disabled', true);
                else
                    $('#btn_SaveCategoryTachines2').prop('disabled', false);

                if($(this).is(':checked')){
                    $('#inputOther2').show();
                    $('#inputTachinesCat2').hide();
                }else{
                    $('#inputOther2').hide();
                    $('#inputTachinesCat2').show();
                }
            });

            $('#inputTachinesCat2').change(function(){

                if($('#inputOtherCheck2').is(':checked')){
                    if($(this).val() === '' ||  $('#inputOther2').val() === '')
                        $('#btn_SaveCategoryTachines2').prop('disabled', true);
                    else
                        $('#btn_SaveCategoryTachines2').prop('disabled', false);
                }else{
                    if($('#inputTachinesCat2').val() === '' ||  $('#inputCategoryTachines2').val() === '')
                        $('#btn_SaveCategoryTachines2').prop('disabled', true);
                    else
                        $('#btn_SaveCategoryTachines2').prop('disabled', false);
                }

            });

            $('#inputCategoryTachines2').keyup(function(){


                if($('#inputOtherCheck2').is(':checked')){
                    if($('#inputOther2').val() === '' ||  $(this).val() === '')
                        $('#btn_SaveCategoryTachines2').prop('disabled', true);
                    else
                        $('#btn_SaveCategoryTachines2').prop('disabled', false);
                }else{
                    if($('#inputTachinesCat2').val() === '' ||  $(this).val() === '')
                        $('#btn_SaveCategoryTachines2').prop('disabled', true);
                    else
                        $('#btn_SaveCategoryTachines2').prop('disabled', false);
                }

            });

            $('#inputOther2').keyup(function(){

                if($('#inputCategoryTachines2').val() === '' ||  $(this).val() === '')
                    $('#btn_SaveCategoryTachines2').prop('disabled', true);
                else
                    $('#btn_SaveCategoryTachines2').prop('disabled', false);

            });

            $('#tachines-categories-table2').on('click', '#btnEditCategoryTachines2', function() {

                $('#btn_SaveCategoryTachines2').prop('disabled', false);
                let row = $(this).closest("tr");
                let kategori_id  = row.data('tachines_category_id');
                let category_id = row.data('category_id');

                $('#inputCategoryTachines2').val(row.find("td:eq(1)").text());
                $('#inputTachinesCat2').val(kategori_id);
                $('#inputTachinesCategoryId2').val(category_id)

                let form_action = '{{ route('synonyms.category.save.tachines') }}';
                $('#addEditCategoryTachines2 form').attr('action', form_action);
            });

            $('#btnAddCategoryTachines2').click(function(){
                $('#btn_SaveCategoryTachines2').prop('disabled', true);
                let form_action = '{{ route('synonyms.category.save.tachines') }}';
                $('#addEditCategoryTachines2 form').attr('action', form_action);

                $('#inputCategoryTachines2').val('');
                $('#inputTachinesCat2').val('');
                $('#inputOther2').val('');
                $('#inputTachinesCategoryId2').val('');
            });
        });

    </script>
@endpush

