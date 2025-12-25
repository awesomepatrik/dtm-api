<form action="{{ route('clients.items.map_categories', $client) }}" method="POST" id="itemCategoriesForm">
    @csrf

    <table class="table table-striped table-hover table-sm" id="item-categories-table">
        <thead>
            <tr>
                <th></th>
                <th>#</th>
                <th>Category</th>
                <th>Count</th>
                <th>Lastbilbasen Kategori</th>
                <th>Lastbilbasen Opbygning</th>
                <th>Tachines Category</th>
            </tr>
        </thead>
        <tbody>
            @if (!$categories->isEmpty())
                @foreach($categories as $key => $cat)
                    <tr>
                        <td><input name="id[{{ $cat->id }}]" type="checkbox" id="itemCategoryID"></td>
                        <td>{{ ++$key }}</td>
                        <td class="{{ !$cat->category ? 'text-danger': '' }}">{{ $cat->category ?? '- Category not given. Please select from list of Lastbilbasen Kategori. -' }}</td>
                        <td>{{ $cat->count }}</td>
                        <td>
                            <select name="kategori[{{ $cat->id }}]" class="custom-select " required>
                                <option value="" selected>{{isset($cat->lastbilbasenkategorysynonynmscategory) ? 'Unknown kategori...' : 'Select kategori...'}}</option>
                                @foreach($kategori as $k)
                                    <option value="{{ $k->kategori }}" {{ $cat->lastbilbasen_kategorier == $k->kategori ? 'selected' : ''}}>
                                        {{ $k->kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <select name="opbygning[{{ $cat->id }}]" class="custom-select " required>
                                <option value="" selected>{{isset($cat->lastbilbasenopbygningnonynmssubcategory) ? 'Unknown opbygning...' : 'Select opbygning...'}}</option>
                                @foreach ($opbygning as $op)
                                <option value="{{ $op->opbygning }}" {{ $cat->lastbilbasen_opbygning == $op->opbygning ? 'selected' : ''}}>
                                    {{ $op->opbygning }}
                                </option>
                            @endforeach
                            </select>
                        </td>
                        <td>
                            <select name="tachinescategory[{{ $cat->id }}]" class="custom-select " required>
                                <option value="" selected>Select category...</option>
                                @foreach ($tachinescategory as $tachinecat)
                                    <option value="{{ $tachinecat->category }}" {{ $cat->tachines_category == $tachinecat->category ? 'selected' : ''}}>
                                        {{ $tachinecat->category }}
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
    <div id="deleteItemCategory" class="modal fade">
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
                    <button type="submit" class="btn btn-danger" onclick="document.getElementById('itemCategoriesForm').submit()">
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
        toggle_del_btn ($('tbody #itemCategoryID'), '#categories' );
    });
</script>
@endpush
