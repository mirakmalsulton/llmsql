<?php

namespace Mirakmalsulton\LlmSql\Prompts;

use Mirakmalsulton\LlmSql\Contracts\PromptBuilderInterface;

class DefaultPromptBuilder implements PromptBuilderInterface
{
    public function buildTableSelection(string $query, array $tables): string
    {
        return implode(PHP_EOL, [
            'Tables: ' . implode(',', $tables),
            'Query: ' . $query,
            'Task: Select all necessary tables. Include related tables if the primary table lacks the specific data or metrics needed to answer the query.',
            'Output: JSON array of strings only'
        ]);
    }

    public function buildSqlGeneration(string $query, array $schemas): string
    {
        return implode(PHP_EOL, [
            'DDL: ' . json_encode($schemas, JSON_UNESCAPED_UNICODE),
            'Query: ' . $query,
            'Constraint: MySQL, optimized',
            'Output: JSON {sql:string, explanation:string}'
        ]);
    }
}
