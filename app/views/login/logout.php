<?php

session_start();

$_SESSION = [];
session_destroy();

header('Location: /my-app/app/views/login/login.php');
exit;
