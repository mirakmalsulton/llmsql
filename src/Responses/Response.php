<?php

namespace Mirakmalsulton\LlmSql\Responses;

use Mirakmalsulton\LlmSql\Contracts\ResponseInterface;

class Response implements ResponseInterface
{
    private array $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function get(): array
    {
        return $this->data;
    }
}
