<?php
declare(strict_types=1);
function load_env(string $path): void { if(!is_file($path)) return; foreach(file($path, FILE_IGNORE_NEW_LINES|FILE_SKIP_EMPTY_LINES)?:[] as $line){ $line=trim($line); if($line===''||str_starts_with($line,'#')||!str_contains($line,'=')) continue; [$k,$v]=explode('=',$line,2); $k=trim($k); $v=trim(trim($v),"\"'"); if($k!=='' && getenv($k)===false){ putenv($k.'='.$v); $_ENV[$k]=$v; } } }
function env(string $key, ?string $default=null): ?string { $v=getenv($key); return $v!==false?$v:($_ENV[$key]??$default); }
load_env(dirname(__DIR__,2).'/.env');
