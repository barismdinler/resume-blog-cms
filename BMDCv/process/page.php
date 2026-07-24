<?php
require '../system/config.php';

extract($_POST);

if (isset($pageUrl)) {
    if ($pageUrl == 'index') {
        require_once '../pages/home-page.php';
    }
    if ($pageUrl == 'resume') {
        require_once '../pages/resume-page.php';
    }
    if ($pageUrl == 'portfolio') {
        require_once '../pages/portfolio-page.php';
    }
    if ($pageUrl == 'detail') {
        require_once '../pages/detail-page.php';
    }
    if ($pageUrl == 'blog') {
        require_once '../pages/blog-page.php';
    }
    if ($pageUrl == 'contact') {
        require_once '../pages/contact-page.php';
    }
    if ($pageUrl == 'content') {
        require_once '../pages/content-page.php';
    }
    if ($pageUrl == 'login') {
        require_once '../pages/login-page.php';
    }
}
