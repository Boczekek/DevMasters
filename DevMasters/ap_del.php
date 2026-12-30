<?php

if (!defined('DEVMASTERS')) {
	header('Location: index.php?p=applications', true, 303);
	exit;
}

check(
	queryDB('UPDATE users SET status_zgloszenia = 0
		WHERE id = ? AND ranga = 1 AND status_zgloszenia = 1', $candidate)->affected_rows
);
