<?php

/**
 * Convert string to XML CDATA.
 */
if (!function_exists('to_CDATA')) {
    function to_CDATA($str = '')
    {
        $str = '<![CDATA[ '.$str.' ]]>';

        return $str;
    }
}
/*
 * Remove CDATA
 */
if (!function_exists('remove_CDATA')) {
    function remove_CDATA($str)
    {
        return str_replace(['<![CDATA[', ']]>'], '', $str);
    }
}
/*
 * Replace & with &amp;
 */
if (!function_exists('replace_ampersand')) {
    function replace_ampersand($str)
    {
        $str = html_entity_decode($str);
        // $str = str_replace("&", "&amp;", $str);
        $str = preg_replace('/&(?!amp;)/i', '&amp;', $str);

        return $str;
    }
}
if (!function_exists('replace_text_to_change')) {
    function replace_text_to_change($str, $arr)
    {
        $text = $arr->pluck('text')->toArray();
        $replace = $arr->pluck('replace')->toArray();

        $str = str_ireplace($text, $replace, $str);

        return trim($str);
    }
}

/*
 * Get a string value from a text string, return value if pattern found a match
 */
if (!function_exists('get_value_by_regex')) {
    function get_value_by_regex($str, $find, $pattern)
    {
        $res = stripos($str, $find);

        if (!$res === false) {
            preg_match($pattern, $str, $matches);

            return !empty($matches) ? $matches[0] : '';
        }
    }
}

/*
 * Get a value from multiple text string pattern, return value if pattern found a match
 */
if (!function_exists('get_value_by_regex_strings')) {
    function get_value_by_regex_strings($find, $str, $pattern)
    {
        $res = preg_match($find, $str, $match, PREG_OFFSET_CAPTURE);

        if (!empty($match)) {
            $l = strlen($match[0][0]);
            $str = substr($str, ($match[0][1] + $l), 15);

            preg_match($pattern, $str, $matches);

            return !empty($matches) ? $matches[0] : '';
        }
    }
}

/*
 * split text string using any html tag
 * with regex pattern to match any html start & end tag
 * find the needle, return the line containing, false otherwise
 */
if (!function_exists('split_by_all_tag')) {
    function split_by_all_tag($str)
    {
        $pattern = '/<[^>]*[^\/]>|<[^>]*>/i';
        $str_arr = preg_split($pattern, $str, -1, PREG_SPLIT_NO_EMPTY | PREG_SPLIT_DELIM_CAPTURE);

        return $str_arr;
    }
}

/*
 * Convert numeric values with comma to numeric-type data
 */
if (!function_exists('str_to_number')) {
    function str_to_number($str)
    {
        $num = preg_replace('/[^0-9.]/', '', $str);

        return $num;
    }
}

/*
 * Get the next database field increment value
 */
if (!function_exists('get_next_increment_id')) {
    function get_next_increment_id($table)
    {
        $id = \DB::table($table)->max('id');

        return ++$id;
    }
}

/*
 * Hash a string to integer to be used as item
 * ID for items without ID from data sources
 */
if (!function_exists('hash_str_to_int')) {
    function hash_str_to_int($str)
    {
        return  hexdec(substr(md5($str), 0, 5));
    }
}

/**
 * Scrape data from URL using regex
 */
if(!function_exists('scrapereg_from_url')) {
    function scrapereg_from_url($url, $regex)
    {

        $url = urldecode(trim($url));
        $guzzle = new \GuzzleHttp\Client();
        $response = $guzzle->get($url, ['timeout' => 0, 'headers' => ['User-Agent' => 'Agent/Fix']]);
        $html = $response->getBody()->getContents();

        preg_match_all( $regex, $html, $matches );

        return $matches;
    }
}

/*
 * Clean String
 */
if (!function_exists('cleanString')) {
    function cleanString($str)
    {

        return preg_replace("/[^a-zA-Z0-9]+/", "", $str);
    }
}

/*
 * Clean String
 */
if (!function_exists('resetClientData')) {
    function resetClientData(\App\Client $client)
    {
        // delete first all existing client items
        $client->items()->delete();

        // reset client_item_categories, set count = 0
        $client->item_categories()->update(['count' => 0]);

        //reset client_item_brands, set count = 0
        $client->item_brands()->update(['count' => 0]);

        $client->item_page_urls()->delete();
    }
}