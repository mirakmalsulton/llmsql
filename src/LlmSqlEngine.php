<?php

namespace Mirakmalsulton\LlmSql;

use Mirakmalsulton\LlmSql\Dto\Tables;
use Mirakmalsulton\LlmSql\Contracts\LlmSqlInterface;
use Mirakmalsulton\LlmSql\Contracts\AiProviderInterface;
use Mirakmalsulton\LlmSql\Contracts\PromptBuilderInterface;

class LlmSqlEngine implements LlmSqlInterface
{
    private Tables $tables;

    public function __construct(private AiProviderInterface $provider, private PromptBuilderInterface $promptBuilder)
    {
    }

    public function setTables(Tables $tables): self
    {
        $this->tables = $tables;
        return $this;
    }

    public function find(string $question): array
    {
        if (empty($this->tables)) {
            throw new \Exception('Table schema not set. Call setTables() first.');
        }

        $prompt = $this->promptBuilder->buildTableSelection($question, $this->tables->getCompactSchema());
        $result = $this->provider->ask($prompt);

        $tablesNames = $result->get();

        foreach ($tablesNames as $tableName) {
            if (!in_array($tableName, $this->tables->getTablesNames())) {
                throw new \Exception('AI returned an invalid table name: ' . $tableName);
            }
        }

        $schemas = $this->tables->getSchemasByTableNames($tablesNames);

        $prompt = $this->promptBuilder->buildSqlGeneration($question, $schemas);
        $result = $this->provider->ask($prompt);
        return $result->get();
    }
}
