<form action="{{ route('clients.items.item_category_mapping.delete', $client) }}" method="POST" id="perItemCategoryMappingForm">
    @csrf

    <table class="table table-striped table-hover table-sm" id="items-table">
        <thead>
            <tr>
                <th></th>
                <th>#</th>
                <th class="text-left">Emne ID</th>
                <th class="text-left">Name</th>
                <th class="text-left">Original Category</th>
                <th class="text-left">Mapped Category</th>
                <th class="text-left">Original Opbygning</th>
                <th class="text-left">Mapped Opbygning</th>
            </tr>
        </thead>
        <tbody>
            @if(!$mappedItems->isEmpty())
                @foreach($mappedItems as $key => $item)
                    @php
                        $body = json_decode($item->body, true);
                    @endphp
                    <tr>
                        <td><input name="id[{{ $item->id }}]" type="checkbox" id="perItemCategoryID"></td>
                        <td>{{ ++$key }}</td>
                        <td>{{ $item->item_id }}</td>
                        <td>{{ !empty($body['maerke']) ? $body['maerke'] : '' }}</td>
                        <td>{{ !empty($body['emnetype']) ? $body['emnetype'] : '' }}</td>
                        <td>{{ $item->lastbilbasen_kategorier ?? ''}}</td>
                        <td>{{ !empty($body['opbygning']) ? $body['opbygning'] : '' }}</td>
                        <td>{{ $item->lastbilbasen_opbygning ?? '' }}</td>
                    </tr>
                @endforeach
            @else
                <tr><td colspan="8" class="text-danger text-center">- NO RECORDS FOUND! - </td></tr>
            @endif
        </tbody>
    </table>
    <!-- Modal HTML -->
    <div id="deletePerItemCategory" class="modal fade">
        <div class="modal-dialog modal-confirm">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title w-100">Are you sure?</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                </div>
                <div class="modal-body">
                    <p>Do you really want to delete these record(s)? This process cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-info" data-dismiss="modal"><i class="fa fa-ban"></i> Cancel</button>
                    <button type="submit" class="btn btn-danger" onclick="document.getElementById('perItemCategoryMappingForm').submit()">
                        <i class="fa fa-window-close"></i> Delete
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>
@push('after-scripts')
<script>
    $(document).ready(function(){
        toggle_del_btn($( 'tbody #perItemCategoryID'), '#items' );
    });
</script>
@endpush
