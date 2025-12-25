<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Auth::routes();

Route::middleware(['auth'])->group(function () {
    Route::get('/xml', 'XmlController@index')->name('get.xml');
    Route::post('/xml', 'XmlController@getxml')->name('post.xml');
    Route::get('/xml/{id}', 'XmlController@read')->name('read.xml');
    Route::post('/xml/parse/{id}', 'XmlController@parseXml')->name('parse.xml');
    Route::get('/xml/update/{id}', 'XmlController@updateXml')->name('update.xml');
    Route::get('/xml/delete/{id}', 'XmlController@deleteXml')->name('delete.xml');
});

Route::get('/', 'HomeController@index')->name('home');
Route::get('/home', 'HomeController@index')->name('home');
/**
 * --------------------------------------------------------------------------------------------------------------------------------
 * CLIENTS
 * --------------------------------------------------------------------------------------------------------------------------------
 */
Route::group([], function ()
{
    Route::group(['prefix' => 'clients'], function()
    {
        // Clients
        Route::get('/datatables', 'ClientController@getClients')->name('clients.datatables');
        Route::get('{client}/fetch_and_save/{force?}', 'ClientController@fetch_and_save')->name('clients.fetch_and_save');
        Route::get('{client}/convert', 'ClientController@convert')->name('clients.convert');

        // Category Mapping
        Route::post('{client}/items/categories', 'ClientItemCategoryController@map_categories')->name('clients.items.map_categories');
        Route::post('{client}/items/per_item_category_mapping', 'ClientItemCategoryController@item_category_mapping')->name('clients.items.item_category_mapping');
        Route::post('{client}/items/items/per_item_category_mapping/delete', 'ClientItemCategoryController@delete_perItemCategoryMapping')->name('clients.items.item_category_mapping.delete');

        //Brand Mapping
        Route::post('{client}/items/brands', 'ClientItemBrandController@map_brands')->name('clients.items.map_brands');


    });
    Route::resource('clients', 'ClientController');
});
/**
 * --------------------------------------------------------------------------------------------------------------------------------
 * ITEMS
 * --------------------------------------------------------------------------------------------------------------------------------
 */
Route::group([], function ()
{
    Route::group(['prefix' => 'items'], function()
    {
        Route::get('/datatables', 'ItemController@getItems')->name('items.datatables');
    });
    Route::resource('items', 'ItemController');

});
/**
 * --------------------------------------------------------------------------------------------------------------------------------
 * TEMPLATES
 * --------------------------------------------------------------------------------------------------------------------------------
 */
Route::group([], function ()
{
    Route::group(['prefix' => 'templates'], function()
    {
        Route::get('datatables', 'TemplateController@getTemplates')->name('templates.datatables');

        // XML Tags Mapping
        Route::get('xml_tags_mapping/{id}/edit', 'XMLTagMappingController@edit')->name('templates.xml_tags_mapping.edit');
        Route::put('xml_tags_mapping/{id}/update', 'XMLTagMappingController@update')->name('templates.xml_tags_mapping.update');
        Route::get('{template}/xml_tags_mapping/create', 'XMLTagMappingController@create')->name('templates.xml_tags_mapping.create');
        Route::post('{template}/xml_tags_mapping', 'XMLTagMappingController@store')->name('templates.xml_tags_mapping.store');

        // Text Changes
        Route::get('{template}/text_changes/create', 'TextChangeController@create')->name('templates.text_changes.create');
        Route::post('{template}/text_changes', 'TextChangeController@store')->name('templates.text_changes.store');
        Route::get('text_changes/{text}/edit', 'TextChangeController@edit')->name('templates.text_changes.edit');
        Route::post('text_changes/{text}/update', 'TextChangeController@update')->name('templates.text_changes.update');
        Route::post('{template}/text_changes/delete', 'TextChangeController@destroy')->name('templates.text_changes.destroy');
    });
    Route::resource('templates', 'TemplateController');
});

/**
 * --------------------------------------------------------------------------------------------------------------------------------
 * SNONYMS
 * --------------------------------------------------------------------------------------------------------------------------------
 */
Route::group([], function ()
{
    Route::group(['prefix' => 'synonyms'], function()
    {
        Route::get('/kategoridatatables', 'SynonymsController@getKategoriSynonyms')->name('synonyms.kategoridatatables');
        Route::get('/opbyningdatatables', 'SynonymsController@getOpbygningSynonyms')->name('synonyms.opbyningdatatables');
        Route::get('/brandatatables', 'SynonymsController@getBrandSynonyms')->name('synonyms.branddatatables');

        Route::post('savecategory', 'SynonymsController@saveCategory')->name('synonyms.category.save');
        Route::post('savesubcategory', 'SynonymsController@saveSubCategory')->name('synonyms.subcategory.save');
        Route::post('savebrand', 'SynonymsController@saveBrand')->name('synonyms.brand.save');
        Route::post('deletebrand', 'SynonymsController@deleteBrand')->name('synonyms.brand.delete');

        Route::get('/tachinescategories', 'TachinesCategorySynonymsController@getTachinesCategories')->name('synonyms.tachinescategories');
        Route::get('/tachinescategories2', 'TachinesCategorySynonymsController@getTachinesCategories2')->name('synonyms.tachinescategories2');
        Route::get('/tachinescategories3', 'TachinesCategorySynonymsController@getTachinesCategories3')->name('synonyms.tachinescategories3');
        Route::get('/tachinescategories4', 'TachinesCategorySynonymsController@getTachinesCategories4')->name('synonyms.tachinescategories4');
        Route::post('/savecategorytachines', 'TachinesCategorySynonymsController@saveCategory')->name('synonyms.category.save.tachines');


    });
    Route::resource('synonyms', 'SynonymsController');
});

/**
 * --------------------------------------------------------------------------------------------------------------------------------
 * ADMIN VOYAGER
 * --------------------------------------------------------------------------------------------------------------------------------
 */
Route::group(['prefix' => 'admin'], function () {
    Voyager::routes();
});

/**
 * --------------------------------------------------------------------------------------------------------------------------------
 * TESTING
 * --------------------------------------------------------------------------------------------------------------------------------
 */
Route::get('/test', function ()
{

});
