<section>
    <!-- Comment List Nav -->
    <div class="list-nav">
        <div class="main">
            <div class="btn-box">
                <button class="filter-list-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 33 30">
                        <path id="Icon_feather-filter" class="dark-icon-stroke" data-name="Icon feather-filter" d="M33,4.5H3L15,18.69V28.5l6,3V18.69Z" transform="translate(-1.5 -3)" fill="none" stroke="#000" stroke-linecap="round" stroke-linejoin="round" stroke-width="3"></path>
                    </svg>
                </button>
            </div>

            <form>
                <div class="search-box">
                    <input type="search" name="post_search" post-type="comment" placeholder="Search...">
                    <button class="btn" id="post-search-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="36.004" viewBox="0 0 35.997 36.004">
                            <path id="Icon_awesome-search" class="theme-icon-fill" data-name="Icon awesome-search" d="M35.508,31.127l-7.01-7.01a1.686,1.686,0,0,0-1.2-.492H26.156a14.618,14.618,0,1,0-2.531,2.531V27.3a1.686,1.686,0,0,0,.492,1.2l7.01,7.01a1.681,1.681,0,0,0,2.384,0l1.99-1.99a1.7,1.7,0,0,0,.007-2.391Zm-20.883-7.5a9,9,0,1,1,9-9A8.995,8.995,0,0,1,14.625,23.625Z"></path>
                        </svg>
                    </button>
                </div>
            </form>
        </div>

        <div class="filter-box">
            <div class="item filter-btn filter-selected" data="latest">Latest</div>
            <div class="item filter-btn" data="oldest">Oldest</div>
            <div class="item filter-btn" data="unrated">Unrated</div>
            <div class="item filter-btn" data="accepted">Accepted</div>
            <div class="item filter-btn" data="rejected">Rejected</div>
            <div class="item filter-btn" data="pinned">Pinned</div>
            <div class="item filter-btn" data="replied">Replied</div>
            <div class="item filter-btn" data="unreplied">Unreplied</div>
        </div>
    </div>

    <!-- Comment List -->
    <div class="comment-container">
        <div class="ap-mc-list comment-list comment-list-box">
            <?php
            $comment = $db->prepare('SELECT * FROM comments ORDER BY comment_id DESC LIMIT 6');
            $comment->execute();
            $commentGet = $comment->fetchAll(PDO::FETCH_ASSOC);
            if ($comment->rowCount() > 0) {
                foreach ($commentGet as $row) {
                    $postType = $row['post_type'];
                    $postDetail = $db->prepare('SELECT ' . $postType . '_url as url, ' . $postType . '_title as title FROM ' . $postType . 's WHERE ' . $postType . '_id=?');
                    $postDetail->execute(array($row['post_id']));
                    $postGet = $postDetail->fetch(PDO::FETCH_ASSOC); ?>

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

                <?php }
            } else { ?>
                <div class="notif">No comments yet!</div>
            <?php } ?>
        </div>
    </div>

    <!-- Pagination -->
    <div class="pagination-container comment-pagination">
        <?php
        $limit = 8;
        $total = $db->query('SELECT COUNT(*) FROM comments')->fetchColumn();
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
                        <button class="page-number" title="comment Page <?php echo $x ?>" data-id="<?php echo $x ?>">
                            <div class="item <?php if ($page == $x) {
                                                    echo 'selected';
                                                } ?>" id="num-comment-<?php echo $x ?>"><?php echo $x ?></div>
                        </button>
                        <?php }
                    if ($page <= 5) {
                        if ($pages > 5) { ?>
                            <button class="item all-btn" title="Show all of them" data-name='comment'>All</button>
                    <?php }
                    } ?>
                </div>

                <div class="more comment-more <?php if ($page > 5) {
                                                    echo 'show';
                                                } ?>" data-name='comment'>
                    <?php
                    for ($x = 6; $x <= $pages; $x++) { ?>
                        <button class="page-number" title="comment Page <?php echo $x ?>" data-id="<?php echo $x ?>">
                            <div class="item <?php if ($page == $x) {
                                                    echo 'selected';
                                                } ?>" id="num-comment-<?php echo $x ?>"><?php echo $x ?></div>
                        </button>
                    <?php } ?>
                </div>
            </div>

        <?php } ?>
    </div>

    <!-- Delete Popup -->
    <div class="delete-popup-container" id="delete-popup-container">
        <div class="popup">
            <div class="nav">
                <span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 30.849 30.85">
                        <path id="Icon_metro-warning" data-name="Icon metro-warning" d="M17.995,4.723,30.922,30.487H5.068L17.995,4.723Zm0-2.795a2.23,2.23,0,0,0-1.834,1.345L2.994,29.516c-1.009,1.793-.151,3.261,1.907,3.261H31.089c2.058,0,2.916-1.467,1.907-3.261h0L19.829,3.273a2.23,2.23,0,0,0-1.834-1.345Zm1.928,25.064a1.928,1.928,0,1,1-1.928-1.928A1.928,1.928,0,0,1,19.923,26.992Zm-1.928-3.856a1.928,1.928,0,0,1-1.928-1.928V15.424a1.928,1.928,0,1,1,3.856,0v5.784A1.928,1.928,0,0,1,17.995,23.136Z" transform="translate(-2.571 -1.928)" fill="#f10000" />
                    </svg>
                </span>
                <span>Permanently delete!</span>
            </div>
            <div class="detail">
                <div class="image"><img id="delete-popup-image" src="" alt=""></div>
                <div class="title" id="delete-popup-title">

                </div>
            </div>
            <div class="btn-list">
                <div class="cancel-btn close-popup-btn" close-data='delete-popup-container'>Cancel</div>
                <div class="delete-popup-btn" id="popup-delete-btn" data-id="">Delete</div>
            </div>
        </div>
    </div>
</section>

<script>
    $('.selected-page').removeClass('selected-page');
    $('.comment-page-btn').addClass('selected-page');

    $('.page-name').text('Portfolio');

    $('.comment-container').on('click', '.open-btn', function() {
        var data = $(this).attr('open-data')
        $('#' + data).addClass('detail-show');
    })

    $('.comment-container').on('click', '.close-btn', function() {
        var data = $(this).attr('close-data')
        $('#' + data).removeClass('detail-show');
    })

    $('.comment-container').on('click', '.dropBoxBtn', function() {
        var data = $(this).attr('data');
        $('#' + data).toggleClass('d-block');
    })

    $('.comment-container').on('click', '.all-content-btn', function() {
        var dataId = $(this).attr('data-id');
        $('#content-' + dataId).addClass('show-all-content');
    })

    // Close Popup
    $('.comment-container').on('click', '.close-popup-btn', function(e) {
        $('#delete-popup-container').removeClass('popup-show');
    })

    $('section').on('click', '.delete-popup-btn', function(e) {
        var dataId = $(this).attr('data-id');
        $.ajax({
            type: 'post',
            url: '<?php echo $adminUrl ?>/process/comment-process.php',
            data: {
                postId: dataId,
                post_delete: true
            },
            success: function(result) {
                const obj = JSON.parse(result);
                var status = obj.status;
                var postId = obj.postId;

                if (status == 'success') {
                    $('#delete-popup-container').removeClass('popup-show');
                    $('#comment-item-' + postId).remove();
                    SnackBar({
                        message: "Post deleted",
                        status: "danger"
                    });
                }

            }
        });
    });

    // Filter
    $('.filter-list-btn').on('click', function() {
        $('.filter-box').toggleClass('filter-show')
    });

    $('.filter-btn').on('click', function() {
        $('.filter-selected').removeClass('filter-selected')
        $(this).addClass('filter-selected');
        $('#num-comment-1').click()
    })

    // Search
    $("#post-search-btn").on('click', function(e) {
        $(".overlay").fadeIn(5);
        e.preventDefault();
        var keywords = $('input[name="post_search"]').val();
        var type = 'comment';
        $.ajax({
            type: 'post',
            url: '<?php echo $adminUrl ?>/process/search-process.php',
            data: {
                commentKeywords: keywords,
                commentType: type
            },
            success: function(result) {
                $(".overlay").fadeOut(1000);
                if ($.trim(result) == "empty") {
                    SnackBar({
                        message: "Please do not leave blank",
                        status: "warning"
                    });
                } else {
                    $(".comment-list").remove();
                    $('.comment-container .notif').remove()
                    $('.comment-container').append(result);
                    $('.content').scrollTop(0);
                }
            }
        });
    });

    // Pagination
    $('section').on('click', '.page-number', function(e) {
        $(".overlay").fadeIn(5);
        var dataId = $(this).attr('data-id');
        var dataName = 'comment';
        var listBox = 'comment-list';
        var listContainer = 'comment-container';
        var filter = $('.filter-selected').attr('data');

        $.ajax({
            type: 'post',
            url: '<?php echo $adminUrl ?>/process/pagination-process.php',
            data: {
                dataId,
                dataName,
                filter
            },
            success: function(result) {
                $(".overlay").fadeOut(1000);
                if ($.trim(result) == "empty") {
                    SnackBar({
                        message: "Please do not leave blank",
                        status: "warning"
                    });

                } else {
                    $('.' + listBox).remove();
                    $('.' + listContainer + " .notif").remove();
                    $('.' + dataName + '-pagination .selected').removeClass('selected');
                    $('#num-' + dataName + '-' + dataId).addClass('selected');
                    $('.' + listContainer).append(result);
                    $('.content').scrollTop(0);
                }
            }
        });
    });

    // Open All Content
    $('.all-btn').on('click', function() {
        var dataName = $(this).attr('data-name');
        $('.' + dataName + '-more').toggleClass('show')
    })

    // Close All Content
    $('.page-content').on('click', '.close-content-btn', function() {
        var dataId = $(this).attr('data-id');
        $('#content-' + dataId).removeClass('show-all-content');
    });

    // Status Change
    $('section').on('click', ".reject-btn, .accept-btn, .pinned-btn", function(e) {
        e.preventDefault();
        var dataType = $(this).attr('data-type');
        var dataId = $(this).attr('data-id');

        $.ajax({
            type: 'post',
            url: '<?php echo $adminUrl ?>/process/comment-process.php',
            data: {
                dataType: dataType,
                dataId: dataId,
                statusChange: true
            },
            success: function(result) {
                const obj = JSON.parse(result);
                var status = obj.status;

                if (status == 'success') {
                    if (dataType == 'unrated') {
                        $('.status-' + dataId).remove();
                        $('.comment-status-' + dataId).append('<span class="status-' + dataId + '" style="color:#FF9200;">Unrated</span>');
                    }

                    if (dataType == 'accept') {
                        $('.status-' + dataId).remove();
                        $('.comment-status-' + dataId).append('<span class="status-' + dataId + '" style="color:#00ec00;">Accept</span>');
                    }

                    if (dataType == 'reject') {
                        $('.status-' + dataId).remove();
                        $('.comment-status-' + dataId).append('<span class="status-' + dataId + '" style="color:#ec0000;">Reject</span>');
                    }

                    if (dataType == 'pinned') {
                        $('.status-' + dataId).remove();
                        $('.comment-status-' + dataId).append('<span class="status-' + dataId + '" style="color:#006eec;">Pinned</span>');
                    }
                }
            }
        });
    });

    // Reply Add
    $("section").on('click', '.reply-send-btn', function(e) {
        e.preventDefault();
        var dataId = $(this).attr('data-id');
        var dataContent = $('#reply-content-' + dataId).val();

        if (dataContent.trim() == '') {
            $('#reply-content-' + dataId).css('border', 'solid 2px red')
        } else {
            $('#reply-content-' + dataId).removeAttr("style")

            $.ajax({
                type: 'post',
                url: '<?php echo $adminUrl ?>/process/comment-process.php',
                data: {
                    dataId: dataId,
                    dataContent: dataContent,
                    replyAdd: true
                },
                success: function(result) {
                    const obj = JSON.parse(result);
                    var status = obj.status;
                    var content = obj.content;

                    if (status == 'success') {
                        $('#reply-get-' + dataId).html(content);
                        $('#reply-add-btn-' + dataId).html('Update');
                        $('.reply-check-btn-' + dataId).addClass('detail-show');
                        $('#reply-add-' + dataId).removeClass('detail-show');
                    }
                }
            });
        }

    });

    // Delete Reply
    $("section").on('click', '.delete-btn', function(e) {
        e.preventDefault();
        var dataId = $(this).attr('data-id');

        $.ajax({
            type: 'post',
            url: '<?php echo $adminUrl ?>/process/comment-process.php',
            data: {
                dataId: dataId,
                replyDelete: true
            },
            success: function(result) {
                const obj = JSON.parse(result);
                var status = obj.status;
                var deletedId = obj.deletedId;

                if (status == 'success') {
                    $('#reply-add-btn-' + dataId).html('Send');
                    $('.reply-check-btn-' + deletedId).removeClass('detail-show')
                    $('#reply-' + deletedId).removeClass('detail-show');
                }
            }
        });
    });

    // Comment Delete 
    $('section').on('click', '.comment-delete-btn', function(e) {
        var dataId = $(this).attr('delete-id');
        $.ajax({
            type: 'post',
            url: '<?php echo $adminUrl ?>/process/comment-process.php',
            data: {
                commentId: dataId,
                commentDelete: true
            },
            success: function(result) {
                const obj = JSON.parse(result);
                var status = obj.status;
                var commentId = obj.commentId;
                if (status == 'success') {
                    $('#comment-' + commentId).remove();
                    SnackBar({
                        message: "Comment deleted",
                        status: "danger"
                    });
                }
            }
        });
    });
</script>

<?php require 'footer.php'; ?>