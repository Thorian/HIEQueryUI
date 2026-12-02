<?php
require_once dirname(__DIR__).'/HIEQueryUI.php';
require_once __DIR__.'/RadioButtonDemo.php';
session_start();
if (!isset($_SESSION['hiequeryui-radio-example'])) {
    $ui = new \HIEQueryUI\HIEQueryUI(new \HIEQueryUI\Examples\RadioButtonDemo(), 'ajax');
    $ui->title = 'HIEQueryUI Radio buttons';
    $ui->runtimeUrl = '../assets/hiequeryui.js';
    $ui->stylesheetUrl = 'demo.css';
    $_SESSION['hiequeryui-radio-example'] = $ui;
}
$_SESSION['hiequeryui-radio-example']->start();
