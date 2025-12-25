<form action="{{ route('synonyms.brand.save') }}" method="POST" id="itemBrandsForm">
    @csrf
    <table class="table table-striped table-hover table-sm" id="brands-table" style="width:100%">
        <thead>
        <tr>
            <th>ID</th>
            <th>Brand</th>
            <th>Lastbilbasen Maerke</th>
            <th>Action</th>
        </tr>
        </thead>
    </table>
</form>

<div id="addEditBrand" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">
        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Map Brand to Lasbilbasen maerke</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <!-- Form -->
                <form method='POST' action="">
                    @csrf
                    <div class="form-group">
                        <div class="row">
                            <div class="col-sm-6">
                                <label for="inputBrand">Brand</label>
                                <input name="inputBrand" type="text" class="form-control" id="inputBrand" value="">
                            </div>
                            <div class="col-sm-6">
                                <label for="inputMaerke">Map to Lasbilbasen maerke</label>
                                <select name="inputMaerke" class="custom-select col" id="inputMaerke">
                                    <option value="" selected>Select maerke...</option>
                                    @foreach($brands as $item)
                                        <option value="{{ $item->id }}">{{ $item->maerke }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-group pull-right">
                        <input type='submit' class='btn btn-secondary' value='Save' id='btn_SaveMaerke'>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal HTML -->
<div id="deleteItemBrand" class="modal fade">
    <div class="modal-dialog modal-confirm">
        <div class="modal-content">
            <form method='POST' action="">
                @csrf
                <div class="modal-header">
                    <h4 class="modal-title w-100">Are you sure?</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                </div>

                <div class="modal-body">

                    <input type="hidden" value="" id="inputDelete" name="inputDelete"/>
                    <p>Do you really want to delete these record? This process cannot be undone.</p>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-success" data-dismiss="modal"><i class="fa fa-ban"></i> Cancel
                    </button>
                    <button type="submit" class="btn btn-danger" id='btn_deleteMaerke'>
                        <i class="fa fa-window-close"></i> Delete
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('after-scripts')
    <script>
        $(document).ready(function () {

            $('#brands-table').on('click', '#deleteBrandButton', function () {
                $('#btn_SaveMaerke').prop('disabled', false);
                let row = $(this).closest("tr");
                let maerke_id = row.data('maerke_id');

                $('#inputDelete').val(maerke_id);

                let form_action = '{{ route('synonyms.brand.delete') }}';
                $('#deleteItemBrand form').attr('action', form_action);
            });

            $('#brands-table').on('click', '#btnEditBrand', function () {
                $('#btn_SaveMaerke').prop('disabled', false);
                let row = $(this).closest("tr");
                let opbygning_id = row.data('lastbilbasen_maerke_id');

                $('#inputBrand').val(row.find("td:eq(1)").text());
                $('#inputMaerke').val(opbygning_id);

                let form_action = '{{ route('synonyms.brand.save') }}';
                $('#addEditBrand form').attr('action', form_action);
            });

            $('#btnAddBrand').click(function () {
                $('#btn_SaveMaerke').prop('disabled', true);
                let form_action = '{{ route('synonyms.brand.save') }}';
                $('#addEditBrand form').attr('action', form_action);
                $('#inputBrand').val('');
                $('#inputMaerke').val('');

            });
        });
    </script>
@endpush
