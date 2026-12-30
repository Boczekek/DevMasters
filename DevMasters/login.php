<?php

if (!defined('DEVMASTERS')) {
	header('Location: index.php?p=login', true, 303);
	exit;
}

$account = one('SELECT id, haslo, blocked, session_version FROM users WHERE login = ?', $login);
$hash = $account['haslo'] ?? '';

// Jednorazowe przejście ze starego formatu po poprawnym logowaniu.
$legacy = strlen($hash) === 40 && hash_equals($hash, sha1($password));
check($account && ($legacy || password_verify($password, $hash)), 'Błędny login lub hasło.');
check(!$account['blocked'], 'Konto zostało zablokowane. Skontaktuj się z administracją portalu.');
$userId = $account['id'];

if ($legacy || password_needs_rehash($hash, PASSWORD_DEFAULT)) {
	queryDB('UPDATE users SET haslo = ? WHERE id = ?', password_hash($password, PASSWORD_DEFAULT), $userId);
}
