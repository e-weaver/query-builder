<?php

namespace Eweaver\QueryBuilder;

class DB
{
    /**
     * Start a new query on the given table.
     *
     * @param string $table
     * @return QueryBuilder
     */
    public static function table(string $table): QueryBuilder
    {
        return (new QueryBuilder(Connection::getPdo()))->table($table);
    }
}
