<section>
    <!-- Message List Nav -->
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
                    <input type="search" name="post_search" post-type="message" placeholder="Search...">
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
            <div class="item filter-btn" data="read">Read</div>
            <div class="item filter-btn" data="unread">Unread</div>
        </div>
    </div>

    <!-- Message List -->
    <div class="message-container">
        <div class="ap-mc-list message-list message-list-box">
            <?php
            $message = $db->prepare('SELECT * FROM messages ORDER BY message_id DESC LIMIT 6');
            $message->execute();
            $messageGet = $message->fetchAll(PDO::FETCH_ASSOC);
            if ($message->rowCount() > 0) {
                foreach ($messageGet as $row) { ?>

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

                <?php }
            } else { ?>
                <div class="notif">No message received yet!</div>
            <?php } ?>
        </div>
    </div>

    <!-- Pagination -->
    <div class="pagination-container message-pagination">
        <?php
        $limit = 6;
        $total = $db->query('SELECT COUNT(*) FROM messages')->fetchColumn();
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
                        <button class="page-number" title="message Page <?php echo $x ?>" data-id="<?php echo $x ?>">
                            <div class="item <?php if ($page == $x) {
                                                    echo 'selected';
                                                } ?>" id="num-message-<?php echo $x ?>"><?php echo $x ?></div>
                        </button>
                        <?php }
                    if ($page <= 5) {
                        if ($pages > 5) { ?>
                            <button class="item all-btn" title="Show all of them" data-name='message'>All</button>
                    <?php }
                    } ?>
                </div>

                <div class="more message-more <?php if ($page > 5) {
                                                    echo 'show';
                                                } ?>" data-name='message'>
                    <?php
                    for ($x = 6; $x <= $pages; $x++) { ?>
                        <button class="page-number" title="message Page <?php echo $x ?>" data-id="<?php echo $x ?>">
                            <div class="item <?php if ($page == $x) {
                                                    echo 'selected';
                                                } ?>" id="num-message-<?php echo $x ?>"><?php echo $x ?></div>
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
    $('.message-page-btn').addClass('selected-page');

    $('.page-name').text('Portfolio');

    $('.message-container').on('click', '.open-btn', function() {
        var data = $(this).attr('open-data')
        $('#' + data).addClass('detail-show');
    })

    $('.message-container').on('click', '.close-btn', function() {
        var data = $(this).attr('close-data')
        $('#' + data).removeClass('detail-show');
    })

    $('.message-container').on('click', '.dropBoxBtn', function() {
        var data = $(this).attr('data');
        $('#' + data).toggleClass('d-block');
    })

    // Show All Content
    $('.page-content').on('click', '.all-content-btn', function() {
        var dataId = $(this).attr('data-id');
        $('#content-' + dataId).addClass('show-all-content');
        var messageRead = true;
        $.ajax({
            type: 'post',
            url: '<?php echo $adminUrl ?>/process/message-process.php',
            data: {
                dataId,
                messageRead
            },
            success: function(result) {
                if ($.trim(result) == "success") {
                    $("#status-" + dataId).css('color', '#00cf00');
                    $("#status-" + dataId).text('Read');
                }
            }
        });
    });

    // Close All Content
    $('.page-content').on('click', '.close-content-btn', function() {
        var dataId = $(this).attr('data-id');
        $('#content-' + dataId).removeClass('show-all-content');
    });

    // Close Popup
    $('.message-container').on('click', '.close-popup-btn', function(e) {
        $('#delete-popup-container').removeClass('popup-show');
    })

    // Filter
    $('.filter-list-btn').on('click', function() {
        $('.filter-box').toggleClass('filter-show')
    });

    $('.filter-btn').on('click', function() {
        $('.filter-selected').removeClass('filter-selected')
        $(this).addClass('filter-selected');
        $('#num-message-1').click()
    })

    // Search
    $("#post-search-btn").on('click', function(e) {
        $(".overlay").fadeIn(5);
        e.preventDefault();
        var keywords = $('input[name="post_search"]').val();
        var type = 'message';
        $.ajax({
            type: 'post',
            url: '<?php echo $adminUrl ?>/process/search-process.php',
            data: {
                messageKeywords: keywords,
                messageType: type
            },
            success: function(result) {
                $(".overlay").fadeOut(1000);
                if ($.trim(result) == "empty") {
                    SnackBar({
                        message: "Please do not leave blank",
                        status: "warning"
                    });
                } else {
                    $(".message-list").remove();
                    $('.message-container .notif').remove()
                    $('.message-container').append(result);
                    $('.content').scrollTop(0);
                }
            }
        });
    });

    // Pagination
    $('section').on('click', '.page-number', function(e) {
        $(".overlay").fadeIn(5);
        var dataId = $(this).attr('data-id');
        var dataName = 'message';
        var listBox = 'message-list';
        var listContainer = 'message-container';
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

    $('.all-btn').on('click', function() {
        var dataName = $(this).attr('data-name');
        $('.' + dataName + '-more').toggleClass('show')
    })

    // Message Delete 
    $('section').on('click', '.message-delete-btn', function(e) {
        var dataId = $(this).attr('delete-id');
        $.ajax({
            type: 'post',
            url: '<?php echo $adminUrl ?>/process/message-process.php',
            data: {
                messageId: dataId,
                messageDelete: true
            },
            success: function(result) {
                const obj = JSON.parse(result);
                var status = obj.status;
                var messageId = obj.messageId;
                if (status == 'success') {
                    $('#message-' + messageId).remove();
                    SnackBar({
                        message: "Message deleted",
                        status: "danger"
                    });
                }
            }
        });
    });
</script>

<?php require 'footer.php'; ?>