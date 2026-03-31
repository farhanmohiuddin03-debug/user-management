<?php

namespace App\Core;

trait LoggerTrait
{
    public function logActivity($message)
    {
        $file = __DIR__ . '/../../activity.log';
        $line = date('Y-m-d H:i:s') . ' - ' . $message . PHP_EOL;
        file_put_contents($file, $line, FILE_APPEND);
    }
}