<?php

namespace Mirakmalsulton\LlmSql\Contracts;

interface PromptBuilderInterface
{
    public function buildTableSelection(string $query, array $tables): string;
    
    public function buildSqlGeneration(string $query, array $schemas): string;
}
