<form action="{{ route('clients.items.map_brands', $client) }}" method="POST" id="itemBrandsForm">
    @csrf

    <table class="table table-striped table-hover table-sm" id="item-categories-table">
        <thead>
            <tr>
                <th></th>
                <th>#</th>
                <th>Brand</th>
                <th>Count</th>
                <th>Lastbilbasen Maerke</th>
            </tr>
        </thead>
        <tbody>
            @if (!$brands->isEmpty())
                @foreach($brands as $key => $brand)
                    <tr>
                        <td><input name="id[{{ $brand->id }}]" type="checkbox" id="itemBrandID"></td>
                        <td>{{ ++$key }}</td>
                        <td class="{{ !$brand->brand ? 'text-danger': '' }}">{{ $brand->brand ?? '- Brand not given. Please select from list of Lastbilbasen Maerke. -' }}</td>
                        <td>{{ $brand->count }}</td>
                        <td>
                            <select name="brand[{{ $brand->id }}]" class="custom-select " required>
                                <option value="" selected>{{isset($brand->lastbilbasenmaerkesynonynmsbrand) ? 'Unknown maerke...' : 'Select maerke...'}}</option>
                                @foreach($maerke as $m)
                                    <option value="{{ $m->maerke }}" {{ $brand->lastbilbasen_maerke == $m->maerke ? 'selected' : ''}}>
                                        {{ $m->maerke }}
                                    </option>
                                @endforeach
                            </select>
                        </td>
                    </tr>
                @endforeach
            @else
                <tr><td colspan="6" class="text-danger text-center">- NO RECORDS FOUND! - </td></tr>
            @endif
        </tbody>
    </table>

    <!-- Modal HTML -->
    <div id="deleteItemBrand" class="modal fade">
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
                    <button type="button" class="btn btn-success" data-dismiss="modal"><i class="fa fa-ban"></i> Cancel</button>
                    <button type="submit" class="btn btn-danger" onclick="document.getElementById('itemBrandsForm').submit()">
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
        toggle_del_btn ($('tbody #itemBrandID'), '#maerke' );
    });
</script>
@endpush
