# Fluent Query Builder for PHP

A lightweight, chainable, highly secure Database Query Builder wrapper for PDO.

## Why this package?
Writing raw SQL strings in PHP is messy, difficult to read, and prone to SQL injection. Full ORMs are often too heavy for small projects or microservices. 

This package perfectly demonstrates the **Builder Design Pattern**, method chaining, and secure PDO prepared statements, wrapping complex logic into a beautiful and readable syntax.

## Requirements
- PHP 7.4+
- PDO (MySQL/MariaDB extension)

## Installation

```bash
composer require e-weaver/query-builder
```

## Setup

Set up your global PDO connection once in your bootstrap file:

```php
use Eweaver\QueryBuilder\Connection;

$pdo = new PDO('mysql:host=localhost;dbname=myapp', 'root', 'password');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

Connection::setPdo($pdo);
```

## Usage Examples

### 1. Simple Select
```php
use Eweaver\QueryBuilder\DB;

$users = DB::table('users')
    ->select(['name', 'email'])
    ->where('status', 'active')
    ->where('age', '>=', 18)
    ->orderBy('created_at', 'DESC')
    ->limit(10)
    ->get();
```

*(This safely compiles to: `SELECT name, email FROM users WHERE status = ? AND age >= ? ORDER BY created_at DESC LIMIT 10` and handles parameter binding automatically!)*

### 2. Find Single Record
```php
$user = DB::table('users')->where('email', 'admin@example.com')->first();
```

### 3. Insert Data
```php
DB::table('users')->insert([
    'name' => 'Alice',
    'email' => 'alice@example.com',
    'status' => 'active'
]);
```

### 4. Update Data
```php
DB::table('users')
    ->where('email', 'alice@example.com')
    ->update(['status' => 'inactive']);
```

### 5. Delete Data
```php
DB::table('users')
    ->where('status', 'banned')
    ->delete();
```

## Security
Every value passed into `where()`, `insert()`, or `update()` is automatically parameter-bound (`?`) by the underlying PDO instance. This provides complete protection against SQL injection attacks without you needing to sanitize inputs manually.
