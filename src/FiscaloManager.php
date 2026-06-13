<?php

namespace Fiscalo\Laravel;

use Fiscalo\Sdk\FiscaloClient;

class FiscaloManager
{
    public function __construct(
        protected FiscaloClient $client,
    ) {
    }

    public function client(): FiscaloClient
    {
        return $this->client;
    }

    public function customers()
    {
        return $this->client->customers();
    }

    public function items()
    {
        return $this->client->items();
    }

    public function documentSeries()
    {
        return $this->client->documentSeries();
    }

    public function documents()
    {
        return $this->client->documents();
    }

    public function pdf()
    {
        return $this->client->pdf();
    }

    public function __call(string $method, array $arguments): mixed
    {
        return $this->client->{$method}(...$arguments);
    }
}
