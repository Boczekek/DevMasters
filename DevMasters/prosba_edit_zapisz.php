<?php

if (!defined('DEVMASTERS')) {
	header('Location: index.php?p=mine', true, 303);
	exit;
}

check(one('SELECT id FROM zlecenia WHERE user_id = ? AND id = ?', $uid, $id));
queryDB(
	'UPDATE zlecenia SET tytul = ?, opis = ?, tagi = ?
		WHERE user_id = ? AND id = ?',
	$title,
	$body,
	$tags,
	$uid,
	$id
);
