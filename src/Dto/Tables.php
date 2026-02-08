<?php

namespace Mirakmalsulton\LlmSql\Dto;

class Tables
{
    private array $tables = [];

    public function addTable(string $name, array $columns, string $ddl): self
    {
        $this->tables[$name] = ['columns' => $columns, 'ddl' => $ddl,];
        return $this;
    }

    public function getTablesNames(): array
    {
        return array_keys($this->tables);
    }

    public function getCompactSchema(): array
    {
        $parts = [];
        foreach ($this->tables as $name => $data) {
            $cols = implode(',', $data['columns']);
            $parts[] = "$name($cols)";
        }
        return $parts;
    }

    public function getSchemasByTableNames(array $names): array
    {
        $result = [];
        foreach ($names as $name) {
            if (isset($this->tables[$name])) {
                $result[$name] = $this->tables[$name]['ddl'];
            }
        }
        return $result;
    }
}
