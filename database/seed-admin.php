<?php
declare(strict_types=1);
require dirname(__DIR__) . '/vendor/autoload.php';
$dotenv=Dotenv\Dotenv::createImmutable(dirname(__DIR__)); $dotenv->safeLoad();
$c=require dirname(__DIR__).'/config/database.php';
$pdo=new PDO(sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',$c['host'],$c['port'],$c['database']),$c['username'],$c['password'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
$name=$argv[1]??'AVClass Admin';$email=$argv[2]??'admin@example.com';$password=$argv[3]??null;
if(!$password){fwrite(STDERR, "Usage: php database/seed-admin.php \"Name\" email password\n");exit(1);}
$q=$pdo->prepare("INSERT INTO users(name,email,password_hash,role,status) VALUES(?,?,?,\'admin\',\'active\')"); $q->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]); echo "Admin user created: {$email}\n";
