<?php
declare(strict_types=1);
require_once __DIR__ . '/env.php';
function db(): PDO {
  $dsn='mysql:host='.env('DB_HOST','localhost').';dbname='.env('DB_NAME','declutter').';charset=utf8mb4';
  return new PDO($dsn, env('DB_USER','root'), env('DB_PASS',''), [
    PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES=>false,
  ]);
}
