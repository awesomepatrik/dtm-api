<form action="{{ route('synonyms.category.save.tachines') }}" method="POST" id="itemCategoriesForm">
    @csrf
    <table class="table table-striped table-hover table-sm" id="tachines-categories-table" style="width:100%">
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

<div id="addEditCategoryTachines" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Map Category to Tachines Category (Main)</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <!-- Form -->
                <form method='POST' action="">
                    @csrf
                    <input type="hidden" name="inputCategoryLevel" value="">
                    <div class="form-group">
                        <div class="row">
                            <div class="col-sm-6">
                                <label for="inputCategoryTachines">Category</label>
                                <input name="inputCategoryTachines" type="text" class="form-control" id="inputCategoryTachines" value="">
                            </div>
                            <div class="col-sm-6">
                                <label for="inputTachinesCat">Map to Tachines Category</label>
                                <input type="hidden" name="inputTachinesCategoryId" value=""  id="inputTachinesCategoryId"/>
                                <input type="text" name="inputOther" id="inputOther" class="form-control" value=""/>
                                <select name="inputTachinesCat" class="custom-select col" id="inputTachinesCat">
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
                                <input type="checkbox" name="inputOtherCheck" id="inputOtherCheck" />
                                <label for="inputOtherCheck">Other</label>
                            </div>
                        </div>
                    </div>

                    <div class="form-group pull-right">
                        <input type='submit' class='btn btn-secondary' value='Save' id='btn_SaveCategoryTachines' disabled>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@push('after-scripts')
    <script>
        $(document).ready(function(){

            $('#inputOther').hide();

            $('#inputOtherCheck').change(function(){
                if($('#inputOther').val() === '' ||  $('#inputCategoryTachines').val() === '')
                    $('#btn_SaveCategoryTachines').prop('disabled', true);
                else
                    $('#btn_SaveCategoryTachines').prop('disabled', false);

                if($(this).is(':checked')){
                    $('#inputOther').show();
                    $('#inputTachinesCat').hide();
                }else{
                    $('#inputOther').hide();
                    $('#inputTachinesCat').show();
                }
            });

            $('#inputTachinesCat').change(function(){

                if($('#inputOtherCheck').is(':checked')){
                    if($(this).val() === '' ||  $('#inputOther').val() === '')
                        $('#btn_SaveCategoryTachines').prop('disabled', true);
                    else
                        $('#btn_SaveCategoryTachines').prop('disabled', false);
                }else{
                    if($('#inputTachinesCat').val() === '' ||  $('#inputCategoryTachines').val() === '')
                        $('#btn_SaveCategoryTachines').prop('disabled', true);
                    else
                        $('#btn_SaveCategoryTachines').prop('disabled', false);
                }

            });

            $('#inputCategoryTachines').keyup(function(){


                if($('#inputOtherCheck').is(':checked')){
                    if($('#inputOther').val() === '' ||  $(this).val() === '')
                        $('#btn_SaveCategoryTachines').prop('disabled', true);
                    else
                        $('#btn_SaveCategoryTachines').prop('disabled', false);
                }else{
                    if($('#inputTachinesCat').val() === '' ||  $(this).val() === '')
                        $('#btn_SaveCategoryTachines').prop('disabled', true);
                    else
                        $('#btn_SaveCategoryTachines').prop('disabled', false);
                }

            });

            $('#inputOther').keyup(function(){

                if($('#inputCategoryTachines').val() === '' ||  $(this).val() === '')
                    $('#btn_SaveCategoryTachines').prop('disabled', true);
                else
                    $('#btn_SaveCategoryTachines').prop('disabled', false);

            });

            $('#tachines-categories-table').on('click', '#btnEditCategoryTachines', function() {

                $('#btn_SaveCategoryTachines').prop('disabled', false);
                let row = $(this).closest("tr");
                let kategori_id  = row.data('tachines_category_id');
                let category_id = row.data('category_id');

                $('#inputCategoryTachines').val(row.find("td:eq(1)").text());
                $('#inputTachinesCat').val(kategori_id);
                $('#inputTachinesCategoryId').val(category_id)

                let form_action = '{{ route('synonyms.category.save.tachines') }}';
                $('#addEditCategoryTachines form').attr('action', form_action);
            });

            $('#btnAddCategoryTachines').click(function(){
                $('#btn_SaveCategoryTachines').prop('disabled', true);
                let form_action = '{{ route('synonyms.category.save.tachines') }}';
                $('#addEditCategoryTachines form').attr('action', form_action);

                $('#inputCategoryTachines').val('');
                $('#inputTachinesCat').val('');
                $('#inputOther').val('');
                $('#inputTachinesCategoryId').val('');
            });
        });

    </script>
@endpush

