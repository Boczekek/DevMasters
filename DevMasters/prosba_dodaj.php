<?php

if (!defined('DEVMASTERS')) {
	header('Location: index.php?p=mine', true, 303);
	exit;
}

queryDB('INSERT INTO zlecenia (user_id, tytul, opis, tagi) VALUES (?, ?, ?, ?)', $uid, $title, $body, $tags);
