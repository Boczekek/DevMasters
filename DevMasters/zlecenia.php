<?php
if (!defined('DEVMASTERS')) {
    header('Location: index.php?p=jobs', true, 303);
    exit;
}

$table = 'zlecenia';
$filter = 'j.user_id<>? AND j.status=0';
