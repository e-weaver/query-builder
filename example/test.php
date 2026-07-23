<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Eweaver\QueryBuilder\DB;

// Note: We are bypassing Connection::setPdo() here just to demonstrate 
// the SQL generation logic without needing an active MySQL server.
// Normally, you would pass a real PDO instance to the builder.

// Mocking the builder manually to bypass the PDO requirement for testing compilation
$builder = new class() extends \Eweaver\QueryBuilder\QueryBuilder {
    // Override constructor to skip PDO completely for this test script
    public function __construct() {
        $this->table = '';
    }
};

echo "Starting Fluent Query Builder Compilation Tests...\n";
echo str_repeat("-", 50) . "\n\n";

// 1. Test Select, Where, OrderBy, Limit (Method Chaining)
echo "Testing fluent select(), where(), orderBy(), limit()...\n";

$query = $builder->table('users')
    ->select(['name', 'email'])
    ->where('status', 'active')
    ->where('age', '>=', 18)
    ->orderBy('created_at', 'DESC')
    ->limit(10);

echo "   ✅ Compiled SQL:\n";
echo "      " . $query->toSql() . "\n";
echo "   ✅ Bindings:\n";
print_r($query->getBindings());

echo "\nThe query builder safely uses '?' placeholders, protecting against SQL injection!\n";
