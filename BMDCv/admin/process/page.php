<?php
require '../../system/config.php';

extract($_POST);

if (isset($pageUrl)) {
    if ($pageUrl == 'index') {
        require_once '../pages/home-page.php';
    }
    if ($pageUrl == 'portfolio') {
        require_once '../pages/portfolio-page.php';
    }
    if ($pageUrl == 'detail') {
        require_once '../../pages/detail-page.php';
    }
    if ($pageUrl == 'blog') {
        require_once '../pages/blog-page.php';
    }
    if ($pageUrl == 'content') {
        require_once '../../pages/content-page.php';
    }
    if ($pageUrl == 'category') {
        require_once '../pages/category-page.php';
    }
    if ($pageUrl == 'comment') {
        require_once '../pages/comment-page.php';
    }
    if ($pageUrl == 'message') {
        require_once '../pages/message-page.php';
    }
    if ($pageUrl == 'setting') {
        require_once '../pages/setting-page.php';
    }
    if ($pageUrl == 'profile') {
        require_once '../pages/profile-page.php';
    }
    if ($pageUrl == 'add-project') {
        require_once '../pages/add-project-page.php';
    }
    if ($pageUrl == 'edit-project') {
        require_once '../pages/edit-project-page.php';
    }
    if ($pageUrl == 'add-blog') {
        require_once '../pages/add-blog-page.php';
    }
    if ($pageUrl == 'edit-blog') {
        require_once '../pages/edit-blog-page.php';
    }
    if ($pageUrl == 'add-category') {
        require_once '../pages/add-category-page.php';
    }
    if ($pageUrl == 'edit-category') {
        require_once '../pages/edit-category-page.php';
    }
    if ($pageUrl == 'logout') {
        require_once '../pages/logout.php';
    }
}
