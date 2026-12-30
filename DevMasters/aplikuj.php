<?php

if (!defined('DEVMASTERS')) {
	header('Location: index.php?p=mine', true, 303);
	exit;
}

$conn->begin_transaction();
check(
	queryDB('UPDATE users SET status_zgloszenia = 1
		WHERE id = ? AND ranga = 1 AND status_zgloszenia = 0', $uid)->affected_rows,
	'Masz już aktywne zgłoszenie.'
);
queryDB('INSERT INTO zgloszenia (user_id, tytul, opis, tagi) VALUES (?, ?, ?, ?)', $uid, $title, $body, $tags);
$conn->commit();
redirectTo('index.php?p=mine', 'Wysłano zgłoszenie.');
