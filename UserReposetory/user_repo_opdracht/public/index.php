<?php
require_once __DIR__ . '/../vendor/autoload.php';
use App\Repositories\UserRepository;


$configPath = __DIR__ . '/../config.php';
$config = file_exists($configPath) ? (include $configPath) : [];


$dbHost = $config['db_host'] ?? getenv('DB_HOST') ?: 'localhost';
$dbName = $config['db_name'] ?? getenv('DB_NAME') ?: 'user_repo_opdracht';
$dbUser = $config['db_user'] ?? getenv('DB_USER') ?: 'root';
$dbPass = $config['db_pass'] ?? getenv('DB_PASS') ?: '5tggTXE3rc';

try {
	$dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $dbHost, $dbName);
	$pdo = new PDO($dsn, $dbUser, $dbPass);
	$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
	$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
	die('DB connection failed: ' . $e->getMessage());
}

$userRepository = new UserRepository($pdo);

password_hash('test1234', PASSWORD_DEFAULT).'';

var_dump($userRepository);

$user = $userRepository->findByUsername('alice');
var_dump($user);



