<?php

namespace App;

class DansketLog
{
    protected $logStr;
    public $time;
    public $type;
    public $message;
    public $from;

    public function __construct(string $logStr)
    {
        $this->logStr = $logStr;

        $this->setTime();
        $this->setType();
        $this->setFrom();
        $this->setMessage();
    }

    private function setTime()
    {
        $pattern = preg_match('/([01]?[0-9]|2[0-3]):[0-5][0-9]:[0-5][0-9]/', $this->logStr, $match);
        $this->time = $match[0];
    }

    private function setType()
    {
        if ( !stripos($this->logStr, config('app.env').'.INFO') === false )
            $this->type = 'info';
        elseif ( !stripos($this->logStr, config('app.env').'.ERROR') === false)
            $this->type = 'error';
        elseif ( !stripos($this->logStr, config('app.env').'.WARNING') === false)
            $this->type = 'warning';
        else
            $this->type = NULL;
    }

    private function setFrom()
    {
        preg_match('/\[From\s*\"\w.*"]/i', $this->logStr, $match);
        $this->from = $match ? str_replace(['[From', '"', ']'], '', $match[0])  : '-';
    }

    private function setMessage()
    {
        $length = stripos($this->logStr, config('app.env') .'.'. strtoupper($this->type) .':') +
                    \Str::length(config('app.env') .'.'. strtoupper($this->type) .':');
        $message = trim(substr($this->logStr, $length));
        $this->message = preg_replace('/\[From\s*\"\w.*"]/i', '', $message);
    }

    // get user link
    // get link of generated xml file
}
