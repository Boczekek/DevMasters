<?php
if (!defined('DEVMASTERS')) {
    header('Location: index.php?p=feed', true, 303);
    exit;
}

$_SESSION=[];
session_destroy();
redirectTo('index.php');
