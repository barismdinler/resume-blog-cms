<section>
    <div class="setting-container">
        <!-- Settings From -->
        <div class="settings-editor-box">
            <?php
            $config = $db->prepare('SELECT * FROM website_config WHERE ws_id=?');
            $config->execute(array(1));
            $configGet = $config->fetch(PDO::FETCH_ASSOC);
            ?>
            <!-- General Settings -->
            <form id="general-data" method="post">
                <div class="settings-form-box display-block" id="general-settings">
                    <div class="nav">
                        <div class="setting-name">General Settings</div>
                    </div>

                    <div class="input-box">
                        <span>Website Icon</span>
                        <input type="file" name="website_icon">
                    </div>

                    <div class="input-box">
                        <span>Website Background</span>
                        <input type="file" name="website_background">
                    </div>

                    <div class="color-input-box">
                        <span>Theme Color</span>
                        <input type="color" name="website_theme_color" value="<?php echo $configGet['ws_theme'] ?>">
                    </div>

                    <div class="color-input-box">
                        <span>Theme Text Color</span>
                        <input type="color" name="website_theme_text_color" value="<?php echo $configGet['ws_theme_text'] ?>">
                    </div>

                    <div class="btn-box">
                        <button class="save-btn" type='submit'>Save</button>
                    </div>

                    <div class="nav">
                        <div class="setting-name">Portfolio</div>
                    </div>
                    <div class="color-input-box">
                        <span>Projects Download Button</span>
                        <label class="switch">
                            <input type="checkbox" class="dwnld-btn-status btn" <?php if ($configGet['ws_dwnld_btn'] == 1) {
                                                                                    echo 'checked';
                                                                                } ?> status='<?php echo $configGet['ws_dwnld_btn'] ?>'>
                            <span class="slider round"></span>
                        </label>
                    </div>
                </div>
            </form>

            <?php
            $websiteSocial = $db->prepare("SELECT * FROM website_social ORDER BY social_id DESC");
            $websiteSocial->execute();
            $SocialGet = $websiteSocial->fetchAll(PDO::FETCH_ASSOC);
            ?>
            <!-- Social Settings -->
            <div class="settings-form-box" id="social-settings">
                <div class="nav">
                    <div class="setting-name">Social Settings</div>
                </div>

                <form id="social-data" method="post">
                    <div class="social-add-box">
                        <div class="add-input">
                            <div class="div" style="position:relative;">
                                <div class="logo-select-btn">
                                    <img class='select-btn-icon' src="<?php echo $websiteUrl ?>/svg-gallery/add-btn.svg" alt="">
                                </div>

                                <div class="logo-list-box">
                                    <div class="item social-detail" social-name='instagram' social-logo='instagram.svg'>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 31.518 31.51">
                                            <path id="Icon_awesome-instagram" data-name="Icon awesome-instagram" d="M15.757,9.914a8.079,8.079,0,1,0,8.079,8.079A8.066,8.066,0,0,0,15.757,9.914Zm0,13.331a5.252,5.252,0,1,1,5.252-5.252,5.262,5.262,0,0,1-5.252,5.252ZM26.051,9.584A1.884,1.884,0,1,1,24.166,7.7,1.88,1.88,0,0,1,26.051,9.584ZM31.4,11.5a9.325,9.325,0,0,0-2.545-6.6,9.387,9.387,0,0,0-6.6-2.545c-2.6-.148-10.4-.148-13,0a9.373,9.373,0,0,0-6.6,2.538,9.356,9.356,0,0,0-2.545,6.6c-.148,2.6-.148,10.4,0,13a9.325,9.325,0,0,0,2.545,6.6,9.4,9.4,0,0,0,6.6,2.545c2.6.148,10.4.148,13,0a9.325,9.325,0,0,0,6.6-2.545,9.387,9.387,0,0,0,2.545-6.6c.148-2.6.148-10.392,0-12.994ZM28.041,27.281a5.318,5.318,0,0,1-3,3c-2.074.823-7,.633-9.288.633s-7.221.183-9.288-.633a5.318,5.318,0,0,1-3-3c-.823-2.074-.633-7-.633-9.288s-.183-7.221.633-9.288a5.318,5.318,0,0,1,3-3c2.074-.823,7-.633,9.288-.633s7.221-.183,9.288.633a5.318,5.318,0,0,1,3,3c.823,2.074.633,7,.633,9.288S28.863,25.214,28.041,27.281Z" transform="translate(0.005 -2.238)" fill="#cc0081" />
                                        </svg>
                                    </div>

                                    <div class="item social-detail" social-name='facebook' social-logo='facebook.svg'>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 18.5 32">
                                            <path id="Icon_feather-facebook" data-name="Icon feather-facebook" d="M27,3H22.5A7.5,7.5,0,0,0,15,10.5V15H10.5v6H15V33h6V21h4.5L27,15H21V10.5A1.5,1.5,0,0,1,22.5,9H27Z" transform="translate(-9.5 -2)" fill="none" stroke="#4267b2" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                                        </svg>
                                    </div>

                                    <div class="item social-detail" social-name='twitter' social-logo='twitter.svg'>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 36 30.213">
                                            <path id="Icon_feather-twitter" data-name="Icon feather-twitter" d="M34.5,4.5a16.35,16.35,0,0,1-4.71,2.3A6.72,6.72,0,0,0,18,11.295v1.5A15.99,15.99,0,0,1,4.5,6s-6,13.5,7.5,19.5a17.46,17.46,0,0,1-10.5,3c13.5,7.5,30,0,30-17.25A6.75,6.75,0,0,0,31.38,10,11.58,11.58,0,0,0,34.5,4.5Z" transform="translate(0 -2.867)" fill="none" stroke="#1da1f2" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" />
                                        </svg>
                                    </div>

                                    <div class="item social-detail" social-name='reddit' social-logo='reddit.svg'>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="30.849" height="26.994" viewBox="0 0 30.849 26.994">
                                            <path id="Icon_metro-reddit" data-name="Icon metro-reddit" d="M10.283,21.208a1.928,1.928,0,1,1,1.928,1.928A1.928,1.928,0,0,1,10.283,21.208Zm11.568,0a1.928,1.928,0,1,1,1.928,1.928A1.928,1.928,0,0,1,21.851,21.208Zm.094,4.121a1.145,1.145,0,1,1,1.417,1.8,8.927,8.927,0,0,1-10.733,0,1.145,1.145,0,0,1,1.417-1.8,6.953,6.953,0,0,0,3.95,1.3A6.954,6.954,0,0,0,21.945,25.329Zm11.474-7.977a3.855,3.855,0,0,0-7.226-1.873,16.857,16.857,0,0,0-7.028-1.946l2.3-5.167,4.4,1.271a2.892,2.892,0,1,0,.181-2.331L21.144,5.889a1.145,1.145,0,0,0-1.363.634l-3.126,7.02A16.808,16.808,0,0,0,9.8,15.479a3.856,3.856,0,1,0-4.926,5.4A7.061,7.061,0,0,0,4.5,23.136c0,5.324,6.042,9.64,13.5,9.64s13.5-4.316,13.5-9.64a7.06,7.06,0,0,0-.373-2.256,3.856,3.856,0,0,0,2.3-3.528ZM28.6,7.592a1.085,1.085,0,1,1-1.085,1.085A1.085,1.085,0,0,1,28.6,7.592ZM4.5,17.352a1.928,1.928,0,0,1,3.671-.824,10.216,10.216,0,0,0-2.46,2.613A1.931,1.931,0,0,1,4.5,17.352Zm13.5,13.135c-6.189,0-11.207-3.291-11.207-7.351s5.017-7.351,11.207-7.351S29.2,19.077,29.2,23.136,24.184,30.487,17.995,30.487ZM30.281,19.141a10.216,10.216,0,0,0-2.46-2.613,1.928,1.928,0,1,1,2.46,2.613Z" transform="translate(-2.571 -5.783)" fill="#ff4500" />
                                        </svg>
                                    </div>

                                    <div class="item social-detail" social-name='youtube' social-logo='youtube.svg'>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 36.002 26.19">
                                            <g id="Icon_feather-youtube" data-name="Icon feather-youtube" transform="translate(0.001 -4.5)">
                                                <path id="Path_3" data-name="Path 3" d="M33.81,9.63a4.17,4.17,0,0,0-2.91-3C28.32,6,18,6,18,6S7.68,6,5.1,6.69a4.17,4.17,0,0,0-2.91,3,43.5,43.5,0,0,0-.69,7.935,43.5,43.5,0,0,0,.69,7.995A4.17,4.17,0,0,0,5.1,28.5c2.58.69,12.9.69,12.9.69s10.32,0,12.9-.69a4.17,4.17,0,0,0,2.91-3,43.5,43.5,0,0,0,.69-7.875,43.5,43.5,0,0,0-.69-8Z" fill="none" stroke="red" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" />
                                                <path id="Path_4" data-name="Path 4" d="M14.625,22.53l8.625-4.905-8.625-4.9Z" fill="none" stroke="red" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" />
                                            </g>
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <div class="input-box">
                                <input type="text" name="social_url" placeholder="Url...">
                            </div>
                        </div>
                        <div class="btn-box">
                            <button class="add-btn" type='submit'>Add</button>
                        </div>
                    </div>
                </form>

                <!-- Social List -->
                <div class="social-list-box">
                    <?php foreach ($SocialGet as $row) { ?>
                        <div class="item" id="social-<?php echo $row['social_id'] ?>">
                            <div class="detail">
                                <div class="logo">
                                    <img src="<?php echo $websiteUrl ?>/svg-gallery/<?php echo $row['social_logo'] ?>" alt="<?php echo $row['social_name'] ?>">
                                </div>
                                <div class="url"><?php echo $row['social_url'] ?></div>
                            </div>
                            <div class="btn-box">
                                <label class="switch">
                                    <input type="checkbox" class="social-status btn" <?php if ($row['social_status'] == 1) {
                                                                                            echo 'checked';
                                                                                        } ?> data-id='<?php echo $row['social_id']; ?>' status='<?php echo $row['social_status'] ?>'>
                                    <span class="slider round"></span>
                                </label>
                                <button class="social-delete-btn" data-id='<?php echo $row['social_id']; ?>'>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 21 27">
                                        <path id="Icon_material-delete-forever" data-name="Icon material-delete-forever" d="M9,28.5a3.009,3.009,0,0,0,3,3H24a3.009,3.009,0,0,0,3-3v-18H9Zm3.69-10.68L14.805,15.7,18,18.885l3.18-3.18L23.3,17.82,20.115,21l3.18,3.18L21.18,26.3,18,23.115,14.82,26.3,12.7,24.18,15.885,21ZM23.25,6l-1.5-1.5h-7.5L12.75,6H7.5V9h21V6Z" transform="translate(-7.5 -4.5)"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>

            <?php
            $websiteContact = $db->prepare("SELECT * FROM website_contact WHERE contact_id=?");
            $websiteContact->execute(array(1));
            $contactGet = $websiteContact->fetch(PDO::FETCH_ASSOC);
            ?>
            <!-- Contact Settings -->
            <div class="settings-form-box" id="contact-settings">
                <form id="contact-data" method="post">
                    <div class="nav">
                        <div class="setting-name">Contact Settings</div>
                    </div>

                    <div class="input-box">
                        <span>Description</span>
                        <textarea name="contact_description" id="" cols="30" rows="10"><?php echo $contactGet['contact_description'] ?></textarea>
                    </div>

                    <div class="input-box">
                        <span>Addres</span>
                        <input type="text" name="contact_addres" value="<?php echo $contactGet['contact_addres'] ?>">
                    </div>

                    <div class="input-box">
                        <span>Phone Number</span>
                        <input type="text" name="contact_phone" value="<?php echo $contactGet['contact_phone'] ?>">
                    </div>

                    <div class="input-box">
                        <span>E-Mail Addres</span>
                        <input type="text" name="contact_mail" value="<?php echo $contactGet['contact_mail'] ?>">
                    </div>

                    <div class="btn-box">
                        <button class="save-btn" type='submit'>Save</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Settings Btn List -->
        <div class="settings-list">
            <div class="item open-btn" open-data='general-settings'>
                <span>General</span>
                <span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="31.5" height="10.484" viewBox="0 0 31.5 15.484">
                        <path id="Icon_awesome-long-arrow-alt-right" class="theme-icon-fill" data-name="Icon awesome-long-arrow-alt-right" d="M22.074,15.188H.844A.844.844,0,0,0,0,16.031v3.938a.844.844,0,0,0,.844.844h21.23v3.239a1.688,1.688,0,0,0,2.881,1.193l6.051-6.051a1.687,1.687,0,0,0,0-2.386l-6.051-6.051a1.688,1.688,0,0,0-2.881,1.193Z" transform="translate(0 -10.258)" />
                    </svg>
                </span>
            </div>
            <div class="item open-btn" open-data='social-settings'>
                <span>Social</span>
                <span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="31.5" height="10.484" viewBox="0 0 31.5 15.484">
                        <path id="Icon_awesome-long-arrow-alt-right" class="theme-icon-fill" data-name="Icon awesome-long-arrow-alt-right" d="M22.074,15.188H.844A.844.844,0,0,0,0,16.031v3.938a.844.844,0,0,0,.844.844h21.23v3.239a1.688,1.688,0,0,0,2.881,1.193l6.051-6.051a1.687,1.687,0,0,0,0-2.386l-6.051-6.051a1.688,1.688,0,0,0-2.881,1.193Z" transform="translate(0 -10.258)" />
                    </svg>
                </span>
            </div>
            <div class="item open-btn" open-data='contact-settings'>
                <span>Contact</span>
                <span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="31.5" height="10.484" viewBox="0 0 31.5 15.484">
                        <path id="Icon_awesome-long-arrow-alt-right" class="theme-icon-fill" data-name="Icon awesome-long-arrow-alt-right" d="M22.074,15.188H.844A.844.844,0,0,0,0,16.031v3.938a.844.844,0,0,0,.844.844h21.23v3.239a1.688,1.688,0,0,0,2.881,1.193l6.051-6.051a1.687,1.687,0,0,0,0-2.386l-6.051-6.051a1.688,1.688,0,0,0-2.881,1.193Z" transform="translate(0 -10.258)" />
                    </svg>
                </span>
            </div>
        </div>
    </div>
</section>

<script>
    $('.selected-page').removeClass('selected-page');
    $('.setting-page-btn').addClass('selected-page');

    // Open Box
    $('.open-btn').on('click', function(e) {
        $('.display-block').removeClass('display-block');
        var openData = $(this).attr('open-data');
        $('#' + openData).addClass('display-block');
    })

    // General Settings
    $("form#general-data").submit(function(e) {
        e.preventDefault();
        $(".overlay").fadeIn(5);
        $(".overlay").css('pointer-events', 'auto');

        var formData = new FormData(this);
        formData.append('general_data', true);
        $.ajax({
            type: 'post',
            url: '<?php echo $adminUrl ?>/process/setting-process.php',
            data: formData,
            contentType: false,
            processData: false,
            success: function(result) {
                $(".overlay").fadeOut(1000);
                $(".overlay").css('pointer-events', 'none');
                const obj = JSON.parse(result);
                var status = obj.status;
                var message = obj.message;
                var bgImage = obj.bgImage;
                var wsIcon = obj.wsIcon;
                var themeColor = obj.themeColor;
                var themeTextColor = obj.themeTextColor;

                SnackBar({
                    message,
                    status
                });

                if (status == 'success') {
                    $('#bg').css('background-image', 'url(' + bgImage + ')');
                    $('#website-icon').attr('href', wsIcon);
                    $('#nav-favicon').attr('src', wsIcon);
                    $("body").get(0).style.setProperty("--theme-color", themeColor);
                    $("body").get(0).style.setProperty("--theme-text-color", themeTextColor);
                }
            }
        });
    });


    /* Download Button Status */
    $('.dwnld-btn-status').on('click', function() {
        var btnStatusId = $(this).attr('status');
        var btnStatus = true;

        if ($(this).attr('status') == 2) {
            btnStatusId = 1;
            $(this).attr('status', btnStatusId)
        } else {
            btnStatusId = 2;
            $(this).attr('status', btnStatusId)
        }

        $.ajax({
            type: 'post',
            url: '<?php echo $adminUrl ?>/process/setting-process.php',
            data: {
                btnStatusId,
                btnStatus
            },
            success: function(result) {
                const obj = JSON.parse(result);
                var status = obj.status;
                var message = obj.message;
                SnackBar({
                    message,
                    status
                })
            }
        });
    })

    /* Show Dropdown List */
    $('.logo-select-btn').on('click', function() {
        $('.logo-list-box').toggleClass('show')
    })

    /* Social Select */
    $('.social-detail').on('click', function() {
        $('.selected').removeClass('selected');
        $(this).addClass('selected');
        $('.logo-list-box').removeClass('show');
        var socialLogo = $(this).attr('social-logo');
        $('.select-btn-icon').attr('src', '<?php echo $websiteUrl ?>/svg-gallery/' + socialLogo)
    })

    // Social Settings
    $("form#social-data").submit(function(e) {
        e.preventDefault();

        if ($('.social-detail').hasClass('selected')) {
            var socialUrl = $('input[name="social_url"]').val();
            var socialName = $('.social-detail.selected').attr('social-name');
            var socialLogo = $('.social-detail.selected').attr('social-logo');
            var socialAdd = true;

            $.ajax({
                type: 'post',
                url: '<?php echo $adminUrl ?>/process/setting-process.php',
                data: {
                    socialName,
                    socialLogo,
                    socialUrl,
                    socialAdd
                },
                success: function(result) {
                    if ($.trim(result) == "empty") {
                        SnackBar({
                            message: 'Please do not leave blank.',
                            status: 'warning'
                        })
                    } else if ($.trim(result) == "error") {
                        SnackBar({
                            message: 'Something went wrong',
                            status: 'danger'
                        })
                    } else {
                        $('.social-list-box').html(result);
                        $('.selected').removeClass('selected');
                        $('.select-btn-icon').attr('src', '<?php echo $websiteUrl ?>/svg-gallery/add-btn.svg')
                        $('input[name="social_url"]').val('');

                        SnackBar({
                            message: 'Added social media button',
                            status: 'success'
                        })
                    }
                }
            });
        } else {
            SnackBar({
                message: 'Please choose social media',
                status: 'warning'
            })
        }

    });

    /* Social Delete */
    $('.page-content').on('click', '.social-delete-btn', function() {
        var socialId = $(this).attr('data-id');
        var socialDelete = true;

        $.ajax({
            type: 'post',
            url: '<?php echo $adminUrl ?>/process/setting-process.php',
            data: {
                socialId,
                socialDelete
            },
            success: function(result) {
                const obj = JSON.parse(result);
                var status = obj.status;
                var message = obj.message;

                if (status == "danger") {
                    $('#social-' + socialId).remove()
                }
            }
        });
    })

    /* Social Status */
    $('.page-content').on('click', '.social-status', function() {
        var socialId = $(this).attr('data-id');
        var socialStatusId = $(this).attr('status');
        var socialStatus = true;

        if ($(this).attr('status') == 2) {
            socialStatusId = 1;
            $(this).attr('status', socialStatusId)
        } else {
            socialStatusId = 2;
            $(this).attr('status', socialStatusId)
        }

        $.ajax({
            type: 'post',
            url: '<?php echo $adminUrl ?>/process/setting-process.php',
            data: {
                socialId,
                socialStatusId,
                socialStatus
            },
            success: function(result) {
                const obj = JSON.parse(result);
                var status = obj.status;
                var message = obj.message;

                if (status == "danger") {
                    $('#social-' + socialId).remove()
                }
            }
        });
    })

    // Contact Settings
    $("form#contact-data").submit(function(e) {
        e.preventDefault();
        var formData = new FormData(this);
        formData.append('contact_data', true);

        $.ajax({
            type: 'post',
            url: '<?php echo $adminUrl ?>/process/setting-process.php',
            data: formData,
            contentType: false,
            processData: false,
            success: function(result) {
                if ($.trim(result) == "success") {
                    SnackBar({
                        message: "Success",
                        status: "success"
                    });
                }
                if ($.trim(result) == "empty") {
                    SnackBar({
                        message: "Please do not leave blank",
                        status: "warning"
                    });
                }
            }
        });
    });
</script>