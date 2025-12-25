<form action="{{ route('synonyms.subcategory.save') }}" method="POST" id="itemSubCategoriesForm">
    @csrf
    <table class="table table-striped table-hover table-sm" id="subcategories-table" style="width:100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Sub-Category</th>
                <th>Lastbilbasen Opbygning</th>
                <th>Action</th>
            </tr>
        </thead>
    </table>
</form>

<div id="addEditSubCategory" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Map Sub-Category to Lasbilbasen opbygning</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <!-- Form -->
                <form method='POST' action="">
                    @csrf
                    <div class="form-group">
                        <div class="row">
                            <div class="col-sm-6">
                                <label for="inputSubCategory">Sub-Category</label>
                                <input name="inputSubCategory" type="text" class="form-control" id="inputSubCategory" value="" >
                            </div>
                            <div class="col-sm-6">
                                <label for="inputOpbygning">Map to Lasbilbasen opbygning</label>
                                <select name="inputOpbygning" class="custom-select col" id="inputOpbygning">
                                    <option value="" selected>Select opbygning...</option>
                                    @foreach($sub_cat as $item)
                                        <option value="{{ $item->id }}">{{ $item->opbygning }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group pull-right">
                        <input type='submit' class='btn btn-secondary' value='Save' id='btn_SaveSubCategory'>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@push('after-scripts')
    <script>
        $(document).ready(function() {
            $('#inputOpbygning').change(function () {
                if($('#inputOpbygning').val() === '' ||  $('#inputSubCategory').val() === '')
                    $('#btn_SaveSubCategory').prop('disabled', true);
                else
                    $('#btn_SaveSubCategory').prop('disabled', false);
            });

            $('#inputSubCategory').keyup(function () {
                if($('#inputOpbygning').val() === '' ||  $('#inputSubCategory').val() === '')
                    $('#btn_SaveSubCategory').prop('disabled', true);
                else
                    $('#btn_SaveSubCategory').prop('disabled', false);
            });

            $('#subcategories-table').on('click', '#btnEditSubCategory', function() {
                $('#btn_SaveSubCategory').prop('disabled', false);
                let row = $(this).closest("tr");
                let opbygning_id = row.data('lastbilbasen_opbygning_id');

                $('#inputSubCategory').val(row.find("td:eq(1)").text());
                $('#inputOpbygning').val(opbygning_id);

                let form_action = '{{ route('synonyms.subcategory.save') }}';
                $('#addEditSubCategory form').attr('action', form_action);
            });

            $('#btnAddSubCategory').click(function(){
                $('#btn_SaveSubCategory').prop('disabled', true);
                let form_action = '{{ route('synonyms.subcategory.save') }}';
                $('#addEditSubCategory form').attr('action', form_action);
                $('#inputSubCategory').val('');
                $('#inputOpbygning').val('');
            });
        });
    </script>
@endpush