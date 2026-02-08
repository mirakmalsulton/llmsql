<?php

namespace Mirakmalsulton\LlmSql;

use Exception;
use Mirakmalsulton\LlmSql\Contracts\ResponseInterface;
use Mirakmalsulton\LlmSql\Dto\Tables;
use Mirakmalsulton\LlmSql\Contracts\LlmSqlInterface;
use Mirakmalsulton\LlmSql\Contracts\AiProviderInterface;
use Mirakmalsulton\LlmSql\Contracts\PromptBuilderInterface;

class LlmSqlEngine implements LlmSqlInterface
{
    private Tables $tables;
    private AiProviderInterface $provider;
    private PromptBuilderInterface $promptBuilder;

    private array $allowed = ['SELECT', 'SHOW', 'DESCRIBE', 'WITH', 'EXPLAIN'];

    private array $forbidden = [
        'DROP', 'DELETE', 'UPDATE', 'INSERT', 'TRUNCATE',
        'ALTER', 'RENAME', 'REPLACE', 'CREATE', 'GRANT', 'REVOKE', 'EXEC'
    ];

    public function __construct(AiProviderInterface $provider, PromptBuilderInterface $promptBuilder)
    {
        $this->provider = $provider;
        $this->promptBuilder = $promptBuilder;
    }

    public function setTables(Tables $tables): self
    {
        $this->tables = $tables;
        return $this;
    }

    /**
     * @throws Exception
     */
    public function find(string $question): array
    {
        if (empty($this->tables)) {
            throw new Exception('Table schema not set. Call setTables() first.');
        }

        $prompt = $this->promptBuilder->buildTableSelection($question, $this->tables->getCompactSchema());
        $result = $this->provider->ask($prompt);

        $tablesNames = $result->get();

        foreach ($tablesNames as $tableName) {
            if (!in_array($tableName, $this->tables->getTablesNames())) {
                throw new Exception('AI returned an invalid table name: ' . $tableName);
            }
        }

        $schemas = $this->tables->getSchemasByTableNames($tablesNames);

        $prompt = $this->promptBuilder->buildSqlGeneration($question, $schemas);
        $result = $this->provider->ask($prompt);

        $this->validateResponse($result);

        return $result->get();
    }

    /**
     * @throws Exception
     */
    private function validateResponse(ResponseInterface $response): void
    {
        $sql = trim($response->get()['sql'] ?? '');

        if (empty($sql)) {
            throw new Exception('AI returned an empty SQL query.');
        }

        $upperSql = strtoupper($sql);

        foreach ($this->forbidden as $word) {
            if (preg_match("/\b{$word}\b/i", $sql)) {
                throw new Exception("AI generated a forbidden SQL command: {$word}");
            }
        }

        $cleanSql = rtrim($sql, ';');

        if (strpos($cleanSql, ';') !== false) {
            throw new Exception('AI generated multiple SQL statements, which is not allowed.');
        }

        foreach ($this->allowed as $start) {
            if (strpos($upperSql, $start) === 0) {
                return;
            }
        }

        throw new Exception('AI generated an SQL query that does not start with an allowed command.');
    }
}
