<?php

if (!defined('DEVMASTERS')) {
	header('Location: index.php?p=register', true, 303);
	exit;
}

check(preg_match('/^[\pL\pN._-]{3,30}$/uD', $login), 'Login musi mieć 3–30 liter, cyfr lub znaków . _ -');
check(
	preg_match('/^.{8,}$/usD', $password) && strlen($password) <= 72 && !str_contains($password, "\0"),
	'Hasło musi mieć co najmniej 8 znaków i do 72 bajtów.'
);
$email = field('email', 50);
check(filter_var($email, FILTER_VALIDATE_EMAIL), 'Podaj poprawny adres e-mail.');
queryDB(
	'INSERT INTO users (login, haslo, email, ranga) VALUES (?, ?, ?, 1)',
	$login,
	password_hash($password, PASSWORD_DEFAULT),
	$email
);
$userId = $conn->insert_id;
