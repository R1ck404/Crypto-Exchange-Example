<?php

namespace Resources\Php\Exchange;

class PriceLogger
{
    private string $logFile;

    public function __construct()
    {
        $this->logFile = __DIR__ . "/price_history.log";
    }

    public function logPrice(string $symbol, float $price): void
    {
        $timestamp = date("Y-m-d H:i:s");

        $entry = "[" . $timestamp . "] " . $symbol . " => " . $price . PHP_EOL;

        try {
            file_put_contents($this->logFile, $entry, FILE_APPEND);
        } catch (\Exception $e) {
            error_log("Price Logger Error: " . $e->getMessage());
        }
    }
}
