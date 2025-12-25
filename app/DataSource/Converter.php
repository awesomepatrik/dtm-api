<?php

namespace App\DataSource;

interface Converter
{
    public function download(bool $force = true);

    public function process(string $path = null);
}
