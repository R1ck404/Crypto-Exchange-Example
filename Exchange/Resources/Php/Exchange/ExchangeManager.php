<?php

namespace Resources\Php\Exchange;

use Resources\Php\Exchange\exchanges\Binance;
use Resources\Php\Exchange\PriceLogger;

class ExchangeManager {

    private string $selectedExchange = 'binance';

    public function getExchange(string $exchange, string $apiKey, string $apiSecret): Exchange
    {
        // Log when exchange is initialized
        $logger = new PriceLogger();
        $logger->logPrice($exchange, 0.0);

        // TODO: exchange selection
        return new Binance($apiKey, $apiSecret);
    }
}
?>
