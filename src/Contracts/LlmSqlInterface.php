<?php

namespace Mirakmalsulton\LlmSql\Contracts;

use Mirakmalsulton\LlmSql\Dto\Tables;

interface LlmSqlInterface
{
    public function setTables(Tables $tables): self;
    
    public function find(string $question): array;
}
