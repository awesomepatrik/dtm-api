<?php

namespace App\DataSource\Converters;

use SimpleXMLElement;
use App\CategoryDetails;
use App\ItemModels\Item;
use Illuminate\Support\Facades\Storage;

class Xml extends BaseConverter
{
    public function process(?string $path = null)
    {
        $client = $this->client;
        parent::process();

        $file = $client->slug;
        if (Storage::disk('raw_data')->exists($file)) {
            $template = $client->template;
            $xml_tags = $template->mapped_tags->toArray();

            $file = Storage::disk('raw_data')->path($file);

            $file = fopen($file, 'r');
            $current = '';
            while (!feof($file)) {
                $line = fgets($file);

                /* one line parser */
                if (preg_match_all("/(<{$template->mapped_tags->emne}\b[^>]*>(.*?)<\/{$template->mapped_tags->emne}>)/i", $line, $matches, PREG_SET_ORDER)) {

                    foreach ($matches as $match) {
                        $line = str_replace($match[0], '', $line);
                        $this->processItem($match[0], $template, $xml_tags);
                    }
                }

                if (preg_match("/(.*)(<\/{$template->mapped_tags->emne}>)(.*)/i", $line, $matches)) {
                    $item = $current.$matches[1].$matches[2];
                    $current = $matches[3];
                    $this->processItem($item, $template, $xml_tags);
                } elseif (preg_match("/(.*)(<{$template->mapped_tags->emne}\b[^>]*>)(.*)/i", $line, $matches)) {
                    $current = $matches[2].$matches[3];
                } else {
                    $current .= $line;
                }
            }

            $this->send_messages();
            fclose($file);
        }
    }

    private function processItem($item, $template, $xml_tags)
    {
        // remove ampersand, etc.
        if ($template->sanitize) {
            $item = replace_ampersand($item);
        }

        // perform other string replacements
        if ($template->text_changes()->exists()) {
            $to_change = $template->text_changes()->of('all')->get();
            $item = replace_text_to_change($item, $to_change);
        }
        // must be UTF-8 encoding
        $item = mb_convert_encoding($item, 'UTF-8');

        $skip_billeder = false;
        $node = new SimpleXMLElement($item);
        // check if datasource images needs to be saved to the server
        if ($template->save_images) {
            // get the image path from xml_tags_mapping table
            // get the node's emneid as part of image filename
            $skip_billeder = true;
            $node = $this->save_images_to_storage($node, $xml_tags['billeder'], $node->{ $template->mapped_tags->emneid });
        }

        // xml tag mapping
        if ($template->allow_xml_tag_mapping) {
            $this->map_tags($xml_tags, $node, $template->delete_replaced_tags, $skip_billeder);
        } else {
            $node->addChild('emneid', $node->{ $template->mapped_tags->emneid });
        }

        // save to database
        $this->save_items($node);
    }

    /**
     * map xml tags from data so.
     */
    private function map_tags($tags, &$node, $delete_tags, $skip_billeder)
    {
        if ($skip_billeder) {
            unset($tags['billeder']);
        }
        foreach ($tags as $key => $tag) {
            if ($tag) {
                $field = $node->xpath($tag);
                $this->addChild_array($key, $field, $node);
            }
        }
        // unset replaced tags
        if ($delete_tags) {
            $this->remove_tags($tags, $node);
        }
    }

    private function addChild_array($key, $field, &$node)
    {
        foreach ($field as $k => $value) {
            if (is_array($value)) {
                $subnode = $node->addChild($key);
                $this->addChild_array($k, $value, $subnode);
            } else {
                $node->addChild($key, htmlspecialchars($value));
            }
        }
    }

    /**
     * Removed replaced tags.
     */
    private function remove_tags($tags, SimpleXMLElement $node)
    {
        foreach ($tags as $tag) {
            $old = preg_split('/[\/|[]/', $tag);
            unset($node->{$old[0]});
        }
    }

    /**
     * Save items to database
     * save categories if metadata exists.
     */
    private function save_items($node)
    {
        $client = $this->client;
        $item = new $client->template->itemtype ?? new Item();

        if (!empty($node->emneid)) {

            $id = preg_replace('/[a-zA-Z#!\/\s]+/', '', trim($node->emneid));

            // some item ID's from other data source are expression, e.g.: 10547 + 10548
            $is_expression = preg_match('/([-+]?[0-9]*\.?[0-9]+[\/\+\-\*])+([-+]?[0-9]*\.?[0-9])/', $id);
            if ($is_expression) {
                $id = (int) eval('return '.$id.';');
            }

            //Get last item id increment by 1
            if($id == ""){
                $id= Item::max('id') + 1;
            }
        } else {
            $id = hash_str_to_int(($node->emnetype ?? '').($node->maerke ?? '').($node->model ?? '').($node->description ?? ''));
        }
        // to fix out of range from max signed integer value
        while ($id > 2147483647) {
            $id = $id / 10;
        }

        //removed between parenthesis value -patrik
        $id =  preg_replace("/\([^)]+\)/","",$id);

        // get the current increment value for item->id if $node->emneid is null/empty
        $item->item_id = $id;
        $item->title = $node->title;
        $item->description = $node->description;
        $item->body = json_encode($node, JSON_NUMERIC_CHECK);
        $item->metadata = $node->metadata ? json_encode($node->metadata, JSON_FORCE_OBJECT) : null;
        $client->items()->save($item);

        //  save categories if metadata exists -- for ATS data source
        $item = $client->items()->where('item_id', $node->emneid)->first();

        $categories = CategoryDetails::all();

        if (isset($item->metadata)) {
            $metadata = $item->metadata;
            $meta_keys = array_keys($metadata);
            $item_categories = [];

            if (count($metadata) > 0)
            {
                if ($meta_keys[0] !== 0) {
                    $details = $categories->whereIn('key', $meta_keys);

                    foreach ($details as $detail) {
                        $item->category_details()->attach($detail, ['value' => $metadata[strtolower($detail->key)]]);
                    }
                }
            }
        }
    }

    /**
     * for templates that needs to save images to the server
     * extract image address from data source
     * check also if image is base64.
     */
    private function save_images_to_storage($node, $path, $id)
    {
        $client = $this->client;
        $images = $node->xpath($path);
        $imgs = [];

        if (is_array($images)) {
            foreach ($images as $key => $image) {
                $image = (string) $image;
                $filename = 'images/'.$client->slug.'/'.$id.'_'.++$key.'.jpeg';
                $imgs[] = $this->save_image($image, $filename);
            }
        } else {
            $image = (string) $images;
            $filename = 'images/'.$client->slug.'/'.$id.'.jpeg';
            $imgs[] = $this->save_image($image, $filename);
        }
        // replace the childnode
        $this->addChild_array('billeder', $imgs, $node);
        $this->remove_tags([$path], $node);

        return $node;
    }

    private function save_image($image, $filename)
    {
        // check if image is a url, if not, then it's a base64 data
        if (!filter_var($image, FILTER_VALIDATE_URL)) {
            Storage::disk('public')->put($filename, base64_decode($image));
            return Storage::disk('public')->url($filename);
        }
        // else download image and save to local storage
    }
}
