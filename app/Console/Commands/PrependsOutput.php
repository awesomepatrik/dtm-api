<?php

namespace App\Console\Commands;

trait PrependsOutput
{
    public function error($string, $verbosity = NULL)
    {
        parent::error($this->prepend($string));
    }

    public function info($string, $verbosity = NULL)
    {
        parent::info($this->prepend($string));
    }

    protected function prepend($string)
    {
        if (method_exists($this, 'getPrependString')) {
            return $this->getPrependString($string);
        }

        return $string;
    }
}
