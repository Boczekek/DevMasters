<?php
if (!defined('DEVMASTERS')) {
    header('Location: index.php?p=mine', true, 303);
    exit;
}

check(queryDB('DELETE FROM zlecenia WHERE user_id=? AND id=?', $uid, $id)->affected_rows);
