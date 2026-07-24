<?php
require_once '../system/config.php';

extract($_POST);

// Project
if ($dataName == 'project') {

    if (isset($filter)) {
        if ($filter == 'all') {
            $filterSql = ' ';
        } else {
            $filterSql = ' WHERE project_category = ' . $filter;
        }
    } else {
        $filterSql = ' ';
    }

    $limit = 8;
    $total = $db->query('SELECT COUNT(*) FROM projects')->fetchColumn();
    $pages = ceil($total / $limit);
    $page = $dataId;
    $offset = ($page - 1)  * $limit;

    $postList = $db->prepare('SELECT * FROM projects ' . $filterSql . ' ORDER BY project_id DESC LIMIT ' . $limit . ' OFFSET ' . $offset);
    $postList->execute(array());
    $postGet = $postList->fetchAll(PDO::FETCH_ASSOC); ?>

    <div class="project-list-container project-list">

        <?php if ($postList->rowCount() > 0) {
            foreach ($postGet as $row) {

                $category = $db->prepare('SELECT category_name, category_url, category_id FROM categories WHERE category_id=?');
                $category->execute(array($row['project_category']));
                $categoryGet = $category->fetch(PDO::FETCH_ASSOC); ?>

                <a href="<?php echo $websiteUrl . '/detail?project_url=' . $row['project_url'] ?>" class="page-btn" data-name="detail" title='<?php echo $row['project_title'] ?>'>
                    <div class="item project-item" last-id='<?php echo $row['project_id'] ?>'>
                        <div class="image">
                            <img src="<?php echo $websiteUrl . '/image/' . $row['project_image'] ?>" alt="<?php echo $row['project_title'] ?>">
                        </div>

                        <!-- Project Detail -->
                        <div class="detail">
                            <div class="nav">
                                <button class="close-btn" style="display:none">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 13.426 13.423">
                                        <path id="Icon_ionic-ios-close" fill='#fff' data-name="Icon ionic-ios-close" d="M19.589,18l4.8-4.8A1.124,1.124,0,0,0,22.8,11.616l-4.8,4.8-4.8-4.8A1.124,1.124,0,1,0,11.616,13.2l4.8,4.8-4.8,4.8A1.124,1.124,0,0,0,13.2,24.384l4.8-4.8,4.8,4.8A1.124,1.124,0,1,0,24.384,22.8Z" transform="translate(-11.285 -11.289)" />
                                    </svg>
                                </button>
                            </div>
                            <div class="bottom">
                                <div class="title">
                                    <h2><?php echo $row['project_title'] ?></h2>
                                </div>
                                <div class="description"><?php // echo $row['project_description'] ?></div>
                                <div class="sc-r">
                                    <div class="date">
                                        <?php $datetime = new DateTime($row['project_upload']);
                                        echo $datetime->format('d M Y'); ?>
                                    </div>
                                    <div class="read">
                                        <span>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" viewBox="0 0 30.849 19.28">
                                                <path id="Icon_metro-eye" fill='#fff' data-name="Icon metro-eye" d="M17.995,7.712a17.276,17.276,0,0,0-15.424,9.64,17.159,17.159,0,0,0,30.849,0,17.276,17.276,0,0,0-15.424-9.64ZM25.6,12.825a14.668,14.668,0,0,1,4.5,4.528,14.668,14.668,0,0,1-4.5,4.528,14.135,14.135,0,0,1-15.21,0,14.668,14.668,0,0,1-4.5-4.528,14.668,14.668,0,0,1,4.5-4.528c.118-.075.237-.148.357-.22a7.712,7.712,0,1,0,14.5,0q.18.107.357.22ZM17.995,14.46A2.892,2.892,0,1,1,15.1,11.568,2.892,2.892,0,0,1,17.995,14.46Z" transform="translate(-2.571 -7.712)" />
                                            </svg>
                                        </span>
                                        <span><?php echo $row['project_read'] ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>

        <?php }
        } else {
            echo "<p class='notif'>No other project found!</p>";
        } ?>

    </div>

<?php
}

// Blog
if ($dataName == 'blog') {

    if (isset($filter)) {
        if ($filter == 'all') {
            $filterSql = ' ';
        } else {
            $filterSql = ' WHERE blog_category = ' . $filter;
        }
    } else {
        $filterSql = ' ';
    }

    $limit = 6;
    $total = $db->query('SELECT COUNT(*) FROM blogs')->fetchColumn();
    $pages = ceil($total / $limit);
    $page = $dataId;
    $offset = ($page - 1)  * $limit;

    $postList = $db->prepare('SELECT * FROM blogs ' . $filterSql . ' ORDER BY blog_id DESC LIMIT ' . $limit . ' OFFSET ' . $offset);
    $postList->execute(array());
    $postGet = $postList->fetchAll(PDO::FETCH_ASSOC); ?>

    <div class="post-list-container blog-list">

        <?php if ($postList->rowCount() > 0) {
            foreach ($postGet as $row) {
                $category = $db->prepare('SELECT category_name, category_url, category_id FROM categories WHERE category_id=?');
                $category->execute(array($row['blog_category']));
                $categoryGet = $category->fetch(PDO::FETCH_ASSOC); ?>
                <div class="item">
                    <a href="<?php echo $websiteUrl . '/content?post_url=' . $row['blog_url'] ?>" class="page-btn" data-name="content" title='<?php echo $row['blog_title'] ?>'>
                        <div class="top">
                            <div class="image">
                                <img src="<?php echo $websiteUrl . '/image/' . $row['blog_image'] ?>" alt="<?php echo $row['blog_title'] ?>">
                            </div>
                            <div class="title">
                                <h2><?php echo $row['blog_title'] ?></h2>
                            </div>
                        </div>
                    </a>

                    <div class="bottom">
                        <div class="date">
                            <?php $datetime = new DateTime($row['blog_upload']);
                            echo $datetime->format('d M Y'); ?>
                        </div>
                        <a href="<?php echo $websiteUrl . '/blog?category_url=' . $categoryGet['category_url'] ?>" class="page-btn" data-name="blog" title='Category: <?php echo $categoryGet['category_name'] ?>'>
                            <div class="category"><?php echo $categoryGet['category_name'] ?></div>
                        </a>
                    </div>
                </div>
        <?php }
        } else {
            echo "<p class='notif'>No other articles found!</p>";
        } ?>

    </div>

<?php
}
