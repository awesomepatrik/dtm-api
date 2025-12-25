<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Template;
use App\TextChange;

class TextChangeController extends Controller
{
    /**
     * display form
     */
    public function create(Template $template)
    {
        $fields = DB::getSchemaBuilder()->getColumnListing('xml_tags_mapping');
        $exclude = ['created_at', 'id', 'updated_at', 'template_id'];
        $fields = array_diff($fields, $exclude);
        return view('pages.text_changes._create', compact('template', 'fields'));
    }
    /**
     * Save new record
     */
    public function store(Template $template)
    {
        $template->text_changes()->create($this->validateTextChanges());
        return redirect()->to(route('templates.show', $template).'#text_changes')
                        ->with('message', 'A record on Text Changes for this template has been added!');
    }
    /**
     * display selected record to edit
     */
    public function edit (TextChange $text)
    {
        $fields = DB::getSchemaBuilder()->getColumnListing('xml_tags_mapping');
        $exclude = ['created_at', 'id', 'updated_at', 'template_id'];
        $fields = array_diff($fields, $exclude);
        return view('pages.text_changes.edit', compact('text', 'fields'));
    }
    /**
     * Update selected record
     */
    public function update(TextChange $text)
    {
        $text->update($this->validateTextChanges());
        return redirect()->to(route('templates.show', $text->template).'#text_changes')
                        ->with('message', 'A record on Text Changes for this template has been updated!');
    }
    /**
     * validate entries for add & edit
     */
    public function validateTextChanges()
    {
        $changes = request()->validate([
            'text'      => 'required',
            'replace'   => 'required',
            'scope'     => 'required',
        ]);
        return $changes;
    }

    /**
     * delete selected records
     */
    public function destroy (Template $template)
    {
        $ids = array_keys(request('id'));
        foreach($ids as $id) {
            TextChange::find($id)->delete();
        }
        return redirect()->to(route('templates.show', $template).'#text_changes')
                        ->with('message', 'Some text changes record(s) for this template has been deleted!');
    }
}
