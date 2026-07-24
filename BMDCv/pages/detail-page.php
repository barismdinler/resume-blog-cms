<?php
if (isset($_GET['project_url'])) {
    $detailUrl = $_GET['project_url'];
} else {
    if (isset($projectUrl)) {
        $detailUrl = $projectUrl;
    } else {
        // Erorr 
    }
}

$project = $db->prepare('SELECT * FROM projects WHERE project_url=?');
$project->execute(array($detailUrl));
$projectGet = $project->fetch(PDO::FETCH_ASSOC);
if ($project->rowCount() > 0) {

    // Clicks
    $articleUrl = $projectGet['project_url'];
    $postCookieUrl = @$_COOKIE[$articleUrl];
    if (!$postCookieUrl) {
        $cookieControl = true;
        setcookie('' . $articleUrl, "_", time() + 3600);
    } ?>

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
            <a href="<?php echo $websiteUrl ?>/portfolio" class="page-btn" data-name='portfolio' title="Portfolio">
                <div class="bc-f">
                    Portfolio
                </div>
            </a>
            <div class="arrow">
                <svg xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 13.503 23.619">
                    <path id="Icon_ionic-ios-arrow-back" class="dark-icon-fill" data-name="Icon ionic-ios-arrow-back" d="M15.321,18l8.937-8.93a1.688,1.688,0,0,0-2.391-2.384L11.742,16.8a1.685,1.685,0,0,0-.049,2.327L21.86,29.32a1.688,1.688,0,0,0,2.391-2.384Z" transform="translate(24.754 29.813) rotate(180)"></path>
                </svg>
            </div>
            <div class="page-name"><?php echo $projectGet['project_title'] ?></div>
        </div>

        <!-- Post Content -->
        <div class="project-content-box">

            <!-- Content -->
            <div class="project-content">

                <div class="project-image">
                    <img src="<?php echo $websiteUrl . '/image/' . $projectGet['project_image'] ?>" onerror="this.onerror=null; this.src='<?php echo $websiteUrl . '/image/image-not-found.jpg' ?>'" alt="<?php echo $projectGet['project_title'] ?>">
                </div>

                <div class="title">
                    <h1><?php echo $projectGet['project_title'] ?></h1>
                </div>

                <div class="description"><?php echo $projectGet['project_description'] ?></div>

                <div class="btn-list">
                    <?php
                    $config = $db->prepare('SELECT * FROM website_config WHERE ws_id=?');
                    $config->execute(array(1));
                    $configGet = $config->fetch(PDO::FETCH_ASSOC);
                    if ($configGet['ws_dwnld_btn'] == 1) { ?>
                        <a href="<?php echo $websiteUrl . '/image/' . $projectGet['project_image'] ?>" class="download-btn" title="Download Image" Download>Download</a>
                    <?php  } ?>
                    <button class="copy-btn" onclick="shareCopy('<?php echo $websiteUrl . '/image/' . $projectGet['project_image'] ?>')">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 31.5 36">
                            <path id="Icon_awesome-copy" fill="var(--theme-color)" data-name="Icon awesome-copy" d="M22.5,31.5v2.813A1.687,1.687,0,0,1,20.813,36H1.688A1.687,1.687,0,0,1,0,34.313V8.438A1.687,1.687,0,0,1,1.688,6.75H6.75V27.563A3.942,3.942,0,0,0,10.688,31.5Zm0-24.187V0H10.688A1.687,1.687,0,0,0,9,1.688V27.563a1.687,1.687,0,0,0,1.688,1.688H29.813A1.687,1.687,0,0,0,31.5,27.563V9H24.188A1.692,1.692,0,0,1,22.5,7.313Zm8.506-2.182L26.369.494A1.688,1.688,0,0,0,25.176,0H24.75V6.75H31.5V6.324a1.688,1.688,0,0,0-.494-1.193Z" />
                        </svg>
                    </button>
                </div>

                <div class="project-detail">
                    <div class="date">
                        <?php $datetime = new DateTime($projectGet['project_upload']);
                        echo $datetime->format('d M Y'); ?>
                    </div>

                    <!-- Share Btn -->
                    <div class="share-btn-list">
                        <?php
                        $pageUrl = $websiteUrl . '/detail?project_url=' . $projectGet['project_url'];
                        ?>
                        <a href="whatsapp://send?text=<?php echo $pageUrl ?>" title='Share Whatsapp'>
                            <div class="item">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 31.5 31.5">
                                    <path id="Icon_awesome-whatsapp" data-name="Icon awesome-whatsapp" d="M26.782,6.827A15.614,15.614,0,0,0,2.215,25.664L0,33.75l8.276-2.173a15.562,15.562,0,0,0,7.46,1.9h.007A15.76,15.76,0,0,0,31.5,17.866,15.671,15.671,0,0,0,26.782,6.827ZM15.743,30.846a12.951,12.951,0,0,1-6.609-1.807l-.471-.281L3.755,30.045l1.308-4.788-.309-.492a13,13,0,1,1,24.11-6.9,13.119,13.119,0,0,1-13.12,12.98Zm7.116-9.717c-.387-.2-2.306-1.139-2.665-1.266s-.619-.2-.879.2-1.005,1.266-1.237,1.533-.457.3-.844.1a10.617,10.617,0,0,1-5.309-4.641c-.4-.689.4-.64,1.146-2.13a.723.723,0,0,0-.035-.682c-.1-.2-.879-2.116-1.2-2.9-.316-.759-.64-.654-.879-.668s-.485-.014-.745-.014a1.445,1.445,0,0,0-1.041.485A4.383,4.383,0,0,0,7.8,14.4a7.641,7.641,0,0,0,1.589,4.036c.2.26,2.749,4.2,6.666,5.892,2.475,1.069,3.445,1.16,4.683.977a4,4,0,0,0,2.63-1.856,3.262,3.262,0,0,0,.225-1.856C23.505,21.417,23.245,21.319,22.859,21.129Z" transform="translate(0 -2.25)" fill="#6f6f6f" />
                                </svg>
                            </div>
                        </a>
                        <a href="http://pinterest.com/pin/create/link/?url=<?php echo $pageUrl ?>" title='Share Pinterest'>
                            <div class="item">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 27 35.094">
                                    <path id="Icon_awesome-pinterest-p" data-name="Icon awesome-pinterest-p" d="M14.344.457C7.13.457,0,5.266,0,13.05,0,18,2.784,20.813,4.472,20.813c.7,0,1.1-1.941,1.1-2.489,0-.654-1.666-2.046-1.666-4.767A9.5,9.5,0,0,1,13.774,3.9c4.788,0,8.332,2.721,8.332,7.72,0,3.734-1.5,10.737-6.349,10.737a3.122,3.122,0,0,1-3.248-3.08c0-2.658,1.856-5.231,1.856-7.973,0-4.655-6.6-3.811-6.6,1.814a8.26,8.26,0,0,0,.675,3.565c-.97,4.177-2.953,10.4-2.953,14.7,0,1.329.19,2.637.316,3.966.239.267.12.239.485.105C9.83,30.6,9.7,29.651,11.306,23.3c.865,1.645,3.1,2.531,4.873,2.531C23.646,25.833,27,18.555,27,12,27,5.013,20.967.457,14.344.457Z" transform="translate(0 -0.457)" fill="#6f6f6f" />
                                </svg>
                            </div>
                        </a>
                        <a href="https://twitter.com/share?url=<?php echo $pageUrl ?>" title='Share Twitter'>
                            <div class="item">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 36 30.212">
                                    <path id="Icon_feather-twitter" data-name="Icon feather-twitter" d="M34.5,4.5a16.35,16.35,0,0,1-4.71,2.3A6.72,6.72,0,0,0,18,11.295v1.5A15.99,15.99,0,0,1,4.5,6s-6,13.5,7.5,19.5a17.46,17.46,0,0,1-10.5,3c13.5,7.5,30,0,30-17.25A6.75,6.75,0,0,0,31.38,10,11.58,11.58,0,0,0,34.5,4.5Z" transform="translate(0 -2.868)" fill="none" stroke="#6f6f6f" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" />
                                </svg>
                            </div>
                        </a>
                        <button class="item" onclick="shareCopy('<?php echo $pageUrl ?>')" title="Copy Page Url">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 33 33">
                                <g id="Icon_feather-copy" data-name="Icon feather-copy" transform="translate(-1.5 -1.5)">
                                    <path id="Path_8" data-name="Path 8" d="M16.5,13.5H30a3,3,0,0,1,3,3V30a3,3,0,0,1-3,3H16.5a3,3,0,0,1-3-3V16.5A3,3,0,0,1,16.5,13.5Z" fill="none" stroke="#6f6f6f" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" />
                                    <path id="Path_9" data-name="Path 9" d="M7.5,22.5H6a3,3,0,0,1-3-3V6A3,3,0,0,1,6,3H19.5a3,3,0,0,1,3,3V7.5" fill="none" stroke="#6f6f6f" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" />
                                </g>
                            </svg>
                        </button>

                        <script>
                            // Copy
                            function shareCopy(val) {
                                copyText = val;
                                navigator.clipboard.writeText(copyText);
                                SnackBar({
                                    message: "Copy Url",
                                    status: "info"
                                });
                            }
                        </script>
                    </div>
                </div>
            </div>

            <!-- Relevant Post -->
            <div class="pr-relevant-container">
                <div class="relevant-nav">Relevant Post</div>
                <div class="post-list-container">
                    <?php
                    $post = $db->prepare('SELECT * FROM projects WHERE project_category=' . $projectGet['project_category'] . ' ORDER BY RAND() DESC LIMIT 2');
                    $post->execute();
                    $postGet = $post->fetchAll(PDO::FETCH_ASSOC);
                    if ($post->rowCount() > 0) {
                        foreach ($postGet as $row) {
                            $category = $db->prepare('SELECT category_name, category_url, category_id FROM categories WHERE category_id=?');
                            $category->execute(array($row['project_category']));
                            $categoryGet = $category->fetch(PDO::FETCH_ASSOC); ?>
                            <div class="item">
                                <a href="<?php echo $websiteUrl . '/detail?project_url=' . $row['project_url'] ?>" class="page-btn" data-name="detail" title='<?php echo $row['project_title'] ?>'>
                                    <div class="top">
                                        <div class="image">
                                            <img src="<?php echo $websiteUrl . '/image/' . $row['project_image'] ?>" onerror="this.onerror=null; this.src='<?php echo $websiteUrl . '/image/image-not-found.jpg' ?>'" alt="<?php echo $row['project_title'] ?>">
                                        </div>
                                        <div class="title">
                                            <h2><?php echo $row['project_title'] ?></h2>
                                        </div>
                                    </div>
                                </a>

                                <div class="bottom">
                                    <div class="date">
                                        <?php $datetime = new DateTime($row['project_upload']);
                                        echo $datetime->format('d M Y'); ?>
                                    </div>
                                    <a href="<?php echo $websiteUrl . '/portfolio?category_url=' . $categoryGet['category_url'] ?>" class="page-btn" data-name="portfolio" title='Category: <?php echo $categoryGet['category_name'] ?>'>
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
                        <div class="notif">No projects added yet!</div>
                    <?php } ?>
                </div>
            </div>

            <!-- Comment -->
            <div class="pr-comment-container">
                <!-- Comment Add -->
                <div class="comment-ad-container">
                    <div class="nav">Comment Add</div>
                    <div class="comment-form-box">
                        <form class="comment-form" id='comment-form'>
                            <div class="resp">
                                <div class="input-box">
                                    <input type="text" name="commentName" placeholder="Name">
                                </div>

                                <div class="input-box">
                                    <input type="text" name="commentEmail" placeholder="E-Mail">
                                </div>
                            </div>

                            <div class="input-box">
                                <textarea name="commentContent" cols="30" rows="10" placeholder='Comment'></textarea>
                            </div>

                            <div class="btn-box">
                                <button class="send-btn">Send</button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Comment List -->
                <div class="comment-list-container">
                    <div class="nav">Comments</div>
                    <div class="comment-list">
                        <?php
                        $comment = $db->prepare('SELECT * FROM comments WHERE post_id=? AND post_type=? AND (comment_status=? OR comment_status=?) ORDER BY comment_status=? DESC, comment_id DESC');
                        $comment->execute(array($projectGet['project_id'], 'project', 1, 3, 3));
                        $commentGet = $comment->fetchAll(PDO::FETCH_ASSOC);
                        if ($comment->rowCount() > 0) {
                            foreach ($commentGet as $row) { ?>
                                <div class="item">
                                    <div class="top">
                                        <div class="name">
                                            <span><?php echo $row['comment_name'] ?></span>
                                            <?php if ($row['comment_status'] == 3) { ?>
                                                <span>
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 15.279 22.512">
                                                        <path id="Icon_metro-pin" data-name="Icon metro-pin" d="M20.861,19.089l-7.514-4.338a1.928,1.928,0,1,0-1.928,3.338l7.513,4.338a1.928,1.928,0,0,0,1.929-3.338Zm-6.2-4.691,5.844,3.374L22.5,12.241,18.461,9.912l-3.8,4.487Zm-4.308,14.21,5.59-6.791-2.5-1.446-3.086,8.237ZM24.911,9.182,19.9,6.29a1.446,1.446,0,0,0-1.446,2.5l5.009,2.892a1.446,1.446,0,1,0,1.445-2.5Z" transform="translate(-10.356 -6.096)" fill="#0080ff"></path>
                                                    </svg>
                                                </span>
                                            <?php } ?>
                                        </div>
                                        <div class="date"><?php $datetime = new DateTime($row['comment_date']);
                                                            echo $datetime->format('d M Y'); ?> </div>
                                    </div>
                                    <div class="com-content">
                                        <?php echo $row['comment_content'] ?>
                                    </div>
                                    <?php if ($row['comment_reply'] == 1) { ?>
                                        <div class="reply">
                                            <div class="reply-name"><?php echo $adminName ?></div>
                                            <div class="reply-content">
                                                <?php echo $row['reply_content'] ?>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                        <?php }
                        } else {
                            echo '<div class="notif">Not comments yet!</div>';
                        } ?>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <script>
        // Comment Send
        $("form#comment-form").on('submit', function(e) {
            e.preventDefault();

            var formData = new FormData(this);
            var postId = <?php echo $projectGet['project_id'] ?>;
            var postType = 'project';
            var commentSend = true;
            formData.append('postId', postId);
            formData.append('postType', postType);
            formData.append('commentSend', commentSend);

            $.ajax({
                type: 'post',
                url: '<?php echo $websiteUrl ?>/process/comment.php',
                data: formData,
                contentType: false,
                processData: false,
                success: function(result) {
                    const obj = JSON.parse(result);
                    var status = obj.status;
                    var message = obj.message;
                    var animation = obj.animation;
                    SnackBar({
                        message,
                        status
                    })
                    if (status == "success") {
                        $('form#comment-form').remove();
                        $('.comment-form-box').html(animation);
                    }
                }
            });
        });

        // Meta
        $('title').text('<?php echo $projectGet['project_title'] . ' - ' . $websiteName ?>');
        $('meta[name=description]').attr('content', '<?php echo $out = strlen($projectGet['project_description']) > 100 ? substr($projectGet['project_description'], 0, 100) . "..." : $projectGet['project_description']; ?>');
        $('link[rel=canonical]').attr('href', '<?php echo $websiteUrl . '/detail?project_url=' . $projectGet['project_url'] ?>');
        $('link[rel=image_src]').attr('href', '<?php echo $websiteUrl . "/image/" . $projectGet['project_image'] ?>');
        $('.selected-page').removeClass('selected-page');
        $('.portfolio-page-btn').addClass('selected-page');
    </script>

    <?php
    if (isset($cookieControl) == true) { ?>
        <script type="text/javascript">
            $(document).ready(function() {
                setTimeout(function() {
                    $.ajax({
                        type: 'post',
                        url: '<?php echo $websiteUrl ?>/process/statistics.php',
                        data: {
                            postId: '<?php echo $projectGet['project_id'] ?>',
                            postType: 'project',
                            readCount: true
                        }
                    })
                }, 5000);
            });
        </script>
    <?php } ?>

<?php } else {
    require 'pages/404.php';
}
require 'footer.php'; ?>