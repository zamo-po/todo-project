<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Todo\Controller\TaskController;

$controller = new TaskController();
$controller->handleRequest($_GET, $_POST);