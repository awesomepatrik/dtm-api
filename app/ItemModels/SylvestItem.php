<?php

namespace App\ItemModels;

class SylvestItem extends Item
{
     /** ------------------------------------- M O D E L   E V E N T S -----------------------------------------------
     *
     * before deleting items, delete first related category details
     */
    protected static function booted()
    {
        parent::booted();

       // scrape images from client's site
       static::creating(function ($item)
       {
           // get product link
            $pattern = '/href=\"(.*?)\"[^>]*>(.*?)/i';
            $link = preg_match($pattern, $item->body['beskrivelse'], $matches);
            if($matches && $matches[1])
            {
                $matches = scrapereg_from_url($matches[1], '/<img name=.*?src=[\'"](.*?)[\'"].*?>/i');
                $images = [];
                foreach($matches[1] as $img)
                {
                    $path = parse_url($img);
                    parse_str($path['query'], $query);
                    $images[] =  "http://www.62681325.dk/". $query['imgfile'];
                }
                $node = $item->body;
                $node['billeder'] = array_unique($images);
                $item->body = json_encode($node, JSON_NUMERIC_CHECK);
            }
       });
   }
    /** ------------------------------------------------------------------------------------------------------------
     * get mærke from the description
     */
    public function getMaerkeAttribute()
    {
        $needle = 'Fabrikat:';
        $str_arr = split_by_all_tag($this->beskrivelse);

        for ($i = 0; $i < count($str_arr); ++$i) {
            $res = stripos($str_arr[$i], $needle);

            if (is_numeric($res)) {
                return trim(str_ireplace($needle, '', $str_arr[$i]));
            }
        }
    }
    /**
     * get model from the description
     */
    public function getModelAttribute()
    {
        $needle = 'Model:';
        $str_arr = split_by_all_tag($this->beskrivelse);

        for ($i = 0; $i < count($str_arr); ++$i) {
            $res = stripos($str_arr[$i], $needle);

            if (is_numeric($res)) {
                return trim(str_ireplace($needle, '', $str_arr[$i]));
            }
        }
    }
    /**
     * Get year (aargang) from description
     */
    public function getAargangAttribute()
    {
        $needle = 'Årgang:';
        $str_arr = split_by_all_tag($this->beskrivelse);

        for ($i = 0; $i < count($str_arr); ++$i) {
            $res = stripos($str_arr[$i], $needle);

            if (is_numeric($res)) {
                return trim(str_ireplace($needle, '', $str_arr[$i]));
            }
        }
    }
    /**
     * Get Price
     */

    public function getPrisAttribute()
    {
        return $pris = !empty($this->body['pris']) ? str_replace([',00', '.'], ['', ','], $this->body['pris']) : '';
    }

    /**
     * Get Beskrivelse
     */
    public function getBeskrivelseAttribute()
    {
        $desc = !empty($this->body['beskrivelse']) ? $this->body['beskrivelse'] : '';
        $pattern = '/<a[^>]+href=\"(.*?)\"[^>]*>(.*?)<\/a>/i';
        $link = preg_match($pattern, $desc, $matches);
        $desc = strip_tags($desc, '<br>');

        $desc .= ($matches && $matches[1]) ? "<br />Product Link: <a href='".$matches[1]."'>".$matches[1]."</a>" : '';

        return $desc;
    }
}
