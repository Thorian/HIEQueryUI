<?php
require_once dirname(__DIR__).'/HIEQueryUI.php';
require_once __DIR__.'/CheckboxDemo.php';
session_start();
if (!isset($_SESSION['hiequeryui-checkbox-example'])) {
    $ui = new \HIEQueryUI\HIEQueryUI(new \HIEQueryUI\Examples\CheckboxDemo(), 'ajax');
    $ui->title = 'HIEQueryUI Checkbox';
    $ui->runtimeUrl = '../assets/hiequeryui.js';
    $ui->stylesheetUrl = 'demo.css';
    $_SESSION['hiequeryui-checkbox-example'] = $ui;
}
$_SESSION['hiequeryui-checkbox-example']->start();
