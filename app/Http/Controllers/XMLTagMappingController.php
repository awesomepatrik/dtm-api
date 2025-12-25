<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\XMLTagMapping;
use App\Template;

class XMLTagMappingController extends Controller
{
    public function __construct ()
    {
        $this->middleware('auth');
    }

    public function create (Template $template)
    {
        return view('pages.xml_tags_mapping.create', compact('template'));
    }

    public function store(Template $template)
    {
        $template->mapped_tags()->create($this->validateXMLTags());

        return redirect()->route('templates.show', $template)
                        ->with('message', 'A new XML tag mapping has been added to this template!');
    }

    public function edit($id)
    {
        $disabled = false;
        $mapped_tags = XMLTagMapping::find($id);

        return view('pages.xml_tags_mapping.edit', compact('disabled', 'mapped_tags'));
    }

    public function update($id)
    {
        $mapped_tags = XMLTagMapping::find($id);
        $mapped_tags->update($this->validateXMLTags());

        return redirect()->route('templates.show', $mapped_tags->template)
                        ->with('message', 'This template\'s XML tags mapping has been updated!');
    }

    public function validateXMLTags()
    {
        $mapped = [
            'emne'      => request('emne'),
            'emneid'    => request('emneid'),
            'maerke'    => request('maerke'),
            'model'     => request('model'),
            'emnetype'  => request('emnetype'),
            'opbygning' => request('opbygning'),
            'aksel'     => request('aksel'),
            'stand'     => request('stand'),
            'aargang'   => request('aargang'),
            'refnr'     => request('refnr'),
            'pris'      => request('pris'),
            'saelger'   => request('saelger'),
            'regdato'   => request('regdato'),
            'regnr'     => request('regnr'),
            'synet'     => request('synet'),
            'stelnr'    => request('stelnr'),
            'billeder'  => request('billeder'),
            'detaljer'  => request('detaljer'),
            'metadata'  => request('metadata'),
            'datoCreate'    => request('datoCreate'),
            'datoLastEdit'  => request('datoLastEdit'),
            'beskrivelse'   => request('beskrivelse'),
            'categories'   => request('categories'),
            'weight'   => request('weight'),
            'km'   => request('km'),
            'note'   => request('note'),
            'hours'   => request('hours')
        ];
        return $mapped;
    }
}
