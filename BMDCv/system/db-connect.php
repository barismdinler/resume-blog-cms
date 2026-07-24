<?php

/* Database Detail */
$charset = 'utf8'; // Character Set
$host = 'localhost'; // Host Adress
$dbName = ''; // Database Name
$dbUserName = ''; // Database User Name
$dbPassword = ''; // Database User Password

/* Database Connect */
session_start();
ob_start();
$db = new PDO("mysql:host=$host;dbname=$dbName;charset=$charset", "$dbUserName", "$dbPassword");
$db ->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>
