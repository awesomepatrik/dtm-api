<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Template;
use DataTables;

class TemplateController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * ajax response to get all templates for datatables.
     */
    public function getTemplates()
    {
        $templates = Template::query();

        return DataTables::of($templates)
                        ->addColumn('action', function ($template) {
                            return '<a class="btn btn-success btn-sm" href="'.route('templates.show', $template).'"><i class="fa fa-eye"></i> View</a>';
                        })
                        ->make(true);
    }

    /**
     * Display list all templates.
     */
    public function index()
    {
        return view('pages.templates.index');
    }

    /**
     * show template for edit.
     */
    public function show(Template $template)
    {

        $disabled = true;
        $itemModels = $this->getItemModels();
        $processors = $this->getDataSourceProcessors();
        $mapped_tags = $template->mapped_tags;
        $text_changes = $template->text_changes;

        return view('pages.templates.show', compact('disabled', 'template', 'itemModels', 'processors', 'mapped_tags', 'text_changes'));
    }

    /**
     * Create new template.
     */
    public function create()
    {
        $itemModels = $this->getItemModels();
        $processors = $this->getDataSourceProcessors();

        return view('pages.templates.create', compact('itemModels', 'processors'));
    }

    /**
     * Store newly created template.
     */
    public function store()
    {
        Template::create($this->validateTemplate());

        return redirect()->route('templates.index')->with('message', 'A new templates has been successfully added!');
    }

    /**
     * Edit selected template.
     */
    public function edit(Template $template)
    {
        $disabled = false;
        $itemModels = $this->getItemModels();
        $processors = $this->getDataSourceProcessors();

        return view('pages.templates.edit', compact('disabled', 'template', 'itemModels', 'processors'));
    }

    /**
     * Update template.
     */
    public function update(Template $template)
    {
        $template->update($this->validateTemplate());

        return redirect()->route('templates.show', $template)->with('message', 'This template has been updated!');
    }

    /**
     * Validate template for Store/Update.
     */
    public function validateTemplate()
    {
        request()->validate([
            'name'          => 'required',
            'data_source_converter' => 'required',
            'itemtype'      => 'required',
            'template_type' => 'required',
        ]);

        $template = [
            'name'                  => request('name'),
            'data_source_converter' => request('data_source_converter'),
            'itemtype'              => request('itemtype'),
            'allow_xml_tag_mapping' => (null != request('allow_xml_tag_mapping') && 'on' == request('allow_xml_tag_mapping')) ? 1 : 0,
            'delete_replaced_tags'  => (null != request('delete_replaced_tags') && 'on' == request('delete_replaced_tags')) ? 1 : 0,
            'save_images'           => (null != request('save_images') && 'on' == request('save_images')) ? 1 : 0,
            'sanitize'              => (null != request('sanitize') && 'on' == request('sanitize')) ? 1 : 0,
            'template_type'         => request('template_type'),
        ];

        return $template;
    }

    /**
     * Get the list of ItemModels.
     */
    public function getItemModels()
    {
        $itemModels = array_slice(scandir(app_path().'/ItemModels'), 2);
        foreach ($itemModels as &$item) {
            if (!is_dir($item)) {
                $item = "App\ItemModels\\".str_replace('.php', '', $item);
            }
            else {
                unset($item);
            }
        }

        return $itemModels;
    }

    /**
     * Get the list of data source processors --> converters/scrapers
     */
    public function getDataSourceProcessors()
    {
        $processors = [];
        // proecss$processors
        foreach (array_slice(scandir(app_path().'/DataSource/Converters'), 2) as $processor) {
            if (!is_dir($processor) && $processor !== 'BaseConverter.php') {
                $processors[] = [
                        'class' => "App\DataSource\Converters\\".str_replace('.php', '', $processor),
                        'type'  => "converter"
                ];
            }
        }
        // scrapers
        foreach (array_slice(scandir(app_path().'/DataSource/Scrapers'), 2) as $processor) {
            if (!is_dir($processor) && $processor !== 'BaseScraper.php') {
                $processors[] = [
                        'class' => "App\DataSource\Scrapers\\".str_replace('.php', '', $processor),
                        'type'  => "scraper"
                ];
            }
        }
        // dd($processors[0]['class']);
        return $processors;
    }
}
