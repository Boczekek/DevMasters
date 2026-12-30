<?php

if (!defined('DEVMASTERS')) {
	header('Location: index.php?p=users', true, 303);
	exit;
}

check($role >= 3 && $id !== $uid);
$conn->begin_transaction();
check(one('SELECT id FROM users WHERE id = ? AND ranga < ? FOR UPDATE', $id, $role));
queryDB('DELETE FROM zlecenia WHERE user_id = ?', $id);
queryDB('DELETE FROM zgloszenia WHERE user_id = ?', $id);
queryDB('DELETE FROM users WHERE id = ?', $id);
$conn->commit();
