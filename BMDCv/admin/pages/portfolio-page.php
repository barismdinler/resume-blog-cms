<section>
    <!-- Post List Nav -->
    <div class="list-nav">
        <div class="main">
            <div class="btn-box">
                <button class="filter-list-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 33 30">
                        <path id="Icon_feather-filter" class="dark-icon-stroke" data-name="Icon feather-filter" d="M33,4.5H3L15,18.69V28.5l6,3V18.69Z" transform="translate(-1.5 -3)" fill="none" stroke="#000" stroke-linecap="round" stroke-linejoin="round" stroke-width="3"></path>
                    </svg>
                </button>

                <a href="<?php echo $adminUrl ?>/add-project" class="page-btn" data-name='add-project' title='Add Project'>
                    <div class="add-btn">
                        <span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 31.5 31.5">
                                <path id="Icon_awesome-plus" data-name="Icon awesome-plus" d="M29.25,14.625H19.125V4.5a2.25,2.25,0,0,0-2.25-2.25h-2.25a2.25,2.25,0,0,0-2.25,2.25V14.625H2.25A2.25,2.25,0,0,0,0,16.875v2.25a2.25,2.25,0,0,0,2.25,2.25H12.375V31.5a2.25,2.25,0,0,0,2.25,2.25h2.25a2.25,2.25,0,0,0,2.25-2.25V21.375H29.25a2.25,2.25,0,0,0,2.25-2.25v-2.25A2.25,2.25,0,0,0,29.25,14.625Z" transform="translate(0 -2.25)" fill="#fff"></path>
                            </svg>
                        </span>
                        <span class="name">New Add</span>
                    </div>
                </a>
            </div>

            <form>
                <div class="search-box">
                    <input type="search" name="post_search" post-type="blog" placeholder="Search...">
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
            <div class="item filter-btn" data="popular">Popular</div>
            <div class="item filter-btn" data="unpopular">Unpopular</div>
        </div>
    </div>

    <!-- Project List -->
    <div class="project-container">
        <div class="ap-post-list project-list">
            <?php

            $project = $db->prepare('SELECT * FROM projects ORDER BY project_id DESC LIMIT 6');
            $project->execute();
            $projectGet = $project->fetchAll(PDO::FETCH_ASSOC);
            if ($project->rowCount() > 0) {
                foreach ($projectGet as $row) { ?>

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

                <?php }
            } else { ?>
                <div class="notif">No projects added yet!</div>
            <?php } ?>
        </div>
    </div>

    <!-- Pagination -->
    <div class="pagination-container project-pagination">
        <?php
        $limit = 6;
        $total = $db->query('SELECT COUNT(*) FROM projects')->fetchColumn();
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
                        <button class="page-number" title="Project Page <?php echo $x ?>" data-id="<?php echo $x ?>">
                            <div class="item <?php if ($page == $x) {
                                                    echo 'selected';
                                                } ?>" id="num-project-<?php echo $x ?>"><?php echo $x ?></div>
                        </button>
                        <?php }
                    if ($page <= 5) {
                        if ($pages > 5) { ?>
                            <button class="item all-btn" title="Show all of them" data-name='project'>All</button>
                    <?php }
                    } ?>
                </div>

                <div class="more project-more <?php if ($page > 5) {
                                                    echo 'show';
                                                } ?>" data-name='project'>
                    <?php
                    for ($x = 6; $x <= $pages; $x++) { ?>
                        <button class="page-number" title="Project Page <?php echo $x ?>" data-id="<?php echo $x ?>">
                            <div class="item <?php if ($page == $x) {
                                                    echo 'selected';
                                                } ?>" id="num-project-<?php echo $x ?>"><?php echo $x ?></div>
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
    $('.portfolio-page-btn').addClass('selected-page');

    $('.page-name').text('Portfolio');

    $('.project-container').on('click', '.open-btn', function() {
        var data = $(this).attr('open-data')
        $('#' + data).addClass('detail-show');
    })

    $('.project-container').on('click', '.close-btn', function() {
        var data = $(this).attr('close-data')
        $('#' + data).removeClass('detail-show');
    })

    $('.project-container').on('click', '.dropBoxBtn', function() {
        var data = $(this).attr('data');
        $('#' + data).toggleClass('d-block');
    })

    // Close Popup
    $('.close-popup-btn').on('click', function() {
        $('#delete-popup-container').removeClass('popup-show');
    })

    // Post Delete 
    $('section').on('click', '.delete-btn', function(e) {
        var dataId = $(this).attr('delete-id');
        $.ajax({
            type: 'post',
            url: '<?php echo $adminUrl ?>/process/project-process.php',
            data: {
                postId: dataId,
                delete_popup: true
            },
            success: function(result) {
                const obj = JSON.parse(result);
                var status = obj.status;
                var postId = obj.postId;
                var postImage = obj.postImage;
                var postTitle = obj.postTitle;
                if (status == 'success') {
                    $('#popup-delete-btn').attr('data-id', postId)
                    $('#delete-popup-image').attr('src', '<?php echo $websiteUrl ?>/image/' + postImage);
                    $('#delete-popup-title').html(postTitle);
                    $('#delete-popup-container').addClass('popup-show');
                }

            }
        });
    });

    $('section').on('click', '.delete-popup-btn', function(e) {
        var dataId = $(this).attr('data-id');
        $.ajax({
            type: 'post',
            url: '<?php echo $adminUrl ?>/process/project-process.php',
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
                    $('#project-item-' + postId).remove();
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
        $('#num-project-1').click()
    })

    // Search
    $("#post-search-btn").on('click', function(e) {
        $(".overlay").fadeIn(5);
        e.preventDefault();
        var keywords = $('input[name="post_search"]').val();
        var type = 'project';
        $.ajax({
            type: 'post',
            url: '<?php echo $adminUrl ?>/process/search-process.php',
            data: {
                projectKeywords: keywords,
                projectType: type
            },
            success: function(result) {
                $(".overlay").fadeOut(1000);
                if ($.trim(result) == "empty") {
                    SnackBar({
                        message: "Please do not leave blank",
                        status: "warning"
                    });
                } else {
                    $(".project-list").remove();
                    $('.project-container .notif').remove()
                    $('.project-container').append(result);
                    $('.content').scrollTop(0);
                }
            }
        });
    });

    // Pagination
    $('.page-content').on('click', '.page-number', function(e) {
        $(".overlay").fadeIn(5);
        var dataId = $(this).attr('data-id');
        var dataName = 'project';
        var listBox = 'project-list';
        var listContainer = 'project-container';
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
</script>

<?php require 'footer.php'; ?>