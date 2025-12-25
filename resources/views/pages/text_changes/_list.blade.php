<table class="table table-striped table-bordered table-hover table-sm" id="templates-table">
    <thead>
        <tr>
            <th></th>
            <th>#</th>
            <th width="50%">Text</th>
            <th>Replace With</th>
            <th>Scope</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @if(!$text_changes->isEmpty())
            <form action="{{ route('templates.text_changes.destroy', $template) }}" method="POST" id="textChangesForm">
                @csrf

                @foreach ($text_changes as $key => $text)
                    <tr>
                        <td><input name="id[{{ $text->id }}]" type="checkbox" id="textChangesID"></td>
                        <td>{{ ++$key }}</td>
                        <td>{{ $text->text }}</td>
                        <td>{{ $text->replace }}</td>
                        <td>{{ $text->scope }}</td>
                        <td class="text-center">
                            <a href="{{ route('templates.text_changes.edit', $text) }}" class="btn btn-primary btn-sm" title="Edit"><i class="fas fa-edit"></i> Edit</a>
                        </td>
                    </tr>
                @endforeach
            </form>
        @else
            <tr><td colspan="6" class="text-danger text-center">- NO RECORD FOUND! -</td></tr>
        @endif
    </tbody>
</table>

<!-- Modal HTML -->
<div id="deleteTextChanges" class="modal fade">
	<div class="modal-dialog modal-confirm">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title w-100">Are you sure?</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
			</div>
			<div class="modal-body">
				<p>Do you really want to delete this record? This process cannot be undone.</p>
			</div>
			<div class="modal-footer">
                <button type="button" class="btn btn-success" data-dismiss="modal"><i class="fa fa-ban"></i> Cancel</button>
                    <button type="submit" class="btn btn-danger" onclick="document.getElementById('textChangesForm').submit()">
                    <i class="fa fa-window-close"></i> Delete
                </button>
			</div>
		</div>
	</div>
</div>
