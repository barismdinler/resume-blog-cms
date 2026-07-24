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
            Blog
        </div>
    </div>

    <!-- Category List -->
    <div class="category-list">
        <a href="<?php echo $websiteUrl . '/blog' ?>" class="page-btn" data-name='blog' title="All Categories">
            <div class="item <?php if (!isset($_GET['category_url']) && !isset($categoryUrl)) {
                                    echo 'category-selected';
                                } else {
                                    if (!isset($categoryUrl)) {
                                        $categoryUrl = $_GET['category_url'];
                                    }
                                    $categoryId = $db->prepare('SELECT category_url, category_id FROM categories WHERE category_url=? AND category_type=?');
                                    $categoryId->execute(array($categoryUrl, 'blog'));
                                    $categoryIdGet = $categoryId->fetch(PDO::FETCH_ASSOC);
                                    if (!$categoryId->rowCount() > 0) {
                                        echo 'category-selected';
                                    }
                                } ?>" data='all'>All</div>
        </a>
        <?php
        $category = $db->prepare('SELECT * FROM categories WHERE category_type=? ORDER BY category_id DESC');
        $category->execute(array('blog'));
        $categoryGet = $category->fetchAll(PDO::FETCH_ASSOC);
        if ($category->rowCount() > 0) {
            foreach ($categoryGet as $row) {
                $count = $db->prepare('SELECT * FROM blogs WHERE blog_category=?');
                $count->execute(array($row['category_id']));
                $countGet = $count->rowCount(); ?>
                <a href="<?php echo $websiteUrl . '/blog?category_url=' . $row['category_url'] ?>" class="page-btn" data-name="blog" title="<?php echo 'Category: ' . $row['category_name'] ?>">
                    <div class="item  <?php if (isset($_GET['category_url'])) {
                                            if ($_GET['category_url'] == $row['category_url']) {
                                                echo 'category-selected';
                                            }
                                        } else {
                                            if (isset($categoryUrl)) {
                                                if ($categoryUrl == $row['category_url']) {
                                                    echo 'category-selected';
                                                }
                                            }
                                        } ?>" data='<?php echo $row['category_id']; ?>'><?php echo $row['category_name'] ?><span class='category-count'>(<?php echo $countGet ?>)</span></div>
                </a>
        <?php }
        }  ?>

    </div>

    <!-- Post List -->
    <div class="blog-container">
        <div class="post-list-container blog-list">
            <?php
            if (isset($_GET['category_url']) || isset($categoryUrl)) {
                if ($categoryId->rowCount() > 0) {
                    $sqlWhere = 'WHERE blog_category=' . $categoryIdGet['category_id'];
                } else {
                    $sqlWhere = '';
                }
            } else {
                $sqlWhere = '';
            }

            $post = $db->prepare('SELECT * FROM blogs ' . $sqlWhere . ' ORDER BY blog_id DESC LIMIT 6');
            $post->execute();
            $postGet = $post->fetchAll(PDO::FETCH_ASSOC);
            if ($post->rowCount() > 0) {
                foreach ($postGet as $row) {
                    $category = $db->prepare('SELECT category_name, category_url, category_id FROM categories WHERE category_id=?');
                    $category->execute(array($row['blog_category']));
                    $categoryGet = $category->fetch(PDO::FETCH_ASSOC); ?>
                    <div class="item">
                        <a href="<?php echo $websiteUrl . '/content?post_url=' . $row['blog_url'] ?>" class="page-btn" data-name="content" title='<?php echo $row['blog_title'] ?>'>
                            <div class="top">
                                <div class="image">
                                    <img id="profile-image" src="<?php echo $websiteUrl . '/image/' . $row['blog_image']  ?>" onerror="this.onerror=null; this.src='<?php echo $websiteUrl . '/image/image-not-found.jpg' ?>'" alt="<?php echo $row['blog_title'] ?>">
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
                                <div class="category"><?php if ($category->rowCount() > 0) {
                                                            echo $categoryGet['category_name'];
                                                        } else {
                                                            echo '<div class="not-found">Not Found</div>';
                                                        } ?></div>
                            </a>
                        </div>
                    </div>
                <?php }
            } else { ?>
                <div class="notif">No articles added yet!</div>
            <?php } ?>
        </div>

    </div>

    <!-- Pagination -->
    <div class="pagination-container blog-pagination">
        <?php
        $limit = 6;
        $total = $db->query('SELECT COUNT(*) FROM blogs ' . $sqlWhere)->fetchColumn();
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
                        }
                    ?>
                        <button class="page-number" title="blog Page <?php echo $x ?>" data-id="<?php echo $x ?>" data-name="blog">
                            <div class="item <?php if ($page == $x) {
                                                    echo 'selected';
                                                } ?>" id="num-blog-<?php echo $x ?>"><?php echo $x ?></div>
                        </button>
                        <?php }
                    if ($page <= 5) {
                        if ($pages > 5) { ?>
                            <button class="item all-btn" title="Show all of them">All</button>
                    <?php }
                    } ?>
                </div>

                <div class="more blog-more <?php if ($page > 5) {
                                                echo 'show';
                                            } ?>">
                    <?php
                    for ($x = 6; $x <= $pages; $x++) { ?>
                        <button class="page-number" title="blog Page <?php echo $x ?>" data-id="<?php echo $x ?>" data-name="blog">
                            <div class="item <?php if ($page == $x) {
                                                    echo 'selected';
                                                } ?>" id="num-blog-<?php echo $x ?>"><?php echo $x ?></div>
                        </button>
                    <?php } ?>
                </div>
            </div>

        <?php } ?>
    </div>
</section>

<script>
    $('title').text('Blog - <?php echo $websiteName ?>');
    $('meta[name=description]').attr('content', 'Read and evaluate the latest blog posts I have shared for you.');
    $('link[rel=canonical]').attr('href', '<?php echo $websiteUrl ?>/blog');
    $('link[rel=image_src]').attr('href', '<?php echo $websiteUrl . "/image/" . $adminGet['ad_image'] ?>');
    $('.selected-page').removeClass('selected-page');
    $('.blog-page-btn').addClass('selected-page');
</script>

<?php require 'footer.php'; ?>