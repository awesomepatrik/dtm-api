<form action="{{ route('synonyms.category.save.tachines') }}" method="POST" id="itemCategoriesForm">
    @csrf
    <table class="table table-striped table-hover table-sm" id="tachines-categories-table3" style="width:100%">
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

<div id="addEditCategoryTachines3" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Map Category to Tachines Category (Sub Level 2)</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <!-- Form -->
                <form method='POST' action="">
                    @csrf
                    <input type="hidden" name="inputCategoryLevel" value="2">
                    <div class="form-group">
                        <div class="row">
                            <div class="col-sm-6">
                                <label for="inputCategoryTachines3">Category</label>
                                <input name="inputCategoryTachines" type="text" class="form-control" id="inputCategoryTachines3" value="">
                            </div>
                            <div class="col-sm-6">
                                <label for="inputTachinesCat3">Map to Tachines Category</label>
                                <input type="hidden" name="inputTachinesCategoryId" value=""  id="inputTachinesCategoryId3"/>
                                <input type="text" name="inputOther" id="inputOther3" class="form-control" value=""/>
                                <select name="inputTachinesCat" class="custom-select col" id="inputTachinesCat3">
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
                                <input type="checkbox" name="inputOtherCheck" id="inputOtherCheck3" />
                                <label for="inputOtherCheck3">Other</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group pull-right">
                        <input type='submit' class='btn btn-secondary' value='Save' id='btn_SaveCategoryTachines3' disabled>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@push('after-scripts')
    <script>
        $(document).ready(function(){

            $('#inputOther3').hide();

            $('#inputOtherCheck3').change(function(){
                if($('#inputOther3').val() === '' ||  $('#inputCategoryTachines3').val() === '')
                    $('#btn_SaveCategoryTachines3').prop('disabled', true);
                else
                    $('#btn_SaveCategoryTachines3').prop('disabled', false);

                if($(this).is(':checked')){
                    $('#inputOther3').show();
                    $('#inputTachinesCat3').hide();
                }else{
                    $('#inputOther3').hide();
                    $('#inputTachinesCat3').show();
                }
            });

            $('#inputTachinesCat3').change(function(){

                if($('#inputOtherCheck3').is(':checked')){
                    if($(this).val() === '' ||  $('#inputOther3').val() === '')
                        $('#btn_SaveCategoryTachines3').prop('disabled', true);
                    else
                        $('#btn_SaveCategoryTachines3').prop('disabled', false);
                }else{
                    if($('#inputTachinesCat3').val() === '' ||  $('#inputCategoryTachines3').val() === '')
                        $('#btn_SaveCategoryTachines3').prop('disabled', true);
                    else
                        $('#btn_SaveCategoryTachines3').prop('disabled', false);
                }

            });

            $('#inputCategoryTachines3').keyup(function(){


                if($('#inputOtherCheck3').is(':checked')){
                    if($('#inputOther3').val() === '' ||  $(this).val() === '')
                        $('#btn_SaveCategoryTachines3').prop('disabled', true);
                    else
                        $('#btn_SaveCategoryTachines3').prop('disabled', false);
                }else{
                    if($('#inputTachinesCat3').val() === '' ||  $(this).val() === '')
                        $('#btn_SaveCategoryTachines3').prop('disabled', true);
                    else
                        $('#btn_SaveCategoryTachines3').prop('disabled', false);
                }

            });

            $('#inputOther3').keyup(function(){

                if($('#inputCategoryTachines3').val() === '' ||  $(this).val() === '')
                    $('#btn_SaveCategoryTachines3').prop('disabled', true);
                else
                    $('#btn_SaveCategoryTachines3').prop('disabled', false);

            });

            $('#tachines-categories-table3').on('click', '#btnEditCategoryTachines3', function() {

                $('#btn_SaveCategoryTachines3').prop('disabled', false);
                let row = $(this).closest("tr");
                let kategori_id  = row.data('tachines_category_id');
                let category_id = row.data('category_id');

                $('#inputCategoryTachines3').val(row.find("td:eq(1)").text());
                $('#inputTachinesCat3').val(kategori_id);
                $('#inputTachinesCategoryId3').val(category_id)

                let form_action = '{{ route('synonyms.category.save.tachines') }}';
                $('#addEditCategoryTachines3 form').attr('action', form_action);
            });

            $('#btnAddCategoryTachines3').click(function(){
                $('#btn_SaveCategoryTachines3').prop('disabled', true);
                let form_action = '{{ route('synonyms.category.save.tachines') }}';
                $('#addEditCategoryTachines3 form').attr('action', form_action);

                $('#inputCategoryTachines3').val('');
                $('#inputTachinesCat3').val('');
                $('#inputOther3').val('');
                $('#inputTachinesCategoryId3').val('');
            });
        });

    </script>
@endpush

