<section>
    <!-- Bread Crumbs -->
    <div class="bread-crumbs">
        <div class="home">
            <a href="<?php echo $websiteUrl ?>/index" class="page-btn" data-name='index' title="Home">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 40.503 31.496">
                    <path id="Icon_awesome-home" data-name="Icon awesome-home" class="dark-icon-fill" d="M19.714,10.425,6.75,21.1V32.625A1.125,1.125,0,0,0,7.875,33.75l7.879-.02A1.125,1.125,0,0,0,16.874,32.6v-6.73A1.125,1.125,0,0,1,18,24.75h4.5a1.125,1.125,0,0,1,1.125,1.125V32.6a1.125,1.125,0,0,0,1.125,1.129l7.876.022a1.125,1.125,0,0,0,1.125-1.125V21.094L20.789,10.425A.857.857,0,0,0,19.714,10.425Zm20.477,7.257-5.878-4.845V3.1a.844.844,0,0,0-.844-.844H29.531a.844.844,0,0,0-.844.844V8.2l-6.3-5.179a3.375,3.375,0,0,0-4.289,0L.305,17.681A.844.844,0,0,0,.193,18.87l1.793,2.18a.844.844,0,0,0,1.189.115L19.714,7.542a.857.857,0,0,1,1.076,0l16.54,13.622a.844.844,0,0,0,1.188-.112l1.793-2.18a.844.844,0,0,0-.12-1.19Z" transform="translate(0.001 -2.254)"></path>
                </svg>
            </a>
        </div>
        <div class="bc-f">
            Portfolio
        </div>
    </div>

    <!-- Category List -->
    <div class="category-list" id="category-list-box">
        <a href="<?php echo $websiteUrl . '/portfolio' ?>" class="page-btn" data-name='portfolio' title="All Categories">
            <div class="item <?php if (!isset($_GET['category_url']) && !isset($categoryUrl)) {
                                    echo 'category-selected';
                                } else {
                                    if (!isset($categoryUrl)) {
                                        $categoryUrl = $_GET['category_url'];
                                    }
                                    $categoryId = $db->prepare('SELECT category_url, category_id FROM categories WHERE category_url=? AND category_type=?');
                                    $categoryId->execute(array($categoryUrl, 'portfolio'));
                                    $categoryIdGet = $categoryId->fetch(PDO::FETCH_ASSOC);
                                    if (!$categoryId->rowCount() > 0) {
                                        echo 'category-selected';
                                    }
                                } ?>" data="all">All</div>
        </a>
        <?php
        $category = $db->prepare('SELECT * FROM categories WHERE category_type=? ORDER BY category_id DESC');
        $category->execute(array('portfolio'));
        $categoryGet = $category->fetchAll(PDO::FETCH_ASSOC);
        if ($category->rowCount() > 0) {
            foreach ($categoryGet as $row) {
                $count = $db->prepare('SELECT * FROM projects WHERE project_category=?');
                $count->execute(array($row['category_id']));
                $countGet = $count->rowCount(); ?>
                <a href="<?php echo $websiteUrl . '/portfolio?category_url=' . $row['category_url'] ?>" class="page-btn" data-name="portfolio" title="<?php echo 'Category: ' . $row['category_name'] ?>">
                    <div class="item <?php if (isset($_GET['category_url'])) {
                                            if ($_GET['category_url'] == $row['category_url']) {
                                                echo 'category-selected';
                                            }
                                        } else {
                                            if (isset($categoryUrl)) {
                                                if ($categoryUrl == $row['category_url']) {
                                                    echo 'category-selected';
                                                }
                                            }
                                        } ?>" data='<?php echo $row['category_id'] ?>'><?php echo $row['category_name'] ?><span class='category-count'>(<?php echo $countGet ?>)</span></div>
                </a>
        <?php }
        }  ?>

    </div>

    <!-- Project List -->
    <div class="project-container">
        <div class="project-list-container project-list">
            <?php
            if (isset($_GET['category_url']) || isset($categoryUrl)) {
                if ($categoryId->rowCount() > 0) {
                    $sqlWhere = 'WHERE project_category=' . $categoryIdGet['category_id'];
                    $pCategoryId = $categoryIdGet['category_id'];
                } else {
                    $sqlWhere = '';
                    $pCategoryId = 0;
                }
            } else {
                $sqlWhere = '';
                $pCategoryId = 0;
            }

            $project = $db->prepare('SELECT * FROM projects ' . $sqlWhere . ' ORDER BY project_id DESC LIMIT 8');
            $project->execute();
            $projectGet = $project->fetchAll(PDO::FETCH_ASSOC);
            if ($project->rowCount() > 0) {
                foreach ($projectGet as $row) {
                    $category = $db->prepare('SELECT category_name, category_url, category_id FROM categories WHERE category_id=?');
                    $category->execute(array($row['project_category']));
                    $categoryGet = $category->fetch(PDO::FETCH_ASSOC); ?>

                    <a href="<?php echo $websiteUrl . '/detail?project_url=' . $row['project_url'] ?>" class="page-btn" data-name="detail" title='<?php echo $row['project_title'] ?>'>
                        <div class="item project-item" last-id='<?php echo $row['project_id'] ?>'>
                            <div class="image">
                                <img src="<?php echo $websiteUrl . '/image/' . $row['project_image'] ?>" onerror="this.onerror=null; this.src='<?php echo $websiteUrl . '/image/image-not-found.jpg' ?>'" alt="<?php echo $row['project_title'] ?>">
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
            } else { ?>
                <div class="notif">Not Photo Yet!</div>
            <?php } ?>
        </div>

    </div>

    <!-- Pagination -->
    <div class="pagination-container project-pagination">
        <?php
        $limit = 8;
        $total = $db->query('SELECT COUNT(*) FROM projects ' . $sqlWhere)->fetchColumn();
        $pages = ceil($total / $limit);
        $page = min($pages, filter_input(INPUT_GET, 1, FILTER_VALIDATE_INT, array(
            'options' => array(
                'default'   => 1,
                'min_range' => 1,
            ),
        )));
        $offset = ($page - 1)  * $limit;
        if ($total > 0) { ?>

            <div class="page-number-box">
                <div class="list">
                    <?php
                    for ($x = 1; $x <= $pages; $x++) {
                        if ($x > 5) {
                            break;
                        } ?>
                        <button class="page-number" title="Project Page <?php echo $x ?>" data-id="<?php echo $x ?>" data-name="project">
                            <div class="item <?php if ($page == $x) {
                                                    echo 'selected';
                                                } ?>" id="num-project-<?php echo $x ?>"><?php echo $x ?></div>
                        </button>
                        <?php }
                    if ($page <= 5) {
                        if ($pages > 5) { ?>
                            <button class="item all-btn" title="Show all of them">All</button>
                    <?php }
                    } ?>
                </div>
                <div class="more project-more <?php if ($page > 5) {
                                                    echo 'show';
                                                } ?>">
                    <?php
                    for ($x = 6; $x <= $pages; $x++) { ?>
                        <button class="page-number" title="Project Page <?php echo $x ?>" data-id="<?php echo $x ?>" data-name="project">
                            <div class="item <?php if ($page == $x) {
                                                    echo 'selected';
                                                } ?>" id="num-project-<?php echo $x ?>"><?php echo $x ?></div>
                        </button>
                    <?php } ?>
                </div>
            </div>
        <?php } ?>
    </div>
</section>

<script>
    $('title').text('Portfolio - <?php echo $websiteName ?>');
    $('meta[name=description]').attr('content', 'You can review the projects in my portfolio and give feedback.');
    $('link[rel=canonical]').attr('href', '<?php echo $websiteUrl ?>/porfolio');
    $('link[rel=image_src]').attr('href', '<?php echo $websiteUrl . "/image/" . $adminGet['ad_image'] ?>');
    $('.selected-page').removeClass('selected-page');
    $('.portfolio-page-btn').addClass('selected-page');
</script>
<?php require 'footer.php'; ?>