<?php
require_once 'controllers/CalculatorController.php';
require_once 'models/CalculatorModel.php';

$app = new CalculatorController();
$app->index();
