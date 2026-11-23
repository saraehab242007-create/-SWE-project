<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);

require_once dirname(__DIR__) . '/app/models/UserModel.php';

$model = new UserModel();
$model->createUser(
    'Test User',
    20,
    1,
    'test' . time() . '@example.com',
    '+201234567890',
    'password123'
);

echo 'Insert OK';