<?php
require '../system/config.php';

// Remember Me
if (!isset($_SESSION['login'])) {
    if (!empty($_COOKIE['rememberMe'])) {
        $uname = $_COOKIE['rememberMe'];
        $check = $db->prepare('SELECT * FROM website_admin WHERE ad_session=?');
        $check->execute(array($uname));
        $checkLogin = $check->fetch(PDO::FETCH_ASSOC);
        $_SESSION['login'] = true;
        $_SESSION['loginSession'] = $checkLogin['ad_session'];
    }
}

if (isset($_SESSION['loginSession'])) {
    $check = $db->prepare('SELECT * FROM website_admin WHERE ad_session=?');
    $check->execute(array($_SESSION['loginSession']));
    $checkLogin = $check->fetch(PDO::FETCH_ASSOC);
    if (!$check->rowCount() > 0) {
        header('Location:' . $websiteUrl . '/logout');
    }
} else {
    header('Location:' . $websiteUrl . '/login');
}

// Page Controll
if (isset($_GET['post_url'])) {
    if (isset($_GET['post_url'])) {
        $post = $db->prepare('SELECT * FROM blogs WHERE blog_url=?');
        $post->execute(array($_GET['post_url']));
        $postGet = $post->fetch(PDO::FETCH_ASSOC);
        if ($post->rowCount() > 0) {
            $pageTitle = $postGet['blog_title'];
        } else {
            $pageTitle = 'Not Found This Page';
        }
    } else {
        $pageTitle = 'Admin Panel';
    }
} else {
    if (isset($_GET['project_url'])) {
        $post = $db->prepare('SELECT * FROM projects WHERE project_url=?');
        $post->execute(array($_GET['project_url']));
        $postGet = $post->fetch(PDO::FETCH_ASSOC);
        if ($post->rowCount() > 0) {
            $pageTitle = $postGet['project_title'];
        } else {
            $pageTitle = 'Not Found This Page';
        }
    } else {
        if (isset($_GET['page_url'])) {
            $pageUrl = $_GET['page_url'];
            if ($pageUrl == 'home') {
                $pageTitle = 'Home';
            } else
            if ($pageUrl == 'portfolio') {
                $pageTitle = 'Portfolio';
            } else
            if ($pageUrl == 'blog') {
                $pageTitle = 'Blog';
            } else
            if ($pageUrl == 'category') {
                $pageTitle = 'Category';
            } else
            if ($pageUrl == 'comment') {
                $pageTitle = 'Comment';
            } else
            if ($pageUrl == 'message') {
                $pageTitle = 'Message';
            } else
            if ($pageUrl == 'setting') {
                $pageTitle = 'Setting';
            } else
            if ($pageUrl == 'profile') {
                $pageTitle = 'Profile';
            } else
            if ($pageUrl == 'edit-category') {
                $pageTitle = 'Edit Category';
            } else
            if ($pageUrl == 'edit-blog') {
                $pageTitle = 'Edit Blog';
            } else
            if ($pageUrl == 'edit-project') {
                $pageTitle = 'Edit Project';
            } else 
            if ($pageUrl == 'add-category') {
                $pageTitle = 'Add Category';
            } else
            if ($pageUrl == 'add-blog') {
                $pageTitle = 'Add Blog';
            } else
            if ($pageUrl == 'add-project') {
                $pageTitle = 'Add Project';
            } else
            if ($pageUrl == 'logout') {
                $pageTitle = 'Logout';
            } else {
                $pageTitle = 'Not Found This Page';
            }
        } else {
            $pageTitle = 'Admin Panel';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle . ' - ' . $websiteName ?></title>
    <link id="website-icon" rel="icon" type="image/x-icon" href="<?php echo $websiteUrl . '/image/' . $websiteIcon ?>">
    <link rel="stylesheet" href="<?php echo $websiteUrl ?>/notif/js-snackbar.css">
    <script src="<?php echo $websiteUrl ?>/notif/js-snackbar.js"></script>
    <script src="<?php echo $websiteUrl ?>/jquery.js"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/36.0.1/decoupled-document/ckeditor.js"></script>
    <style>
        :root {
            --theme-color: <?php echo $ConfigGet['ws_theme'] ?>;
            --theme-text-color: <?php echo $ConfigGet['ws_theme_text'] ?>;
        }

        #bg {
            background: url(<?php echo $websiteUrl . '/image/' . $websiteBackground ?>) center center no-repeat;
        }

        <?php require '../style.css' ?><?php require 'admin-style.css' ?>
    </style>
</head>

<body>
    <div class="container" id='content'>

        <!-- Header -->
        <?php require '../pages/header.php'; ?>

        <!-- Main Container -->
        <div class="main-container">

            <!-- Navbar -->
            <div class="navbar">
                <div class="web-name">
                    <img height="35px" src="<?php echo $websiteUrl . '/image/' . $websiteIcon ?>" alt="">
                    <span><?php echo $adminGet['ad_name'] ?></span>
                </div>

                <div class="resp-nav-box">
                    <div class="left"></div>
                    <button class="menu-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 30 21">
                            <g id="Icon_feather-menu" data-name="Icon feather-menu" transform="translate(-3 -7.5)">
                                <path id="Path_7" data-name="Path 7" d="M4.5,18h27" class="svg-theme-stroke" stroke-linecap="round" stroke-linejoin="round" stroke-width="3"></path>
                                <path id="Path_8" data-name="Path 8" d="M4.5,9h27" class="svg-theme-stroke" stroke-linecap="round" stroke-linejoin="round" stroke-width="3"></path>
                                <path id="Path_9" data-name="Path 9" d="M4.5,27h27" class="svg-theme-stroke" stroke-linecap="round" stroke-linejoin="round" stroke-width="3"></path>
                            </g>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Content -->
            <div class="content">
                <!-- Page Content -->
                <div class="page-content">
                    <?php
                    if (isset($_GET['post_url'])) {
                        $pageUrl = $_GET['page_url'];
                        if ($pageUrl == 'edit-blog') {
                            require_once 'pages/edit-blog-page.php';
                        }
                    } else {
                        if (isset($_GET['project_url'])) {
                            $pageUrl = $_GET['page_url'];
                            if ($pageUrl == 'edit-project') {
                                require_once 'pages/edit-project-page.php';
                            }
                        } else {
                            if (isset($_GET['category_url'])) {
                                $pageUrl = $_GET['page_url'];
                                if ($pageUrl == 'edit-category') {
                                    require_once 'pages/edit-category-page.php';
                                }
                            } else {
                                if (isset($_GET['page_url'])) {
                                    $pageUrl = $_GET['page_url'];
                                    if ($pageUrl == 'home') {
                                        $checkIcon = 'home';
                                        require_once 'pages/home-page.php';
                                    } else
                                if ($pageUrl == 'portfolio') {
                                        $checkIcon = 'portfolio';
                                        require_once 'pages/portfolio-page.php';
                                    } else
                                if ($pageUrl == 'blog') {
                                        $checkIcon = 'blog';
                                        require_once 'pages/blog-page.php';
                                    } else
                                if ($pageUrl == 'category') {
                                        $checkIcon = 'category';
                                        require_once 'pages/category-page.php';
                                    } else
                                if ($pageUrl == 'comment') {
                                        $checkIcon = 'comment';
                                        require_once 'pages/comment-page.php';
                                    } else
                                if ($pageUrl == 'message') {
                                        $checkIcon = 'message';
                                        require_once 'pages/message-page.php';
                                    } else
                                if ($pageUrl == 'setting') {
                                        $checkIcon = 'setting';
                                        require_once 'pages/setting-page.php';
                                    } else
                                if ($pageUrl == 'profile') {
                                        $checkIcon = 'profile';
                                        require_once 'pages/profile-page.php';
                                    } else
                                if ($pageUrl == 'add-blog') {
                                        $checkIcon = 'blog';
                                        require_once 'pages/add-blog-page.php';
                                    } else
                                if ($pageUrl == 'add-project') {
                                        $checkIcon = 'portfolio';
                                        require_once 'pages/add-project-page.php';
                                    } else
                                if ($pageUrl == 'add-category') {
                                        $checkIcon = 'category';
                                        require_once 'pages/add-category-page.php';
                                    } else 
                                    if ($pageUrl == 'logout') {
                                        $checkIcon = 'logout';
                                        require_once 'pages/logout.php';
                                    } else {
                                        $checkIcon = '';
                                        require_once 'pages/404.php';
                                    }
                                } else {
                                    $checkIcon = 'home';
                                    require_once 'pages/home-page.php';
                                }
                            }
                        }
                    }
                    ?>
                </div>
                
               <!-- Responsive Sidebar -->
                <div class="resp-sidebar sidebar">
                    <div class="top">
                        <!-- Profile -->
                        <div class="sb-pr-box">
                            <div class="image">
                                <img src="<?php echo $websiteUrl . '/image/' . $adminGet['ad_image'] ?>" alt="<?php echo $adminGet['ad_name'] ?>">
                            </div>
                            <div class="name"><?php echo $adminGet['ad_name'] ?></div>
                            <div class="job"><?php echo $adminGet['ad_job'] ?></div>
                            <div class="dr-btn-box">
                                <button class="dark-mode-btn btn dark-content" id="theme-toggle" title="Gece/ Gündüz Modu">Dark Mode</button>
                                <?php if (isset($_SESSION['login'])) { ?>
                                    <a href="<?php echo $websiteUrl ?>" class="wesbsite-btn btn">Website</a>
                                    <a href="<?php echo $adminUrl ?>/logout" class="logout-btn btn">Logout</a>
                                <?php } else { ?>
                                    <a href="<?php echo $websiteUrl ?>/login" class="login-btn btn">Login</a>
                                <?php } ?>
                            </div>

                        </div>
                        <!-- Navigation Btn List -->
                        <div class="nav">
                            <div class="nav">
                                <a href="<?php echo $adminUrl ?>/index" class="item home-page-btn page-btn <?php if ($checkIcon == 'home') {
                                                                                                    echo 'selected-page';
                                                                                                } ?>" data-name='index' title='Home'>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="fill-svg" width="25" height="25" viewBox="0 0 40.503 31.496">
                                        <path id="Icon_awesome-home" data-name="Icon awesome-home" d="M19.714,10.425,6.75,21.1V32.625A1.125,1.125,0,0,0,7.875,33.75l7.879-.02A1.125,1.125,0,0,0,16.874,32.6v-6.73A1.125,1.125,0,0,1,18,24.75h4.5a1.125,1.125,0,0,1,1.125,1.125V32.6a1.125,1.125,0,0,0,1.125,1.129l7.876.022a1.125,1.125,0,0,0,1.125-1.125V21.094L20.789,10.425A.857.857,0,0,0,19.714,10.425Zm20.477,7.257-5.878-4.845V3.1a.844.844,0,0,0-.844-.844H29.531a.844.844,0,0,0-.844.844V8.2l-6.3-5.179a3.375,3.375,0,0,0-4.289,0L.305,17.681A.844.844,0,0,0,.193,18.87l1.793,2.18a.844.844,0,0,0,1.189.115L19.714,7.542a.857.857,0,0,1,1.076,0l16.54,13.622a.844.844,0,0,0,1.188-.112l1.793-2.18a.844.844,0,0,0-.12-1.19Z" transform="translate(0.001 -2.254)" />
                                    </svg>
                                    <span class='name'>Home</span>
                                </a>
                                <a href="<?php echo $adminUrl ?>/portfolio" class="item portfolio-page-btn page-btn <?php if ($checkIcon == 'portfolio') {
                                                                                                        echo 'selected-page';
                                                                                                    } ?>" id="portfolio-btn" data-name='portfolio' title='Portfolio'>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="fill-svg" width="25" height="25" viewBox="0 0 40.5 27">
                                        <path id="Icon_awesome-folder-open" data-name="Icon awesome-folder-open" d="M40.268,20.538l-5.092,8.73A4.5,4.5,0,0,1,31.288,31.5H3.166a1.688,1.688,0,0,1-1.458-2.538L6.8,20.233A4.5,4.5,0,0,1,10.688,18H38.81a1.687,1.687,0,0,1,1.458,2.538ZM10.688,15.75H33.75V12.375A3.375,3.375,0,0,0,30.375,9H19.125l-4.5-4.5H3.375A3.375,3.375,0,0,0,0,7.875v19.55L4.857,19.1A6.773,6.773,0,0,1,10.688,15.75Z" transform="translate(0 -4.5)" />
                                    </svg>
                                    <span class='name'>Portfolio</span>
                                </a>
                                <a href="<?php echo $adminUrl ?>/blog" class="item blog-page-btn page-btn <?php if ($checkIcon == 'blog') {
                                                                                                echo 'selected-page';
                                                                                            } ?>" id="blog-btn" data-name='blog' title='Blog'>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="fill-svg" width="25" height="25" viewBox="0 0 30 30">
                                        <path id="Icon_material-library-books" data-name="Icon material-library-books" d="M6,9H3V30a3.009,3.009,0,0,0,3,3H27V30H6ZM30,3H12A3.009,3.009,0,0,0,9,6V24a3.009,3.009,0,0,0,3,3H30a3.009,3.009,0,0,0,3-3V6A3.009,3.009,0,0,0,30,3ZM28.5,16.5h-15v-3h15Zm-6,6h-9v-3h9Zm6-12h-15v-3h15Z" transform="translate(-3 -3)" />
                                    </svg>
                                    <span class='name'>Blog</span>
                                </a>
                                <a href="<?php echo $adminUrl ?>/category" class="item category-page-btn page-btn <?php if ($checkIcon == 'category') {
                                                                                                    echo 'selected-page';
                                                                                                } ?>" id="category-btn" data-name='category' title='Category'>
                                    <svg xmlns="http://www.w3.org/2000/svg" class="fill-svg" width="25" height="25" viewBox="0 0 36 29.25">
                                        <path id="Icon_awesome-list-ul" data-name="Icon awesome-list-ul" d="M3.375,3.375A3.375,3.375,0,1,0,6.75,6.75,3.375,3.375,0,0,0,3.375,3.375Zm0,11.25A3.375,3.375,0,1,0,6.75,18a3.375,3.375,0,0,0-3.375-3.375Zm0,11.25A3.375,3.375,0,1,0,6.75,29.25a3.375,3.375,0,0,0-3.375-3.375ZM34.875,27h-22.5a1.125,1.125,0,0,0-1.125,1.125v2.25A1.125,1.125,0,0,0,12.375,31.5h22.5A1.125,1.125,0,0,0,36,30.375v-2.25A1.125,1.125,0,0,0,34.875,27Zm0-22.5h-22.5A1.125,1.125,0,0,0,11.25,5.625v2.25A1.125,1.125,0,0,0,12.375,9h22.5A1.125,1.125,0,0,0,36,7.875V5.625A1.125,1.125,0,0,0,34.875,4.5Zm0,11.25h-22.5a1.125,1.125,0,0,0-1.125,1.125v2.25a1.125,1.125,0,0,0,1.125,1.125h22.5A1.125,1.125,0,0,0,36,19.125v-2.25A1.125,1.125,0,0,0,34.875,15.75Z" transform="translate(0 -3.375)"></path>
                                    </svg>
                                    <span class='name'>Category</span>
                                </a>
                                <a href="<?php echo $adminUrl ?>/comment" class="item comment-page-btn page-btn <?php if ($checkIcon == 'comment') {
                                                                                                    echo 'selected-page';
                                                                                                } ?>" data-name='comment' title="Comments">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="stroke-svg" width="25" height="25" viewBox="0 0 30 30">
                                        <path id="Icon_feather-message-square" data-name="Icon feather-message-square" d="M31.5,22.5a3,3,0,0,1-3,3h-18l-6,6V7.5a3,3,0,0,1,3-3h21a3,3,0,0,1,3,3Z" transform="translate(-3 -3)" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" />
                                    </svg>
                                    <span class='name'>Comment</span>
                                </a>
                                <a href="<?php echo $adminUrl ?>/message" class="item message-page-btn page-btn <?php if ($checkIcon == 'message') {
                                                                                                    echo 'selected-page';
                                                                                                } ?>" data-name='message' title="Messages">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="stroke-svg" width="25" height="25" viewBox="0 0 34.178 27">
                                        <g id="Icon_feather-mail" data-name="Icon feather-mail" transform="translate(-0.911 -4.5)">
                                            <path id="Path_3" data-name="Path 3" d="M6,6H30a3.009,3.009,0,0,1,3,3V27a3.009,3.009,0,0,1-3,3H6a3.009,3.009,0,0,1-3-3V9A3.009,3.009,0,0,1,6,6Z" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" />
                                            <path id="Path_4" data-name="Path 4" d="M33,9,18,19.5,3,9" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" />
                                        </g>
                                    </svg>
                                    <span class='name'>Message</span>
                                </a>
                                <a href="<?php echo $adminUrl ?>/setting" class="item setting-page-btn page-btn <?php if ($checkIcon == 'setting') {
                                                                                                    echo 'selected-page';
                                                                                                } ?>" data-name='setting' title="Settings">
                                    <svg id="Icon_feather-settings" class="stroke-svg" data-name="Icon feather-settings" xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 36 36">
                                        <path id="Path_10" data-name="Path 10" d="M22.5,18A4.5,4.5,0,1,1,18,13.5,4.5,4.5,0,0,1,22.5,18Z" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" />
                                        <path id="Path_11" data-name="Path 11" d="M29.1,22.5a2.475,2.475,0,0,0,.495,2.73l.09.09a3,3,0,1,1-4.245,4.245l-.09-.09a2.5,2.5,0,0,0-4.23,1.77V31.5a3,3,0,1,1-6,0v-.135A2.475,2.475,0,0,0,13.5,29.1a2.475,2.475,0,0,0-2.73.495l-.09.09A3,3,0,1,1,6.435,25.44l.09-.09a2.5,2.5,0,0,0-1.77-4.23H4.5a3,3,0,1,1,0-6h.135A2.475,2.475,0,0,0,6.9,13.5a2.475,2.475,0,0,0-.5-2.73l-.09-.09A3,3,0,1,1,10.56,6.435l.09.09a2.475,2.475,0,0,0,2.73.495h.12A2.475,2.475,0,0,0,15,4.755V4.5a3,3,0,0,1,6,0v.135a2.5,2.5,0,0,0,4.23,1.77l.09-.09a3,3,0,1,1,4.245,4.245l-.09.09a2.475,2.475,0,0,0-.5,2.73v.12A2.475,2.475,0,0,0,31.245,15H31.5a3,3,0,0,1,0,6h-.135A2.475,2.475,0,0,0,29.1,22.5Z" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" />
                                    </svg>
                                    <span class='name'>Settings</span>
                                </a>
                                <a href="<?php echo $adminUrl ?>/profile" class="item profile-page-btn page-btn <?php if ($checkIcon == 'profile') {
                                                                                                    echo 'selected-page';
                                                                                                } ?>" data-name='profile' title="Profle">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="fill-svg" width="25" height="25" viewBox="0 0 34.875 34.875">
                                        <path id="Icon_awesome-user-circle" data-name="Icon awesome-user-circle" d="M17.438.563A17.438,17.438,0,1,0,34.875,18,17.434,17.434,0,0,0,17.438.563Zm0,6.75A6.188,6.188,0,1,1,11.25,13.5,6.188,6.188,0,0,1,17.438,7.313Zm0,24.188a13.474,13.474,0,0,1-10.3-4.8,7.839,7.839,0,0,1,6.926-4.2,1.72,1.72,0,0,1,.5.077,9.309,9.309,0,0,0,2.876.485,9.274,9.274,0,0,0,2.876-.485,1.72,1.72,0,0,1,.5-.077,7.839,7.839,0,0,1,6.926,4.2A13.474,13.474,0,0,1,17.438,31.5Z" transform="translate(0 -0.563)" />
                                    </svg>
                                    <span class='name'>Profile</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="bottom">
                        <!-- Socail List -->
                        <div class="rp-social-list">
                            <?php
                            $social = $db->prepare('SELECT * FROM website_social WHERE social_status=?');
                            $social->execute(array(1));
                            $socialGet = $social->fetchAll(PDO::FETCH_ASSOC);
                            if ($social->rowCount() > 0) {
                                foreach ($socialGet as $row) {
                            ?>
                                    <a href="<?php echo $row['social_url']; ?>" title="<?php echo $row['social_name'] ?>">
                                        <div class="item">
                                            <img src="<?php echo $websiteUrl . '/svg-gallery/white-svg/' . $row['social_logo']; ?>" alt="<?php echo $row['social_name'] ?>">
                                        </div>
                                    </a>
                            <?php  }
                            } ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Loading Animation -->
            <div class="overlay">
                <div class="wrapper">
                    <div class="box"></div>
                    <div class="box"></div>
                    <div class="box"></div>
                    <div class="box"></div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="sidebar">
            <div class="nav">
                <a href="<?php echo $adminUrl ?>/index" class="item home-page-btn page-btn <?php if ($checkIcon == 'home') {
                                                                                    echo 'selected-page';
                                                                                } ?>" data-name='index' title='Home'>
                    <svg xmlns="http://www.w3.org/2000/svg" class="fill-svg" width="25" height="25" viewBox="0 0 40.503 31.496">
                        <path id="Icon_awesome-home" data-name="Icon awesome-home" d="M19.714,10.425,6.75,21.1V32.625A1.125,1.125,0,0,0,7.875,33.75l7.879-.02A1.125,1.125,0,0,0,16.874,32.6v-6.73A1.125,1.125,0,0,1,18,24.75h4.5a1.125,1.125,0,0,1,1.125,1.125V32.6a1.125,1.125,0,0,0,1.125,1.129l7.876.022a1.125,1.125,0,0,0,1.125-1.125V21.094L20.789,10.425A.857.857,0,0,0,19.714,10.425Zm20.477,7.257-5.878-4.845V3.1a.844.844,0,0,0-.844-.844H29.531a.844.844,0,0,0-.844.844V8.2l-6.3-5.179a3.375,3.375,0,0,0-4.289,0L.305,17.681A.844.844,0,0,0,.193,18.87l1.793,2.18a.844.844,0,0,0,1.189.115L19.714,7.542a.857.857,0,0,1,1.076,0l16.54,13.622a.844.844,0,0,0,1.188-.112l1.793-2.18a.844.844,0,0,0-.12-1.19Z" transform="translate(0.001 -2.254)" />
                    </svg>
                </a>
                <a href="<?php echo $adminUrl ?>/portfolio" class="item portfolio-page-btn page-btn <?php if ($checkIcon == 'portfolio') {
                                                                                        echo 'selected-page';
                                                                                    } ?>" id="portfolio-btn" data-name='portfolio' title='Portfolio'>
                    <svg xmlns="http://www.w3.org/2000/svg" class="fill-svg" width="25" height="25" viewBox="0 0 40.5 27">
                        <path id="Icon_awesome-folder-open" data-name="Icon awesome-folder-open" d="M40.268,20.538l-5.092,8.73A4.5,4.5,0,0,1,31.288,31.5H3.166a1.688,1.688,0,0,1-1.458-2.538L6.8,20.233A4.5,4.5,0,0,1,10.688,18H38.81a1.687,1.687,0,0,1,1.458,2.538ZM10.688,15.75H33.75V12.375A3.375,3.375,0,0,0,30.375,9H19.125l-4.5-4.5H3.375A3.375,3.375,0,0,0,0,7.875v19.55L4.857,19.1A6.773,6.773,0,0,1,10.688,15.75Z" transform="translate(0 -4.5)" />
                    </svg>
                </a>
                <a href="<?php echo $adminUrl ?>/blog" class="item blog-page-btn page-btn <?php if ($checkIcon == 'blog') {
                                                                                echo 'selected-page';
                                                                            } ?>" id="blog-btn" data-name='blog' title='Blog'>
                    <svg xmlns="http://www.w3.org/2000/svg" class="fill-svg" width="25" height="25" viewBox="0 0 30 30">
                        <path id="Icon_material-library-books" data-name="Icon material-library-books" d="M6,9H3V30a3.009,3.009,0,0,0,3,3H27V30H6ZM30,3H12A3.009,3.009,0,0,0,9,6V24a3.009,3.009,0,0,0,3,3H30a3.009,3.009,0,0,0,3-3V6A3.009,3.009,0,0,0,30,3ZM28.5,16.5h-15v-3h15Zm-6,6h-9v-3h9Zm6-12h-15v-3h15Z" transform="translate(-3 -3)" />
                    </svg>
                </a>
                <a href="<?php echo $adminUrl ?>/category" class="item category-page-btn page-btn <?php if ($checkIcon == 'category') {
                                                                                    echo 'selected-page';
                                                                                } ?>" id="category-btn" data-name='category' title='Category'>
                    <svg xmlns="http://www.w3.org/2000/svg" class="fill-svg" width="25" height="25" viewBox="0 0 36 29.25">
                        <path id="Icon_awesome-list-ul" data-name="Icon awesome-list-ul" d="M3.375,3.375A3.375,3.375,0,1,0,6.75,6.75,3.375,3.375,0,0,0,3.375,3.375Zm0,11.25A3.375,3.375,0,1,0,6.75,18a3.375,3.375,0,0,0-3.375-3.375Zm0,11.25A3.375,3.375,0,1,0,6.75,29.25a3.375,3.375,0,0,0-3.375-3.375ZM34.875,27h-22.5a1.125,1.125,0,0,0-1.125,1.125v2.25A1.125,1.125,0,0,0,12.375,31.5h22.5A1.125,1.125,0,0,0,36,30.375v-2.25A1.125,1.125,0,0,0,34.875,27Zm0-22.5h-22.5A1.125,1.125,0,0,0,11.25,5.625v2.25A1.125,1.125,0,0,0,12.375,9h22.5A1.125,1.125,0,0,0,36,7.875V5.625A1.125,1.125,0,0,0,34.875,4.5Zm0,11.25h-22.5a1.125,1.125,0,0,0-1.125,1.125v2.25a1.125,1.125,0,0,0,1.125,1.125h22.5A1.125,1.125,0,0,0,36,19.125v-2.25A1.125,1.125,0,0,0,34.875,15.75Z" transform="translate(0 -3.375)"></path>
                    </svg>
                </a>
                <a href="<?php echo $adminUrl ?>/comment" class="item comment-page-btn page-btn <?php if ($checkIcon == 'comment') {
                                                                                    echo 'selected-page';
                                                                                } ?>" data-name='comment' title="Comments">
                    <svg xmlns="http://www.w3.org/2000/svg" class="stroke-svg" width="25" height="25" viewBox="0 0 30 30">
                        <path id="Icon_feather-message-square" data-name="Icon feather-message-square" d="M31.5,22.5a3,3,0,0,1-3,3h-18l-6,6V7.5a3,3,0,0,1,3-3h21a3,3,0,0,1,3,3Z" transform="translate(-3 -3)" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" />
                    </svg>
                </a>
                <a href="<?php echo $adminUrl ?>/message" class="item message-page-btn page-btn <?php if ($checkIcon == 'message') {
                                                                                    echo 'selected-page';
                                                                                } ?>" data-name='message' title="Messages">
                    <svg xmlns="http://www.w3.org/2000/svg" class="stroke-svg" width="25" height="25" viewBox="0 0 34.178 27">
                        <g id="Icon_feather-mail" data-name="Icon feather-mail" transform="translate(-0.911 -4.5)">
                            <path id="Path_3" data-name="Path 3" d="M6,6H30a3.009,3.009,0,0,1,3,3V27a3.009,3.009,0,0,1-3,3H6a3.009,3.009,0,0,1-3-3V9A3.009,3.009,0,0,1,6,6Z" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" />
                            <path id="Path_4" data-name="Path 4" d="M33,9,18,19.5,3,9" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" />
                        </g>
                    </svg>
                </a>
                <a href="<?php echo $adminUrl ?>/setting" class="item setting-page-btn page-btn <?php if ($checkIcon == 'setting') {
                                                                                    echo 'selected-page';
                                                                                } ?>" data-name='setting' title="Settings">
                    <svg id="Icon_feather-settings" class="stroke-svg" data-name="Icon feather-settings" xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 36 36">
                        <path id="Path_10" data-name="Path 10" d="M22.5,18A4.5,4.5,0,1,1,18,13.5,4.5,4.5,0,0,1,22.5,18Z" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" />
                        <path id="Path_11" data-name="Path 11" d="M29.1,22.5a2.475,2.475,0,0,0,.495,2.73l.09.09a3,3,0,1,1-4.245,4.245l-.09-.09a2.5,2.5,0,0,0-4.23,1.77V31.5a3,3,0,1,1-6,0v-.135A2.475,2.475,0,0,0,13.5,29.1a2.475,2.475,0,0,0-2.73.495l-.09.09A3,3,0,1,1,6.435,25.44l.09-.09a2.5,2.5,0,0,0-1.77-4.23H4.5a3,3,0,1,1,0-6h.135A2.475,2.475,0,0,0,6.9,13.5a2.475,2.475,0,0,0-.5-2.73l-.09-.09A3,3,0,1,1,10.56,6.435l.09.09a2.475,2.475,0,0,0,2.73.495h.12A2.475,2.475,0,0,0,15,4.755V4.5a3,3,0,0,1,6,0v.135a2.5,2.5,0,0,0,4.23,1.77l.09-.09a3,3,0,1,1,4.245,4.245l-.09.09a2.475,2.475,0,0,0-.5,2.73v.12A2.475,2.475,0,0,0,31.245,15H31.5a3,3,0,0,1,0,6h-.135A2.475,2.475,0,0,0,29.1,22.5Z" fill="none" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" />
                    </svg>
                </a>
                <a href="<?php echo $adminUrl ?>/profile" class="item profile-page-btn page-btn <?php if ($checkIcon == 'profile') {
                                                                                    echo 'selected-page';
                                                                                } ?>" data-name='profile' title="Profle">
                    <svg xmlns="http://www.w3.org/2000/svg" class="fill-svg" width="25" height="25" viewBox="0 0 34.875 34.875">
                        <path id="Icon_awesome-user-circle" data-name="Icon awesome-user-circle" d="M17.438.563A17.438,17.438,0,1,0,34.875,18,17.434,17.434,0,0,0,17.438.563Zm0,6.75A6.188,6.188,0,1,1,11.25,13.5,6.188,6.188,0,0,1,17.438,7.313Zm0,24.188a13.474,13.474,0,0,1-10.3-4.8,7.839,7.839,0,0,1,6.926-4.2,1.72,1.72,0,0,1,.5.077,9.309,9.309,0,0,0,2.876.485,9.274,9.274,0,0,0,2.876-.485,1.72,1.72,0,0,1,.5-.077,7.839,7.839,0,0,1,6.926,4.2A13.474,13.474,0,0,1,17.438,31.5Z" transform="translate(0 -0.563)" />
                    </svg>
                </a>
            </div>

            <div class="bottom">
                <div class="profile-box">
                    <div class="pr-btn-list">
                        <?php if (isset($_SESSION['login'])) { ?>
                            <a href="<?php echo $websiteUrl ?>" class="wesbsite-btn btn">Website</a>
                            <a href="<?php echo $adminUrl ?>/logout" class="logout-btn btn">Logout</a>
                        <?php } else { ?>
                            <a href="<?php echo $websiteUrl ?>/login" class="login-btn btn">Login</a>
                        <?php } ?>
                    </div>
                    <button class="pr-st-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" class="fill-svg" width="25" height="25" viewBox="0 0 31.5 36">
                            <path id="Icon_awesome-user-tie" data-name="Icon awesome-user-tie" d="M15.75,18a9,9,0,1,0-9-9A9,9,0,0,0,15.75,18Zm6.736,2.292L19.125,33.75l-2.25-9.562,2.25-3.937h-6.75l2.25,3.938-2.25,9.563L9.014,20.292A9.434,9.434,0,0,0,0,29.7v2.925A3.376,3.376,0,0,0,3.375,36h24.75A3.376,3.376,0,0,0,31.5,32.625V29.7a9.434,9.434,0,0,0-9.014-9.408Z" />
                        </svg>
                    </button>
                </div>
                <button class="dark-mode-btn" title="Gece/ Gündüz Modu">
                    <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 29.943 29.944">
                        <path id="Icon_awesome-moon" data-name="Icon feather-moon" d="M31.5,19.185A13.5,13.5,0,1,1,16.815,4.5,10.5,10.5,0,0,0,31.5,19.185Z" transform="translate(-3.057 -3)" fill="none" stroke="#000" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" />
                    </svg>

                    <!-- Dark Mode Function -->
                    <script>
                        var toggle = document.getElementById("theme-toggle");
                        var storedTheme = localStorage.getItem('theme') || (window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light");
                        if (storedTheme) {
                            document.documentElement.setAttribute('data-theme', storedTheme)
                            $('.dark-mode-btn').on('click', function() {
                                $('.pr-btn-show').removeClass('pr-btn-show');
                                var currentTheme = document.documentElement.getAttribute("data-theme");
                                var targetTheme = "light";
                                var targetText = 'Dark Mode';
                                if (currentTheme == "light") {
                                    targetTheme = "dark";
                                    var targetText = 'Light Mode';
                                }
                                document.documentElement.setAttribute('data-theme', targetTheme)
                                localStorage.setItem('theme', targetTheme);
                                $('.dark-content').text(targetText)
                            });
                        }

                        var currentTheme = $('html').attr('data-theme');
                        if (currentTheme == "light") {
                            var targetText = 'Dark Mode';
                        } else {
                            var targetText = 'Light Mode';
                        }
                        $('.dark-content').text(targetText);
                    </script>
                </button>
            </div>
        </div>

    </div>

    <!-- Backgroun Image -->
    <div id="bg"></div>

    <script>
        // Sidebar Show 
        $('.pr-st-btn').on('click', function() {
            $('.pr-btn-list').toggleClass('pr-btn-show');
        })

        // Change Page URL & Title
        $('body').on('click', '.page-btn', function(e) {
            e.preventDefault()
            $('.selected-page').removeClass('selected-page');
            $(this).addClass('selected-page');
            var pageUrl = $(this).attr('href');
            var pageTitle = $(this).attr('title');
            window.history.pushState('page2', pageTitle, pageUrl);
            $(document).prop('title', pageTitle + ' - ' + '<?php echo $websiteName ?>');
            return false;
        });

        function getUrlVars() {
            var vars = [],
                hash;
            var hashes = window.location.href.slice(window.location.href.indexOf('?') + 1).split('&');
            for (var i = 0; i < hashes.length; i++) {
                hash = hashes[i].split('=');
                vars.push(hash[0]);
                vars[hash[0]] = hash[1];
            }
            return vars;
        }

        window.onpopstate = function() {
            $('.pr-btn-show').removeClass('pr-btn-show');
            $(".overlay").fadeIn(5);
            var getUrl = document.location.pathname;
            arr = getUrl.split('/');
            if (arr[arr.length - 1] !== '') {
                pageUrl = arr[arr.length - 1];
            } else {
                pageUrl = 'index';
            }
            var categoryUrl = getUrlVars()['category_url'];
            var postUrl = getUrlVars()['post_url'];
            var projectUrl = getUrlVars()['project_url'];
            $.ajax({
                type: "post",
                url: "<?php echo $adminUrl ?>/process/page.php",
                data: {
                    pageUrl,
                    categoryUrl,
                    postUrl,
                    projectUrl
                },
                success: function(result) {
                    setTimeout(
                        function() {
                            $('.page-content').html(result)
                        }, 100);
                    $('.sidebar-show').removeClass('sidebar-show')
                    $(".overlay").fadeOut(1000);
                }
            });
        };

        $('body').on('click', '.page-btn', function(e) {
            e.preventDefault()
            $('.pr-btn-show').removeClass('pr-btn-show');
            $(".overlay").fadeIn(5);
            var pageUrl = $(this).attr('data-name');
            var categoryUrl = getUrlVars()['category_url'];
            var postUrl = getUrlVars()['post_url'];
            var projectUrl = getUrlVars()['project_url'];
            $.ajax({
                type: "post",
                url: "<?php echo $adminUrl ?>/process/page.php",
                data: {
                    pageUrl,
                    categoryUrl,
                    postUrl,
                    projectUrl
                },
                success: function(result) {
                    setTimeout(
                        function() {
                            $('.page-content').html(result)
                            $('.content').scrollTop(0);
                        }, 100);
                    $('.sidebar-show').removeClass('sidebar-show')
                    $(".overlay").fadeOut(1000);
                }
            });
        });

        var maxMove = 10;
        var d = $(window);
        var bg = $("#bg");
        bg.width(d.width() + maxMove * 2).height(d.height() + maxMove * 2).css('top', '-' + maxMove + 'px').css('left', '-' + maxMove + 'px');
        $(window).mouseleave(function() {
            bg.css('transform', 'matrix(1, 0, 0, 1, 0, 0)');
        });

        $(document).mousemove(function(event) {
            var xPos = event.pageX;
            var yPos = event.pageY;
            var w = d.width();
            var h = d.height();
            var xShift = ((w / 2 - xPos) / w * 2) * maxMove;
            var yShift = ((h / 2 - yPos) / h * 2) * maxMove;
            $("#log").text(xShift);
            bg.css('transform', 'matrix(1, 0, 0, 1, ' + xShift + ', ' + yShift + ')');
        });

        $(window).resize(function() {
            $('.pr-btn-show').removeClass('pr-btn-show');
            $("body").each(function(i, item) {
                item = $(item);
                screenWidth = item.width()
                screenHeight = item.height()
                $('#bg').css({
                    'width': screenWidth + 30,
                    'height': screenHeight + 30
                });
            });
        });

        $(window).on("load", function() {
            $(".overlay").fadeOut(1500);
        });

        // Menu Btn
        $('.menu-btn').on('click', function() {
            $('.resp-sidebar').toggleClass('sidebar-show');
        })
    </script>

</body>

</html>