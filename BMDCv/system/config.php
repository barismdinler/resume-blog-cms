<?php

require_once 'db-connect.php';
require_once 'function.php';

// Website Url
$websiteUrl = 'https://' . $_SERVER['SERVER_NAME'] . '/'; // Website Url
$adminUrl = 'https://' . $_SERVER['SERVER_NAME'] . '/admin'; // Admin Url

// Get Website Detail
$websiteConfig = $db->prepare("SELECT * FROM website_config WHERE ws_id=?");
$websiteConfig->execute(array(1));
$ConfigGet = $websiteConfig->fetch(PDO::FETCH_ASSOC);

// Get Admin Detail
$admin = $db->prepare('SELECT * FROM website_admin WHERE ad_id=?');
$admin->execute(array(1));
$adminGet = $admin->fetch(PDO::FETCH_ASSOC);

$websiteName = $adminGet['ad_name']; // Website Name
$adminName = $adminGet['ad_name']; // Website Name
$websiteDescription = $adminGet['ad_description']; // Website Descriptions 
$websiteIcon = $ConfigGet['ws_icon']; // Website Image
$websiteBackground = $ConfigGet['ws_background']; // Website BAckground Image
$websiteDate = $ConfigGet['ws_date']; // Website Year Of Foundation
$websiteLanguage = 'en'; // Website Language