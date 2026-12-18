<?php
if (!defined('DEVMASTERS')) {
    header('Location: index.php?p=applications', true, 303);
    exit;
}

$table = 'zgloszenia';
$filter = 'j.user_id<>?';
