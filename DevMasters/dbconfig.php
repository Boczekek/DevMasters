<?php
// XAMPP lokalnie. Poza środowiskiem lokalnym ustaw zmienne serwera.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$server = getenv('DM_HOST') ?: 'localhost';
$user = getenv('DM_USER') ?: 'root';
$password = getenv('DM_PASSWORD') ?: '';
$dbname = getenv('DM_DATABASE') ?: 'devm';
$port = (int)(getenv('DM_PORT') ?: 3306);

$conn = new mysqli($server, $user, $password, $dbname, $port);
$conn->set_charset('utf8mb4');

function queryDB(string $sql, ...$args): mysqli_stmt {
    global $conn;
    $stmt = $conn->prepare($sql);
    $stmt->execute($args);
    return $stmt;
}
function rows(string $sql, ...$args): array {
    return queryDB($sql, ...$args)->get_result()->fetch_all(MYSQLI_ASSOC);
}
function one(string $sql, ...$args): ?array {
    return rows($sql, ...$args)[0] ?? null;
}
function scalar(string $sql, ...$args) {
    return array_values(one($sql, ...$args) ?? [0])[0];
}
