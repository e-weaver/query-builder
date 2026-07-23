<?php

namespace Eweaver\QueryBuilder;

use PDO;
use InvalidArgumentException;

class QueryBuilder
{
    protected PDO $pdo;
    
    protected string $table = '';
    protected array $columns = ['*'];
    protected array $wheres = [];
    protected array $bindings = [];
    protected array $orders = [];
    protected ?int $limit = null;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function table(string $table): self
    {
        $this->table = $table;
        return $this;
    }

    public function select($columns): self
    {
        $this->columns = is_array($columns) ? $columns : func_get_args();
        return $this;
    }

    public function where(string $column, string $operator, $value = null): self
    {
        // If only 2 arguments passed, assume operator is '='
        if (func_num_args() === 2) {
            $value = $operator;
            $operator = '=';
        }

        $this->wheres[] = [
            'column' => $column,
            'operator' => $operator
        ];
        
        $this->bindings[] = $value;
        return $this;
    }

    public function orderBy(string $column, string $direction = 'ASC'): self
    {
        $this->orders[] = compact('column', 'direction');
        return $this;
    }

    public function limit(int $limit): self
    {
        $this->limit = $limit;
        return $this;
    }

    /**
     * Get the compiled SQL string without executing it.
     */
    public function toSql(): string
    {
        return $this->compileSelect();
    }

    /**
     * Get the parameter bindings for the current query.
     */
    public function getBindings(): array
    {
        return $this->bindings;
    }

    public function get(): array
    {
        $sql = $this->compileSelect();
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($this->bindings);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function first(): ?array
    {
        $this->limit(1);
        $results = $this->get();
        
        return count($results) > 0 ? $results[0] : null;
    }

    public function insert(array $data): bool
    {
        if (empty($data)) {
            throw new InvalidArgumentException("Data cannot be empty.");
        }

        $columns = array_keys($data);
        $placeholders = array_fill(0, count($columns), '?');
        
        $sql = sprintf(
            "INSERT INTO %s (%s) VALUES (%s)",
            $this->table,
            implode(', ', $columns),
            implode(', ', $placeholders)
        );

        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute(array_values($data));
    }
    
    public function update(array $data): int
    {
        if (empty($data)) {
            throw new InvalidArgumentException("Data cannot be empty.");
        }

        $setParts = [];
        $updateBindings = [];
        
        foreach ($data as $column => $value) {
            $setParts[] = "{$column} = ?";
            $updateBindings[] = $value;
        }

        // The bindings for SET must come BEFORE the bindings for WHERE
        $finalBindings = array_merge($updateBindings, $this->bindings);
        
        $sql = sprintf(
            "UPDATE %s SET %s %s",
            $this->table,
            implode(', ', $setParts),
            $this->compileWheres()
        );

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($finalBindings);
        
        return $stmt->rowCount();
    }
    
    public function delete(): int
    {
        $sql = sprintf(
            "DELETE FROM %s %s",
            $this->table,
            $this->compileWheres()
        );

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($this->bindings);
        
        return $stmt->rowCount();
    }

    protected function compileSelect(): string
    {
        $columns = implode(', ', $this->columns);
        $sql = "SELECT {$columns} FROM {$this->table}";

        $sql .= $this->compileWheres();

        if (!empty($this->orders)) {
            $orderParts = [];
            foreach ($this->orders as $order) {
                $orderParts[] = "{$order['column']} {$order['direction']}";
            }
            $sql .= " ORDER BY " . implode(', ', $orderParts);
        }

        if ($this->limit !== null) {
            $sql .= " LIMIT {$this->limit}";
        }

        return $sql;
    }

    protected function compileWheres(): string
    {
        if (empty($this->wheres)) {
            return "";
        }

        $whereParts = [];
        foreach ($this->wheres as $where) {
            // Secure parameter binding using '?'
            $whereParts[] = "{$where['column']} {$where['operator']} ?";
        }

        return " WHERE " . implode(' AND ', $whereParts);
    }
}
