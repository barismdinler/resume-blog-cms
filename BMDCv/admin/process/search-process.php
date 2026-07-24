<?php
require_once '../../system/config.php';
extract($_POST);

// Project 
if (isset($projectType)) {

    $keywords = $projectKeywords;
    $type = $projectType;

    $queried = strip_tags(trim($keywords));
    $totalString = strlen($queried);
    $keys = explode(" ", $queried);
    $num_tags = count($keys);


    if (!empty($queried)) {
        if ($totalString < 100) {
            if ($num_tags < 6) { ?>

                <?php
                $search = "SELECT * FROM projects WHERE project_title LIKE '%$queried%'";
                foreach ($keys as $k) {
                    $search  .= " OR project_title LIKE '%$queried%'";
                };

                $search  .= "ORDER BY project_id DESC LIMIT 10";
                $search = $db->prepare($search);
                $search->execute();
                $searchGet = $search->fetchAll(PDO::FETCH_ASSOC);

                if ($search->rowCount() > 0) {
                ?>

                    <div class="ap-post-list project-list">

                        <?php foreach ($searchGet as $row) { ?>

                            <div class="item" id="project-item-<?php echo $row['project_id'] ?>">
                                <div class="top">
                                    <div class="image">
                                        <img src="<?php echo $websiteUrl . '/image/' . $row['project_image'] ?>" alt="<?php echo $row['project_title'] ?>">
                                    </div>
                                    <div class="title">
                                        <span><?php echo $row['project_title'] ?></span>
                                        <button class="settings-btn dropBoxBtn" data='settings-<?php echo $row['project_id'] ?>'>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="19.5" height="19.5" viewBox="0 0 19.5 19.5">
                                                <g id="Group_94" data-name="Group 94" transform="translate(-2.25 -2.25)">
                                                    <path id="Path_390" data-name="Path 390" d="M18.48,18.537H21M10.169,12.044H21M12.8,5.551H3m18,0H18.48M3,18.537h9.8" fill="none" stroke="#217f92" stroke-linecap="round" stroke-width="1.5"></path>
                                                    <path id="Path_391" data-name="Path 391" d="M17.88,18.6a2.4,2.4,0,1,1-2.4-2.4A2.4,2.4,0,0,1,17.88,18.6Z" fill="none" stroke="#0095ff" stroke-linecap="round" stroke-width="1.5"></path>
                                                    <path id="Path_392" data-name="Path 392" d="M9.48,12a2.4,2.4,0,1,1-2.4-2.4A2.4,2.4,0,0,1,9.48,12Z" fill="none" stroke="#0095ff" stroke-linecap="round" stroke-width="1.5"></path>
                                                    <path id="Path_393" data-name="Path 393" d="M17.88,5.4A2.4,2.4,0,1,1,15.48,3,2.4,2.4,0,0,1,17.88,5.4Z" fill="none" stroke="#0095ff" stroke-linecap="round" stroke-width="1.5"></path>
                                                </g>
                                            </svg>

                                            <!-- Settings Box -->
                                            <div class="settings-box" id="settings-<?php echo $row['project_id'] ?>">
                                                <a href="<?php echo $websiteUrl . '/detail?project_url=' . $row['project_url'] ?>" class="page-btn" data-name='detail' title='<?php echo $row['project_title'] ?>'>
                                                    <div class="s-item">
                                                        <span>
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 26.992 23.137">
                                                                <path id="Icon_metro-arrow-right" data-name="Icon metro-arrow-right" d="M21.286,28.356l9.64-9.64a1.928,1.928,0,0,0,0-2.727l-9.64-9.64A1.928,1.928,0,0,0,18.56,9.075l6.349,6.349H6.427a1.928,1.928,0,1,0,0,3.856H24.908L18.56,25.629a1.928,1.928,0,0,0,2.727,2.727Z" transform="translate(-4.499 -5.783)"></path>
                                                            </svg>
                                                        </span>
                                                        <span>Visit</span>
                                                    </div>
                                                </a>
                                                <a href="<?php echo $adminUrl . '/edit-project?project_url=' . $row['project_url'] ?>" class="page-btn" data-name="edit-project" title='Edit Project'>
                                                    <div class="s-item">
                                                        <span>
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 26.992 23.137">
                                                                <path id="Icon_metro-arrow-right" data-name="Icon metro-arrow-right" d="M21.286,28.356l9.64-9.64a1.928,1.928,0,0,0,0-2.727l-9.64-9.64A1.928,1.928,0,0,0,18.56,9.075l6.349,6.349H6.427a1.928,1.928,0,1,0,0,3.856H24.908L18.56,25.629a1.928,1.928,0,0,0,2.727,2.727Z" transform="translate(-4.499 -5.783)"></path>
                                                            </svg>
                                                        </span>
                                                        <span>Edit</span>
                                                    </div>
                                                </a>
                                                <div class="s-item open-btn" open-data="detail-<?php echo $row['project_id'] ?>">
                                                    <span>
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 26.992 23.137">
                                                            <path id="Icon_metro-arrow-right" data-name="Icon metro-arrow-right" d="M21.286,28.356l9.64-9.64a1.928,1.928,0,0,0,0-2.727l-9.64-9.64A1.928,1.928,0,0,0,18.56,9.075l6.349,6.349H6.427a1.928,1.928,0,1,0,0,3.856H24.908L18.56,25.629a1.928,1.928,0,0,0,2.727,2.727Z" transform="translate(-4.499 -5.783)"></path>
                                                        </svg>
                                                    </span>
                                                    <span>Details</span>
                                                </div>
                                                <div class="s-item delete-btn" delete-id="<?php echo $row['project_id'] ?>">
                                                    <span>
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 26.992 23.137">
                                                            <path id="Icon_metro-arrow-right" data-name="Icon metro-arrow-right" d="M21.286,28.356l9.64-9.64a1.928,1.928,0,0,0,0-2.727l-9.64-9.64A1.928,1.928,0,0,0,18.56,9.075l6.349,6.349H6.427a1.928,1.928,0,1,0,0,3.856H24.908L18.56,25.629a1.928,1.928,0,0,0,2.727,2.727Z" transform="translate(-4.499 -5.783)"></path>
                                                        </svg>
                                                    </span>
                                                    <span>Delete</span>
                                                </div>
                                            </div>
                                        </button>
                                    </div>
                                </div>

                                <div class="bottom">
                                    <div class="date">
                                        <?php $datetime = new DateTime($row['project_upload']);
                                        echo $datetime->format('d M Y'); ?>
                                    </div>

                                    <div class="read-count">
                                        <span>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="13.5" viewBox="0 0 40.5 27">
                                                <path id="Icon_awesome-eye" class="theme-icon-fill" data-name="Icon awesome-eye" d="M40.255,16.973A22.552,22.552,0,0,0,20.25,4.5,22.555,22.555,0,0,0,.245,16.974a2.275,2.275,0,0,0,0,2.052A22.552,22.552,0,0,0,20.25,31.5,22.555,22.555,0,0,0,40.255,19.026,2.275,2.275,0,0,0,40.255,16.973ZM20.25,28.125A10.125,10.125,0,1,1,30.375,18,10.125,10.125,0,0,1,20.25,28.125Zm0-16.875a6.7,6.7,0,0,0-1.78.266,3.364,3.364,0,0,1-4.7,4.7,6.735,6.735,0,1,0,6.484-4.97Z" transform="translate(0 -4.5)"></path>
                                            </svg>
                                        </span>
                                        <span><?php echo number_shorten($row['project_read']) ?></span>
                                    </div>
                                </div>

                                <!-- Detail Container -->
                                <div class="detail-container" id="detail-<?php echo $row['project_id'] ?>">
                                    <div class="post-detail-box">
                                        <div class="nav">
                                            <div class="d-title">Post Detail</div>
                                            <div class="close-btn" close-data="detail-<?php echo $row['project_id'] ?>">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="13.426" height="13.422" viewBox="0 0 13.426 13.422">
                                                    <path id="Icon_ionic-ios-close" data-name="Icon ionic-ios-close" d="M19.589,18l4.8-4.8A1.124,1.124,0,0,0,22.8,11.616l-4.8,4.8-4.8-4.8A1.124,1.124,0,1,0,11.616,13.2l4.8,4.8-4.8,4.8A1.124,1.124,0,0,0,13.2,24.384l4.8-4.8,4.8,4.8A1.124,1.124,0,1,0,24.384,22.8Z" transform="translate(-11.285 -11.289)" fill="red"></path>
                                                </svg>
                                            </div>
                                        </div>

                                        <?php
                                        $category = $db->prepare('SELECT * FROM categories WHERE category_id=?');
                                        $category->execute(array($row['project_category']));
                                        $categoryGet = $category->fetch(PDO::FETCH_ASSOC);
                                        ?>

                                        <div class="main">
                                            <span><strong>Category:</strong>
                                                <?php if ($category->rowCount() > 0) {
                                                    echo  $categoryGet['category_name'];
                                                } else {
                                                    echo 'Not Found';
                                                } ?>
                                            </span>
                                            <span><strong>Total Read:</strong><?php echo $row['project_read'] ?></span>
                                            <span><strong>Upload Date:</strong>
                                                <?php $datetime = new DateTime($row['project_upload']);
                                                echo $datetime->format('d M Y H:i:d'); ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        <?php } ?>

                    </div>

    <?php
                } else {
                    echo "<p class='notif'>😭 We searched but couldn't find!</p>";
                }
            } else {
                echo "<p class='notif'>😞 A maximum of 5 keywords can be entered!</p>";
            }
        } else {
            echo "<p class='notif'>😞 Up to 100 characters can be entered!</p>";
        }
    } else {
        echo "<p class='notif'>😊 Try to write a few words!</p>";
    }
    ?>

    <?php }

// Blog
if (isset($blogType)) {

    $keywords = $blogKeywords;
    $type = $blogType;

    $queried = strip_tags(trim($keywords));
    $totalString = strlen($queried);
    $keys = explode(" ", $queried);
    $num_tags = count($keys);


    if (!empty($queried)) {
        if ($totalString < 100) {
            if ($num_tags < 6) { ?>

                <?php
                $search = "SELECT * FROM blogs WHERE blog_title LIKE '%$queried%'";
                foreach ($keys as $k) {
                    $search  .= " OR blog_title LIKE '%$queried%'";
                };

                $search  .= "ORDER BY blog_id DESC LIMIT 10";
                $search = $db->prepare($search);
                $search->execute();
                $searchGet = $search->fetchAll(PDO::FETCH_ASSOC);

                if ($search->rowCount() > 0) {
                ?>

                    <div class="ap-post-list blog-list">

                        <?php foreach ($searchGet as $row) { ?>
                            <div class="item" id="blog-item-<?php echo $row['blog_id'] ?>">
                                <div class="top">
                                    <div class="image">
                                        <img src="<?php echo $websiteUrl . '/image/' . $row['blog_image'] ?>" alt="<?php echo $row['blog_title'] ?>">
                                    </div>
                                    <div class="title">
                                        <span><?php echo $row['blog_title'] ?></span>
                                        <button class="settings-btn dropBoxBtn" data='settings-<?php echo $row['blog_id'] ?>'>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="19.5" height="19.5" viewBox="0 0 19.5 19.5">
                                                <g id="Group_94" data-name="Group 94" transform="translate(-2.25 -2.25)">
                                                    <path id="Path_390" data-name="Path 390" d="M18.48,18.537H21M10.169,12.044H21M12.8,5.551H3m18,0H18.48M3,18.537h9.8" fill="none" stroke="#217f92" stroke-linecap="round" stroke-width="1.5"></path>
                                                    <path id="Path_391" data-name="Path 391" d="M17.88,18.6a2.4,2.4,0,1,1-2.4-2.4A2.4,2.4,0,0,1,17.88,18.6Z" fill="none" stroke="#0095ff" stroke-linecap="round" stroke-width="1.5"></path>
                                                    <path id="Path_392" data-name="Path 392" d="M9.48,12a2.4,2.4,0,1,1-2.4-2.4A2.4,2.4,0,0,1,9.48,12Z" fill="none" stroke="#0095ff" stroke-linecap="round" stroke-width="1.5"></path>
                                                    <path id="Path_393" data-name="Path 393" d="M17.88,5.4A2.4,2.4,0,1,1,15.48,3,2.4,2.4,0,0,1,17.88,5.4Z" fill="none" stroke="#0095ff" stroke-linecap="round" stroke-width="1.5"></path>
                                                </g>
                                            </svg>

                                            <!-- Settings Box -->
                                            <div class="settings-box" id="settings-<?php echo $row['blog_id'] ?>">
                                                <a href="<?php echo $websiteUrl . '/content?post_url=' . $row['blog_url'] ?>" class="page-btn" data-name='content' title='<?php echo $row['blog_title'] ?>'>
                                                    <div class="s-item">
                                                        <span>
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 26.992 23.137">
                                                                <path id="Icon_metro-arrow-right" data-name="Icon metro-arrow-right" d="M21.286,28.356l9.64-9.64a1.928,1.928,0,0,0,0-2.727l-9.64-9.64A1.928,1.928,0,0,0,18.56,9.075l6.349,6.349H6.427a1.928,1.928,0,1,0,0,3.856H24.908L18.56,25.629a1.928,1.928,0,0,0,2.727,2.727Z" transform="translate(-4.499 -5.783)"></path>
                                                            </svg>
                                                        </span>
                                                        <span>Visit</span>
                                                    </div>
                                                </a>
                                                <a href="<?php echo $adminUrl . '/edit-blog?post_url=' . $row['blog_url'] ?>" class="page-btn" data-name="edit-blog" title='Edit Blog'>
                                                    <div class="s-item">
                                                        <span>
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 26.992 23.137">
                                                                <path id="Icon_metro-arrow-right" data-name="Icon metro-arrow-right" d="M21.286,28.356l9.64-9.64a1.928,1.928,0,0,0,0-2.727l-9.64-9.64A1.928,1.928,0,0,0,18.56,9.075l6.349,6.349H6.427a1.928,1.928,0,1,0,0,3.856H24.908L18.56,25.629a1.928,1.928,0,0,0,2.727,2.727Z" transform="translate(-4.499 -5.783)"></path>
                                                            </svg>
                                                        </span>
                                                        <span>Edit</span>
                                                    </div>
                                                </a>
                                                <div class="s-item open-btn" open-data="detail-<?php echo $row['blog_id'] ?>">
                                                    <span>
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 26.992 23.137">
                                                            <path id="Icon_metro-arrow-right" data-name="Icon metro-arrow-right" d="M21.286,28.356l9.64-9.64a1.928,1.928,0,0,0,0-2.727l-9.64-9.64A1.928,1.928,0,0,0,18.56,9.075l6.349,6.349H6.427a1.928,1.928,0,1,0,0,3.856H24.908L18.56,25.629a1.928,1.928,0,0,0,2.727,2.727Z" transform="translate(-4.499 -5.783)"></path>
                                                        </svg>
                                                    </span>
                                                    <span>Details</span>
                                                </div>
                                                <div class="s-item delete-btn" delete-id="<?php echo $row['blog_id'] ?>">
                                                    <span>
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 26.992 23.137">
                                                            <path id="Icon_metro-arrow-right" data-name="Icon metro-arrow-right" d="M21.286,28.356l9.64-9.64a1.928,1.928,0,0,0,0-2.727l-9.64-9.64A1.928,1.928,0,0,0,18.56,9.075l6.349,6.349H6.427a1.928,1.928,0,1,0,0,3.856H24.908L18.56,25.629a1.928,1.928,0,0,0,2.727,2.727Z" transform="translate(-4.499 -5.783)"></path>
                                                        </svg>
                                                    </span>
                                                    <span>Delete</span>
                                                </div>
                                            </div>
                                        </button>
                                    </div>
                                </div>

                                <div class="bottom">
                                    <div class="date">
                                        <?php $datetime = new DateTime($row['blog_upload']);
                                        echo $datetime->format('d M Y'); ?>
                                    </div>

                                    <div class="read-count">
                                        <span>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="13.5" viewBox="0 0 40.5 27">
                                                <path id="Icon_awesome-eye" class="theme-icon-fill" data-name="Icon awesome-eye" d="M40.255,16.973A22.552,22.552,0,0,0,20.25,4.5,22.555,22.555,0,0,0,.245,16.974a2.275,2.275,0,0,0,0,2.052A22.552,22.552,0,0,0,20.25,31.5,22.555,22.555,0,0,0,40.255,19.026,2.275,2.275,0,0,0,40.255,16.973ZM20.25,28.125A10.125,10.125,0,1,1,30.375,18,10.125,10.125,0,0,1,20.25,28.125Zm0-16.875a6.7,6.7,0,0,0-1.78.266,3.364,3.364,0,0,1-4.7,4.7,6.735,6.735,0,1,0,6.484-4.97Z" transform="translate(0 -4.5)"></path>
                                            </svg>
                                        </span>
                                        <span><?php echo number_shorten($row['blog_read']) ?></span>
                                    </div>
                                </div>

                                <!-- Detail Container -->
                                <div class="detail-container" id="detail-<?php echo $row['blog_id'] ?>">
                                    <div class="post-detail-box">
                                        <div class="nav">
                                            <div class="d-title">Post Detail</div>
                                            <div class="close-btn" close-data="detail-<?php echo $row['blog_id'] ?>">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="13.426" height="13.422" viewBox="0 0 13.426 13.422">
                                                    <path id="Icon_ionic-ios-close" data-name="Icon ionic-ios-close" d="M19.589,18l4.8-4.8A1.124,1.124,0,0,0,22.8,11.616l-4.8,4.8-4.8-4.8A1.124,1.124,0,1,0,11.616,13.2l4.8,4.8-4.8,4.8A1.124,1.124,0,0,0,13.2,24.384l4.8-4.8,4.8,4.8A1.124,1.124,0,1,0,24.384,22.8Z" transform="translate(-11.285 -11.289)" fill="red"></path>
                                                </svg>
                                            </div>
                                        </div>

                                        <?php
                                        $category = $db->prepare('SELECT * FROM categories WHERE category_id=?');
                                        $category->execute(array($row['blog_category']));
                                        $categoryGet = $category->fetch(PDO::FETCH_ASSOC);
                                        ?>

                                        <div class="main">
                                            <span><strong>Category:</strong>
                                                <?php if ($category->rowCount() > 0) {
                                                    echo  $categoryGet['category_name'];
                                                } else {
                                                    echo 'Not Found';
                                                } ?>
                                            </span>
                                            <span><strong>Total Read:</strong><?php echo $row['blog_read'] ?></span>
                                            <span><strong>Upload Date:</strong>
                                                <?php $datetime = new DateTime($row['blog_upload']);
                                                echo $datetime->format('d M Y H:i:d'); ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        <?php } ?>

                    </div>

    <?php
                } else {
                    echo "<p class='notif'>😭 We searched but couldn't find!</p>";
                }
            } else {
                echo "<p class='notif'>😞 A maximum of 5 keywords can be entered!</p>";
            }
        } else {
            echo "<p class='notif'>😞 Up to 100 characters can be entered!</p>";
        }
    } else {
        echo "<p class='notif'>😊 Try to write a few words!</p>";
    }
    ?>

    <?php }

// Category
if (isset($categoryType)) {

    $keywords = $categoryKeywords;
    $type = $categoryType;

    $queried = strip_tags(trim($keywords));
    $totalString = strlen($queried);
    $keys = explode(" ", $queried);
    $num_tags = count($keys);


    if (!empty($queried)) {
        if ($totalString < 100) {
            if ($num_tags < 6) { ?>

                <?php
                $search = "SELECT * FROM categories WHERE category_name LIKE '%$queried%'";
                foreach ($keys as $k) {
                    $search  .= " OR category_name LIKE '%$queried%'";
                };

                $search  .= "ORDER BY category_id DESC LIMIT 10";
                $search = $db->prepare($search);
                $search->execute();
                $searchGet = $search->fetchAll(PDO::FETCH_ASSOC);

                if ($search->rowCount() > 0) { ?>

                    <div class="ap-post-list category-list">

                        <?php foreach ($searchGet as $row) { ?>

                            <div class="item" id="category-item-<?php echo $row['category_id'] ?>">
                                <div class="top">
                                    <div class="image">
                                        <img src="<?php echo $websiteUrl . '/image/' . $row['category_image'] ?>" alt="<?php echo $row['category_name'] ?>">
                                    </div>
                                    <div class="title">
                                        <span><?php echo $row['category_name'] ?></span>
                                        <button class="settings-btn dropBoxBtn" data='settings-<?php echo $row['category_id'] ?>'>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="19.5" height="19.5" viewBox="0 0 19.5 19.5">
                                                <g id="Group_94" data-name="Group 94" transform="translate(-2.25 -2.25)">
                                                    <path id="Path_390" data-name="Path 390" d="M18.48,18.537H21M10.169,12.044H21M12.8,5.551H3m18,0H18.48M3,18.537h9.8" fill="none" stroke="#217f92" stroke-linecap="round" stroke-width="1.5"></path>
                                                    <path id="Path_391" data-name="Path 391" d="M17.88,18.6a2.4,2.4,0,1,1-2.4-2.4A2.4,2.4,0,0,1,17.88,18.6Z" fill="none" stroke="#0095ff" stroke-linecap="round" stroke-width="1.5"></path>
                                                    <path id="Path_392" data-name="Path 392" d="M9.48,12a2.4,2.4,0,1,1-2.4-2.4A2.4,2.4,0,0,1,9.48,12Z" fill="none" stroke="#0095ff" stroke-linecap="round" stroke-width="1.5"></path>
                                                    <path id="Path_393" data-name="Path 393" d="M17.88,5.4A2.4,2.4,0,1,1,15.48,3,2.4,2.4,0,0,1,17.88,5.4Z" fill="none" stroke="#0095ff" stroke-linecap="round" stroke-width="1.5"></path>
                                                </g>
                                            </svg>

                                            <!-- Settings Box -->
                                            <div class="settings-box" id="settings-<?php echo $row['category_id'] ?>">
                                                <a href="<?php echo $websiteUrl . '/blog?category_url=' . $row['category_url'] ?>" target="_blank" title='<?php echo $row['category_name'] ?>'>
                                                    <div class="s-item">
                                                        <span>
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 26.992 23.137">
                                                                <path id="Icon_metro-arrow-right" data-name="Icon metro-arrow-right" d="M21.286,28.356l9.64-9.64a1.928,1.928,0,0,0,0-2.727l-9.64-9.64A1.928,1.928,0,0,0,18.56,9.075l6.349,6.349H6.427a1.928,1.928,0,1,0,0,3.856H24.908L18.56,25.629a1.928,1.928,0,0,0,2.727,2.727Z" transform="translate(-4.499 -5.783)"></path>
                                                            </svg>
                                                        </span>
                                                        <span>Visit</span>
                                                    </div>
                                                </a>
                                                <a href="<?php echo $adminUrl . '/edit-category?category_url=' . $row['category_url'] ?>" class="page-btn" data-name="edit-category" title='Edit Category'>
                                                    <div class="s-item">
                                                        <span>
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 26.992 23.137">
                                                                <path id="Icon_metro-arrow-right" data-name="Icon metro-arrow-right" d="M21.286,28.356l9.64-9.64a1.928,1.928,0,0,0,0-2.727l-9.64-9.64A1.928,1.928,0,0,0,18.56,9.075l6.349,6.349H6.427a1.928,1.928,0,1,0,0,3.856H24.908L18.56,25.629a1.928,1.928,0,0,0,2.727,2.727Z" transform="translate(-4.499 -5.783)"></path>
                                                            </svg>
                                                        </span>
                                                        <span>Edit</span>
                                                    </div>
                                                </a>
                                                <div class="s-item open-btn" open-data="detail-<?php echo $row['category_id'] ?>">
                                                    <span>
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 26.992 23.137">
                                                            <path id="Icon_metro-arrow-right" data-name="Icon metro-arrow-right" d="M21.286,28.356l9.64-9.64a1.928,1.928,0,0,0,0-2.727l-9.64-9.64A1.928,1.928,0,0,0,18.56,9.075l6.349,6.349H6.427a1.928,1.928,0,1,0,0,3.856H24.908L18.56,25.629a1.928,1.928,0,0,0,2.727,2.727Z" transform="translate(-4.499 -5.783)"></path>
                                                        </svg>
                                                    </span>
                                                    <span>Details</span>
                                                </div>
                                                <div class="s-item delete-btn" delete-id="<?php echo $row['category_id'] ?>">
                                                    <span>
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 26.992 23.137">
                                                            <path id="Icon_metro-arrow-right" data-name="Icon metro-arrow-right" d="M21.286,28.356l9.64-9.64a1.928,1.928,0,0,0,0-2.727l-9.64-9.64A1.928,1.928,0,0,0,18.56,9.075l6.349,6.349H6.427a1.928,1.928,0,1,0,0,3.856H24.908L18.56,25.629a1.928,1.928,0,0,0,2.727,2.727Z" transform="translate(-4.499 -5.783)"></path>
                                                        </svg>
                                                    </span>
                                                    <span>Delete</span>
                                                </div>
                                            </div>
                                        </button>
                                    </div>
                                </div>

                                <div class="bottom">
                                    <div class="date">
                                        <?php echo ucfirst($row['category_type']) ?>
                                    </div>

                                    <div class="read-count">
                                        <span>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" id="Capa_1" x="0px" y="0px" viewBox="0 0 490 490" style="enable-background:new 0 0 490 490;" xml:space="preserve">
                                                <path fill="#7a7a7a" d="M17.1,490h349.4c9.5,0,17.2-7.7,17.2-17.2v-89.2h89.2c9.5,0,17.1-7.7,17.1-17.1V17.1C490,7.6,482.3,0,472.9,0H123.5     c-9.5,0-17.2,7.7-17.2,17.1v89.2H17.1C7.6,106.3,0,114,0,123.5v349.4C0,482.3,7.7,490,17.1,490z M140.6,34.3h315.1v315.1H140.6     V34.3z M34.3,140.6h72v225.9c0,9.5,7.7,17.1,17.2,17.1h225.9v72H34.3V140.6z"></path>
                                                <path fill="#7a7a7a" d="M219.5,209H281v61.5c0,9.5,7.7,17.2,17.2,17.2s17.1-7.7,17.1-17.2V209h61.5c9.5,0,17.1-7.7,17.1-17.2     s-7.7-17.2-17.1-17.2h-61.5v-61.5c0-9.5-7.7-17.2-17.1-17.2c-9.5,0-17.2,7.7-17.2,17.2v61.5h-61.5c-9.5,0-17.1,7.7-17.1,17.2     C202.3,201.3,210,209,219.5,209z"></path>
                                            </svg>
                                        </span>
                                        <?php
                                        $data = $db->prepare("SELECT blog_category FROM blogs WHERE blog_category=?");
                                        $data->execute(array($row['category_id']));
                                        $getData = $data->fetchAll(PDO::FETCH_ASSOC);
                                        $count = count($getData);
                                        ?>
                                        <span><?php echo $count ?></span>
                                    </div>
                                </div>

                                <!-- Detail Container -->
                                <div class="detail-container" id="detail-<?php echo $row['category_id'] ?>">
                                    <div class="post-detail-box">
                                        <div class="nav">
                                            <div class="d-title">Post Detail</div>
                                            <div class="close-btn" close-data="detail-<?php echo $row['category_id'] ?>">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="13.426" height="13.422" viewBox="0 0 13.426 13.422">
                                                    <path id="Icon_ionic-ios-close" data-name="Icon ionic-ios-close" d="M19.589,18l4.8-4.8A1.124,1.124,0,0,0,22.8,11.616l-4.8,4.8-4.8-4.8A1.124,1.124,0,1,0,11.616,13.2l4.8,4.8-4.8,4.8A1.124,1.124,0,0,0,13.2,24.384l4.8-4.8,4.8,4.8A1.124,1.124,0,1,0,24.384,22.8Z" transform="translate(-11.285 -11.289)" fill="red"></path>
                                                </svg>
                                            </div>
                                        </div>

                                        <div class="main">
                                            <span><strong>Total Post:</strong><?php echo $count ?></span>
                                            <span><strong>Upload Date:</strong>
                                                <?php $datetime = new DateTime($row['category_date']);
                                                echo $datetime->format('d M Y H:i:d'); ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        <?php } ?>
                    </div>

    <?php } else {
                    echo "<p class='notif'>😭 We searched but couldn't find!</p>";
                }
            } else {
                echo "<p class='notif'>😞 A maximum of 5 keywords can be entered!</p>";
            }
        } else {
            echo "<p class='notif'>😞 Up to 100 characters can be entered!</p>";
        }
    } else {
        echo "<p class='notif'>😊 Try to write a few words!</p>";
    }
    ?>

    <?php }

// Comment
if (isset($commentType)) {

    $keywords = $commentKeywords;
    $type = $commentType;

    $queried = strip_tags(trim($keywords));
    $totalString = strlen($queried);
    $keys = explode(" ", $queried);
    $num_tags = count($keys);


    if (!empty($queried)) {
        if ($totalString < 100) {
            if ($num_tags < 6) { ?>

                <?php
                $search = "SELECT * FROM comments WHERE comment_content LIKE '%$queried%'";
                foreach ($keys as $k) {
                    $search  .= " OR comment_content LIKE '%$queried%'";
                };

                $search  .= "ORDER BY comment_id DESC LIMIT 10";
                $search = $db->prepare($search);
                $search->execute();
                $searchGet = $search->fetchAll(PDO::FETCH_ASSOC);

                if ($search->rowCount() > 0) { ?>

                    <div class="ap-mc-list comment-list comment-list-box">

                        <?php foreach ($searchGet as $row) {
                            $postType = $row['post_type'];
                            $postDetail = $db->prepare('SELECT ' . $postType . '_url as url, ' . $postType . '_title as title FROM ' . $postType . 's WHERE ' . $postType . '_id=?');
                            $postDetail->execute(array($row['post_id']));
                            $postGet = $postDetail->fetch(PDO::FETCH_ASSOC);  ?>

                            <div class="item" id="comment-<?php echo $row['comment_id'] ?>">
                                <div>
                                    <div class="top">
                                        <div class="detail">
                                            <div class="name"><?php echo $row['comment_name'] ?></div>
                                            <div class="status comment-status-<?php echo $row['comment_id'] ?>">
                                                <span class="status-<?php echo $row['comment_id'] ?>">
                                                    <?php
                                                    if ($row['comment_status'] == 0) {
                                                        echo '<span style="color:#FF9200;">Unrated</span>';
                                                    }

                                                    if ($row['comment_status'] == 1) {
                                                        echo '<span style="color:#00ec00;">Accept</span>';
                                                    }

                                                    if ($row['comment_status'] == 2) {
                                                        echo '<span style="color:#ec0000;">Reject</span>';
                                                    }

                                                    if ($row['comment_status'] == 3) {
                                                        echo '<span style="color:#006eec;">Pinned</span>';
                                                    }
                                                    ?>
                                                </span>
                                            </div>
                                        </div>
                                        <button class="settings-btn dropBoxBtn" data='settings-<?php echo $row['comment_id'] ?>'>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="8" height="25" viewBox="0 0 8.113 31.631">
                                                <circle class="theme-icon-fill" id="Ellipse_16" data-name="Ellipse 16" cx="4" cy="4" r="4" transform="translate(8 11.815) rotate(90)"></circle>
                                                <circle class="theme-icon-fill" id="Ellipse_20" data-name="Ellipse 20" cx="4" cy="4" r="4" transform="translate(8) rotate(90)"></circle>
                                                <circle class="theme-icon-fill" id="Ellipse_21" data-name="Ellipse 21" cx="4" cy="4" r="4" transform="translate(8.113 23.631) rotate(90)"></circle>
                                            </svg>
                                            <div class="settings-box" id="settings-<?php echo $row['comment_id'] ?>">
                                                <div class="item comment-delete-btn" delete-id="<?php echo $row['comment_id'] ?>">
                                                    <span>
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 26.992 23.137">
                                                            <path id="Icon_metro-arrow-right" data-name="Icon metro-arrow-right" d="M21.286,28.356l9.64-9.64a1.928,1.928,0,0,0,0-2.727l-9.64-9.64A1.928,1.928,0,0,0,18.56,9.075l6.349,6.349H6.427a1.928,1.928,0,1,0,0,3.856H24.908L18.56,25.629a1.928,1.928,0,0,0,2.727,2.727Z" transform="translate(-4.499 -5.783)"></path>
                                                        </svg>
                                                    </span>
                                                    <span>Delete</span>
                                                </div>
                                            </div>
                                        </button>
                                    </div>
                                    <div class="comment-content all-content-btn" data-id="<?php echo $row['comment_id'] ?>"><?php echo $row['comment_content'] ?></div>
                                    <div class="date-box">
                                        <div class="detail-btn open-btn" open-data="detail-<?php echo $row['comment_id'] ?>">All Detail</div>
                                        <div class="reply-check reply-check-btn-<?php echo $row['comment_id'] ?> open-btn <?php if ($row['comment_reply'] == 1) {
                                                                                                                                echo 'detail-show';
                                                                                                                            } ?>" open-data="reply-<?php echo $row['comment_id'] ?>">
                                            1 reply
                                        </div>
                                    </div>
                                </div>
                                <div class="comment-btn-list">
                                    <div class="comment-btn accept-btn" data-type="accept" data-id="<?php echo $row['comment_id'] ?>">
                                        <div class="icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 36 26.844">
                                                <path id="Icon_awesome-check" data-name="Icon awesome-check" d="M12.227,30.9.527,19.2a1.8,1.8,0,0,1,0-2.546L3.073,14.1a1.8,1.8,0,0,1,2.546,0L13.5,21.986,30.382,5.1a1.8,1.8,0,0,1,2.546,0L35.473,7.65a1.8,1.8,0,0,1,0,2.546l-20.7,20.7A1.8,1.8,0,0,1,12.227,30.9Z" transform="translate(0 -4.578)" fill="#1f0"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="comment-btn reject-btn" data-type="reject" data-id="<?php echo $row['comment_id'] ?>">
                                        <div class="icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 13.426 13.422">
                                                <path id="Icon_ionic-ios-close" data-name="Icon ionic-ios-close" d="M19.589,18l4.8-4.8A1.124,1.124,0,0,0,22.8,11.616l-4.8,4.8-4.8-4.8A1.124,1.124,0,1,0,11.616,13.2l4.8,4.8-4.8,4.8A1.124,1.124,0,0,0,13.2,24.384l4.8-4.8,4.8,4.8A1.124,1.124,0,1,0,24.384,22.8Z" transform="translate(-11.285 -11.289)" fill="red"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="comment-btn pinned-btn" data-type="pinned" data-id="<?php echo $row['comment_id'] ?>">
                                        <div class="icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 15.279 22.512">
                                                <path id="Icon_metro-pin" data-name="Icon metro-pin" d="M20.861,19.089l-7.514-4.338a1.928,1.928,0,1,0-1.928,3.338l7.513,4.338a1.928,1.928,0,0,0,1.929-3.338Zm-6.2-4.691,5.844,3.374L22.5,12.241,18.461,9.912l-3.8,4.487Zm-4.308,14.21,5.59-6.791-2.5-1.446-3.086,8.237ZM24.911,9.182,19.9,6.29a1.446,1.446,0,0,0-1.446,2.5l5.009,2.892a1.446,1.446,0,1,0,1.445-2.5Z" transform="translate(-10.356 -6.096)" fill="#0080ff"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="comment-btn reply-btn open-btn" open-data="reply-add-<?php echo $row['comment_id'] ?>" data-type="reply">
                                        <div class="icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 27 22.5">
                                                <path id="Icon_material-reply" data-name="Icon material-reply" d="M15,13.5v-6L4.5,18,15,28.5V22.35c7.5,0,12.75,2.4,16.5,7.65C30,22.5,25.5,15,15,13.5Z" transform="translate(-4.5 -7.5)" fill="#ff9200"></path>
                                            </svg>
                                        </div>
                                        <span>Reply</span>
                                    </div>
                                </div>
                                <!-- All Content -->
                                <div class="all-content-box" id="content-<?php echo $row['comment_id'] ?>">
                                    <div class="nav">
                                        <div class="title">All Comment</div>
                                        <div class="close-content-btn" data-id="<?php echo $row['comment_id'] ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="13.426" height="13.422" viewBox="0 0 13.426 13.422">
                                                <path id="Icon_ionic-ios-close" data-name="Icon ionic-ios-close" d="M19.589,18l4.8-4.8A1.124,1.124,0,0,0,22.8,11.616l-4.8,4.8-4.8-4.8A1.124,1.124,0,1,0,11.616,13.2l4.8,4.8-4.8,4.8A1.124,1.124,0,0,0,13.2,24.384l4.8-4.8,4.8,4.8A1.124,1.124,0,1,0,24.384,22.8Z" transform="translate(-11.285 -11.289)" fill="red"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="content">
                                        <p><?php echo $row['comment_content'] ?></p>
                                    </div>
                                </div>

                                <!-- Detail Container -->
                                <div class="reply-container" id="detail-<?php echo $row['comment_id'] ?>">

                                    <div class="comment-detail">
                                        <div class="nav">
                                            <div class="title">Comment Detail</div>
                                            <div class="close-btn" close-data="detail-<?php echo $row['comment_id'] ?>">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="13.426" height="13.422" viewBox="0 0 13.426 13.422">
                                                    <path id="Icon_ionic-ios-close" data-name="Icon ionic-ios-close" d="M19.589,18l4.8-4.8A1.124,1.124,0,0,0,22.8,11.616l-4.8,4.8-4.8-4.8A1.124,1.124,0,1,0,11.616,13.2l4.8,4.8-4.8,4.8A1.124,1.124,0,0,0,13.2,24.384l4.8-4.8,4.8,4.8A1.124,1.124,0,1,0,24.384,22.8Z" transform="translate(-11.285 -11.289)" fill="red"></path>
                                                </svg>
                                            </div>
                                        </div>

                                        <div class="main">
                                            <span><strong>User:</strong>
                                                <div class="user-name"><?php echo $row['comment_name'] ?></div>
                                            </span>
                                            <span><strong>Post:</strong>
                                                <?php if ($postDetail->rowCount() > 0) {
                                                    if ($postType == 'blog') {
                                                        $postUrl = '/content?post_url=';
                                                        $uType = 'content';
                                                    } else {
                                                        $postUrl = '/detail?project_url=';
                                                        $uType = 'detail';
                                                    }
                                                ?>
                                                    <div class="post-name"><?php echo $out = strlen($postGet['title']) > 20 ? substr($postGet['title'], 0, 20) . "..." : $postGet['title']; ?>
                                                    </div>
                                                    <a href="<?php echo $websiteUrl . $postUrl . $postGet['url'] ?>" class="page-btn" data-name='<?php echo $uType ?>' title='<?php echo $postGet['title'] ?>'>
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="15" viewBox="0 0 36 18">
                                                            <g id="Icon_feather-link-2" data-name="Icon feather-link-2" transform="translate(0 -9)">
                                                                <path id="Path_388" data-name="Path 388" d="M22.5,10.5H27a7.5,7.5,0,1,1,0,15H22.5m-9,0H9a7.5,7.5,0,1,1,0-15h4.5" fill="none" stroke="#0088c3" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" />
                                                                <path id="Path_389" data-name="Path 389" d="M12,18H24" fill="none" stroke="#0088c3" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" />
                                                            </g>
                                                        </svg>
                                                    </a>
                                                <?php } else {
                                                    echo '<p class="not-found-user">Not Found Post</p>';
                                                } ?>
                                            </span>
                                            <span><strong>Date:</strong><?php
                                                                        $datetime = new DateTime($row['comment_date']);
                                                                        echo $datetime->format('d M Y - H:i'); ?></span>
                                            <span><strong>Status:</strong>
                                                <div class="status comment-status-<?php echo $row['comment_id'] ?>">
                                                    <div class="status-<?php echo $row['comment_id'] ?>">
                                                        <?php
                                                        if ($row['comment_status'] == 0) {
                                                            echo '<span style="color:#FF9200;">Unrated</span>';
                                                        }

                                                        if ($row['comment_status'] == 1) {
                                                            echo '<span style="color:#00ec00;">Accept</span>';
                                                        }

                                                        if ($row['comment_status'] == 2) {
                                                            echo '<span style="color:#ec0000;">Reject</span>';
                                                        }

                                                        if ($row['comment_status'] == 3) {
                                                            echo '<span style="color:#006eec;">Pinned</span>';
                                                        }
                                                        ?>
                                                    </div>
                                                </div>
                                            </span>
                                            <span><strong>Reply:</strong>
                                                <div class="reply-check open-btn reply-check-btn-<?php echo $row['comment_id'] ?> <?php if ($row['comment_reply'] == 1) {
                                                                                                                                        echo 'detail-show';
                                                                                                                                    } ?>" open-data="reply-<?php echo $row['comment_id'] ?>">
                                                    1 reply
                                                </div>
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Reply List Container -->
                                <div class="reply-container" id="reply-<?php echo $row['comment_id'] ?>">
                                    <div class="reply-box">
                                        <div class="reply-get" id="reply-get-<?php echo $row['comment_id'] ?>">
                                            <?php echo $row['reply_content'] ?>
                                        </div>

                                    </div>
                                    <div class="btn-box">
                                        <div class="cancel-btn close-btn" close-data="reply-<?php echo $row['comment_id'] ?>">Back</div>
                                        <div class="delete-btn" data-id="<?php echo $row['comment_id'] ?>"> Delete </div>
                                    </div>
                                </div>

                                <!-- Reply Add Container -->
                                <div class="reply-container" id="reply-add-<?php echo $row['comment_id'] ?>">
                                    <div class="comment">
                                        <textarea name="" id="reply-content-<?php echo $row['comment_id'] ?>" cols="30" rows="10"><?php if ($row['comment_reply'] == 1) {
                                                                                                                                        echo  $row['reply_content'];
                                                                                                                                    } ?></textarea>
                                    </div>
                                    <div class="btn-box">
                                        <div class="cancel-btn close-btn" close-data="reply-add-<?php echo $row['comment_id'] ?>">Cancel</div>
                                        <div class="send-btn reply-send-btn" id="reply-add-btn-<?php echo $row['comment_id'] ?>" data-id="<?php echo $row['comment_id'] ?>"><?php if ($row['comment_reply'] == 1) {
                                                                                                                                                                                echo 'Update';
                                                                                                                                                                            } else {
                                                                                                                                                                                echo 'Send';
                                                                                                                                                                            } ?></div>
                                    </div>
                                </div>

                            </div>

                        <?php } ?>
                    </div>

    <?php } else {
                    echo "<p class='notif'>😭 We searched but couldn't find!</p>";
                }
            } else {
                echo "<p class='notif'>😞 A maximum of 5 keywords can be entered!</p>";
            }
        } else {
            echo "<p class='notif'>😞 Up to 100 characters can be entered!</p>";
        }
    } else {
        echo "<p class='notif'>😊 Try to write a few words!</p>";
    }
    ?>

    <?php }

// Message
if (isset($messageType)) {

    $keywords = $messageKeywords;
    $type = $messageType;

    $queried = strip_tags(trim($keywords));
    $totalString = strlen($queried);
    $keys = explode(" ", $queried);
    $num_tags = count($keys);


    if (!empty($queried)) {
        if ($totalString < 100) {
            if ($num_tags < 6) { ?>

                <?php
                $search = "SELECT * FROM messages WHERE message_content LIKE '%$queried%'";
                foreach ($keys as $k) {
                    $search  .= " OR message_content LIKE '%$queried%'";
                };

                $search .= "ORDER BY message_id DESC LIMIT 10";
                $search = $db->prepare($search);
                $search->execute();
                $searchGet = $search->fetchAll(PDO::FETCH_ASSOC);

                if ($search->rowCount() > 0) { ?>

                    <div class="ap-mc-list message-list message-list-box">

                        <?php foreach ($searchGet as $row) { ?>

                            <div class="item" id="message-<?php echo $row['message_id'] ?>">
                                <div class="top">
                                    <div class="nav">
                                        <div class="fbc-box">
                                            <div class="name">
                                                <?php echo $out = strlen($row['message_name']) > 30 ? substr($row['message_name'], 0, 30) . "..." : $row['message_name']; ?>
                                            </div>
                                            <div class="status" id="status-<?php echo $row['message_id'] ?>" <?php if ($row['message_read'] == 1) {
                                                                                                                    echo 'style="color: #00cf00;"';
                                                                                                                } else {
                                                                                                                    echo 'style="color: red;"';
                                                                                                                } ?>>
                                                <?php if ($row['message_read'] == 1) {
                                                    echo 'Read';
                                                } else {
                                                    echo 'Unread';
                                                } ?>
                                            </div>
                                        </div>
                                        <button class="settings-btn dropBoxBtn" data='settings-<?php echo $row['message_id'] ?>'>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="8" height="25" viewBox="0 0 8.113 31.631">
                                                <circle class="theme-icon-fill" id="Ellipse_16" data-name="Ellipse 16" cx="4" cy="4" r="4" transform="translate(8 11.815) rotate(90)" />
                                                <circle class="theme-icon-fill" id="Ellipse_20" data-name="Ellipse 20" cx="4" cy="4" r="4" transform="translate(8) rotate(90)" />
                                                <circle class="theme-icon-fill" id="Ellipse_21" data-name="Ellipse 21" cx="4" cy="4" r="4" transform="translate(8.113 23.631) rotate(90)" />
                                            </svg>

                                            <div class="settings-box" id="settings-<?php echo $row['message_id'] ?>">
                                                <div class="btn message-delete-btn" delete-id='<?php echo $row['message_id'] ?>'>
                                                    <span>
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 26.992 23.137">
                                                            <path id="Icon_metro-arrow-right" data-name="Icon metro-arrow-right" d="M21.286,28.356l9.64-9.64a1.928,1.928,0,0,0,0-2.727l-9.64-9.64A1.928,1.928,0,0,0,18.56,9.075l6.349,6.349H6.427a1.928,1.928,0,1,0,0,3.856H24.908L18.56,25.629a1.928,1.928,0,0,0,2.727,2.727Z" transform="translate(-4.499 -5.783)"></path>
                                                        </svg>
                                                    </span>
                                                    <span>Delete</span>
                                                </div>
                                            </div>
                                        </button>
                                    </div>

                                    <div class="message-content all-content-btn" data-id="<?php echo $row['message_id'] ?>">
                                        <?php echo $out = strlen($row['message_content']) > 100 ? substr($row['message_content'], 0, 100) . "..." : $row['message_content']; ?>
                                    </div>
                                </div>

                                <div class="bottom">
                                    <div class="detail">
                                        <div class="e-mail"><?php echo $row['message_email'] ?></div>
                                        <a href="mailto:<?php echo $row['message_email'] ?>" title='Send message'>
                                            <div class="mail-icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 30 24">
                                                    <path id="Icon_material-mail-outline" data-name="Icon material-mail-outline" d="M30,6H6A3,3,0,0,0,3.015,9L3,27a3.009,3.009,0,0,0,3,3H30a3.009,3.009,0,0,0,3-3V9A3.009,3.009,0,0,0,30,6Zm0,21H6V12l12,7.5L30,12ZM18,16.5,6,9H30Z" transform="translate(-3 -6)"></path>
                                                </svg>
                                            </div>
                                        </a>
                                    </div>
                                </div>

                                <!-- All Content -->
                                <div class="all-content-box" id="content-<?php echo $row['message_id'] ?>">
                                    <div class="nav">
                                        <div class="title">All Message</div>
                                        <div class="close-content-btn" data-id="<?php echo $row['message_id'] ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="13.426" height="13.422" viewBox="0 0 13.426 13.422">
                                                <path id="Icon_ionic-ios-close" data-name="Icon ionic-ios-close" d="M19.589,18l4.8-4.8A1.124,1.124,0,0,0,22.8,11.616l-4.8,4.8-4.8-4.8A1.124,1.124,0,1,0,11.616,13.2l4.8,4.8-4.8,4.8A1.124,1.124,0,0,0,13.2,24.384l4.8-4.8,4.8,4.8A1.124,1.124,0,1,0,24.384,22.8Z" transform="translate(-11.285 -11.289)" fill="red"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="content">
                                        <p><?php echo $row['message_content'] ?></p>
                                    </div>
                                </div>
                            </div>

                        <?php } ?>

                    </div>

    <?php } else {
                    echo "<p class='notif'>😭 We searched but couldn't find!</p>";
                }
            } else {
                echo "<p class='notif'>😞 A maximum of 5 keywords can be entered!</p>";
            }
        } else {
            echo "<p class='notif'>😞 Up to 100 characters can be entered!</p>";
        }
    } else {
        echo "<p class='notif'>😊 Try to write a few words!</p>";
    }
    ?>

<?php }
