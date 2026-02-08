<?php

namespace Mirakmalsulton\LlmSql\Contracts;

interface AiProviderInterface
{
    public function ask(string $prompt): ResponseInterface;
}
