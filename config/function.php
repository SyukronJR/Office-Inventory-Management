<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function loadEnv(string $path): void {
    if (!is_file($path)) {
        return;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }

    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }

        [$key, $value] = array_pad(explode('=', $line, 2), 2, '');
        $key = trim($key);
        $value = trim($value);

        if (
            (str_starts_with($value, '"') && str_ends_with($value, '"')) ||
            (str_starts_with($value, "'") && str_ends_with($value, "'"))
        ) {
            $value = substr($value, 1, -1);
        }

        $_ENV[$key] = $value;
        putenv("$key=$value");
    }
}

function envVal(string $key, string $default = ''): string {
    if (isset($_ENV[$key])) {
        return (string) $_ENV[$key];
    }
    $val = getenv($key);
    return $val !== false ? (string) $val : $default;
}

loadEnv(__DIR__ . '/../.env');

$dbHost = envVal('DB_HOST', '127.0.0.1');
$dbPort = envVal('DB_PORT', '3306');
$dbName = envVal('DB_DATABASE', 'sibarang');
$dbUser = envVal('DB_USERNAME', 'root');
$dbPass = envVal('DB_PASSWORD', '');

$conn = mysqli_connect($dbHost, $dbUser, $dbPass, $dbName, (int) $dbPort);
if (!$conn) {
    die('Koneksi database gagal: ' . mysqli_connect_error());
}
mysqli_set_charset($conn, 'utf8mb4');

function getPDO(): PDO {
    $host = envVal('DB_HOST', '127.0.0.1');
    $port = envVal('DB_PORT', '3306');
    $name = envVal('DB_DATABASE', 'sibarang');
    $user = envVal('DB_USERNAME', 'root');
    $pass = envVal('DB_PASSWORD', '');

    $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";
    return new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
}

$uploadDir = __DIR__ . '/../uploads/';

function sibarangTableCount(mysqli $conn, string $table): int {
    $allowed = ['stock', 'masuk', 'keluar'];
    if (!in_array($table, $allowed, true)) {
        return 0;
    }

    $sql = "SELECT COUNT(*) AS total FROM `{$table}`";
    $res = mysqli_query($conn, $sql);
    if (!$res) {
        return 0;
    }

    $row = mysqli_fetch_assoc($res);
    return (int) ($row['total'] ?? 0);
}

function getTotalBarang(): int {
    global $conn;
    return sibarangTableCount($conn, 'stock');
}

function getTotalMasuk(): int {
    global $conn;
    return sibarangTableCount($conn, 'masuk');
}

function getTotalKeluar(): int {
    global $conn;
    return sibarangTableCount($conn, 'keluar');
}