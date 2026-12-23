<?php
declare(strict_types=1);
final class Database {
 private static ?PDO $connection=null;
 public static function connection(array $s): PDO {
  if(self::$connection instanceof PDO)return self::$connection;
  $host=$s['host']??'127.0.0.1';$port=(int)($s['port']??3306);$name=$s['name']??'instabam';$charset=$s['charset']??'utf8mb4';
  self::$connection=new PDO("mysql:host={$host};port={$port};dbname={$name};charset={$charset}",(string)($s['username']??''),(string)($s['password']??''),[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
  return self::$connection;
 }
}
