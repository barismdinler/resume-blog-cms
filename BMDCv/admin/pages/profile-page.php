<section>
    <div class="setting-container">
        <!-- Settings From -->
        <div class="settings-editor-box">
            <?php
            $profile = $db->prepare('SELECT * FROM website_admin WHERE ad_id=?');
            $profile->execute(array(1));
            $profileGet = $profile->fetch(PDO::FETCH_ASSOC);
            ?>

            <!-- Profile Settings -->
            <div class="settings-form-box display-block" id="profile-settings">
                <form id="profile-data" method="post">
                    <div class="nav">
                        <div class="setting-name">Profile Settings</div>
                    </div>
                    <div class="input-box">
                        <span>Profile Image</span>
                        <input type="file" name="profile_image">
                    </div>
                    <div class="input-box">
                        <span>Name</span>
                        <input type="text" name="profile_name" value="<?php echo $profileGet['ad_name'] ?>">
                    </div>
                    <div class="input-box">
                        <span>Job</span>
                        <input type="text" name="profile_job" value="<?php echo $profileGet['ad_job'] ?>">
                    </div>
                    <div class="btn-box">
                        <button class="save-btn" type='submit'>Save</button>
                    </div>
                </form>
            </div>

            <!-- Resume Settings -->
            <div class="settings-form-box resume-settings" id="resume-settings">
                <div class="about-edit-box">
                    <form id="about-data" method="post">
                        <div class="nav">
                            <div class="setting-name">About Edit</div>
                        </div>
                        <div class="input-box">
                            <textarea name="aboutDescription" cols="30" rows="10" placeholder='About...'><?php echo $profileGet['ad_description'] ?></textarea>
                        </div>
                        <div class="btn-box">
                            <button class="save-btn" type='submit'>Save</button>
                        </div>
                    </form>
                </div>

                <div class="add-skill-box">
                    <form id="skill-data" method="post">
                        <div class="nav">
                            <div class="setting-name">Skill Add</div>
                        </div>
                        <div class="input-box">
                            <span>Skill Name</span>
                            <input type="text" name='skillName'>
                        </div>
                        <div class="percent-select input-box">
                            <span>Percent:</span>
                            <input type="range" name="skillPercent" id="range">
                            <div class="percent-preview" id='percent'>%50</div>
                        </div>
                        <div class="btn-box">
                            <button class="add-btn" type='submit'>Add</button>
                        </div>
                    </form>
                    <script>
                        var slider = document.getElementById("range");
                        var output = document.getElementById("percent");
                        output.innerHTML = slider.value;
                        slider.oninput = function() {
                            output.innerHTML = this.value + '%';
                        }
                    </script>

                    <div class="skill-list-box">
                        <?php
                        $skill = $db->prepare('SELECT *  FROM skills ORDER BY skill_id DESC');
                        $skill->execute();
                        $getSkills = $skill->fetchAll(PDO::FETCH_ASSOC);
                        foreach ($getSkills as $row) { ?>
                            <div class="item" id='skill-<?php echo $row['skill_id'] ?>'>
                                <div class="left">
                                    <div class="detail">
                                        <span><?php echo $row['skill_name'] ?></span>
                                        <div class="percent">%<?php echo $row['skill_percent'] ?></div>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar" style="width:<?php echo $row['skill_percent'] ?>%"></div>
                                    </div>
                                </div>
                                <button class="delete-btn skill-delete-btn" data-id='<?php echo $row['skill_id'] ?>'>
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 21 27">
                                        <path id="Icon_material-delete-forever" data-name="Icon material-delete-forever" d="M9,28.5a3.009,3.009,0,0,0,3,3H24a3.009,3.009,0,0,0,3-3v-18H9Zm3.69-10.68L14.805,15.7,18,18.885l3.18-3.18L23.3,17.82,20.115,21l3.18,3.18L21.18,26.3,18,23.115,14.82,26.3,12.7,24.18,15.885,21ZM23.25,6l-1.5-1.5h-7.5L12.75,6H7.5V9h21V6Z" transform="translate(-7.5 -4.5)"></path>
                                    </svg>
                                </button>
                            </div>
                        <?php } ?>
                    </div>
                </div>

                <div class="services-box" id="service-settings">
                    <form id="service-data" method="post">
                        <div class="nav">
                            <div class="setting-name">Service Add</div>
                        </div>
                        <div class="input-box">
                            <span>Service Name</span>
                            <input type="text" name='serviceName'>
                        </div>
                        <div class="input-box">
                            <span>Service Description</span>
                            <textarea name="serviceDescription" cols="30" rows="10"></textarea>
                        </div>
                        <div class="btn-box">
                            <button class="add-btn" type='submit'>Add</button>
                        </div>
                    </form>

                    <div class="service-list-box" id='service-list-box'>
                        <?php
                        $service = $db->prepare('SELECT *  FROM services ORDER BY service_id DESC');
                        $service->execute();
                        $getServices = $service->fetchAll(PDO::FETCH_ASSOC);
                        foreach ($getServices as $row) { ?>
                            <div class="item" id="service-<?php echo $row['service_id'] ?>">
                                <div class="left">
                                    <div class="detail">
                                        <span><?php echo $row['service_name'] ?></span>
                                    </div>
                                    <div class="service-description"><?php echo $row['service_description'] ?></div>
                                </div>
                                <button class="delete-btn service-delete-btn" data-id="<?php echo $row['service_id'] ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 21 27">
                                        <path id="Icon_material-delete-forever" data-name="Icon material-delete-forever" d="M9,28.5a3.009,3.009,0,0,0,3,3H24a3.009,3.009,0,0,0,3-3v-18H9Zm3.69-10.68L14.805,15.7,18,18.885l3.18-3.18L23.3,17.82,20.115,21l3.18,3.18L21.18,26.3,18,23.115,14.82,26.3,12.7,24.18,15.885,21ZM23.25,6l-1.5-1.5h-7.5L12.75,6H7.5V9h21V6Z" transform="translate(-7.5 -4.5)"></path>
                                    </svg>
                                </button>
                            </div>
                        <?php } ?>
                    </div>
                </div>

            </div>

            <!-- Password Settings -->
            <div class="settings-form-box" id="password-settings">
                <form id="password-data" method="post">
                    <div class="nav">
                        <div class="setting-name">Password Change</div>
                    </div>
                    <div class="input-box">
                        <span>New Password</span>
                        <input type="text" name="new_password">
                    </div>
                    <div class="input-box">
                        <span>New Password Repeat</span>
                        <input type="text" name="new_password_repeat">
                    </div>
                    <div class="btn-box">
                        <button class="save-btn" type='submit'>Save</button>
                    </div>
                </form>
            </div>

            <!-- Email Settings -->
            <div class="settings-form-box" id="mail-settings">
                <form id="mail-data" method="post">
                    <div class="nav">
                        <div class="setting-name">Email Change</div>
                    </div>
                    <div class="input-box">
                        <span>Old E-mail</span>
                        <input type="text" name="old_email">
                    </div>
                    <div class="input-box">
                        <span>Password</span>
                        <input type="text" name="old_password">
                    </div>
                    <div class="input-box">
                        <span>New E-Mail</span>
                        <input type="text" name="new_email">
                    </div>
                    <div class="btn-box">
                        <button class="save-btn" type='submit'>Save</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Settings Btm List -->
        <div class="settings-list">
            <div class="item open-btn" open-data='profile-settings'>
                <span>Profile Edit</span>
                <span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="31.5" height="10.484" viewBox="0 0 31.5 15.484">
                        <path id="Icon_awesome-long-arrow-alt-right" class="theme-icon-fill" data-name="Icon awesome-long-arrow-alt-right" d="M22.074,15.188H.844A.844.844,0,0,0,0,16.031v3.938a.844.844,0,0,0,.844.844h21.23v3.239a1.688,1.688,0,0,0,2.881,1.193l6.051-6.051a1.687,1.687,0,0,0,0-2.386l-6.051-6.051a1.688,1.688,0,0,0-2.881,1.193Z" transform="translate(0 -10.258)" />
                    </svg>
                </span>
            </div>
            <div class="item open-btn" open-data='resume-settings'>
                <span>Resume Edit</span>
                <span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="31.5" height="10.484" viewBox="0 0 31.5 15.484">
                        <path id="Icon_awesome-long-arrow-alt-right" class="theme-icon-fill" data-name="Icon awesome-long-arrow-alt-right" d="M22.074,15.188H.844A.844.844,0,0,0,0,16.031v3.938a.844.844,0,0,0,.844.844h21.23v3.239a1.688,1.688,0,0,0,2.881,1.193l6.051-6.051a1.687,1.687,0,0,0,0-2.386l-6.051-6.051a1.688,1.688,0,0,0-2.881,1.193Z" transform="translate(0 -10.258)" />
                    </svg>
                </span>
            </div>
            <div class="item open-btn" open-data='password-settings'>
                <span>Password Change</span>
                <span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="31.5" height="10.484" viewBox="0 0 31.5 15.484">
                        <path id="Icon_awesome-long-arrow-alt-right" class="theme-icon-fill" data-name="Icon awesome-long-arrow-alt-right" d="M22.074,15.188H.844A.844.844,0,0,0,0,16.031v3.938a.844.844,0,0,0,.844.844h21.23v3.239a1.688,1.688,0,0,0,2.881,1.193l6.051-6.051a1.687,1.687,0,0,0,0-2.386l-6.051-6.051a1.688,1.688,0,0,0-2.881,1.193Z" transform="translate(0 -10.258)" />
                    </svg>
                </span>
            </div>
            <div class="item open-btn" open-data='mail-settings'>
                <span>E-Mail Change</span>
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
    $('.profile-page-btn').addClass('selected-page');

    // Open Box
    $('.open-btn').on('click', function(e) {
        $('.display-block').removeClass('display-block');
        var openData = $(this).attr('open-data');
        $('#' + openData).addClass('display-block');
    })

    // Profile Settings
    $("form#profile-data").submit(function(e) {
        e.preventDefault();
        var formData = new FormData(this);
        formData.append('profileData', true);
        $.ajax({
            type: 'post',
            url: '<?php echo $adminUrl ?>/process/setting-process.php',
            data: formData,
            contentType: false,
            processData: false,
            success: function(result) {
                const obj = JSON.parse(result);
                var status = obj.status;
                var message = obj.message;
                var prImage = obj.prImage
                var prName = obj.prName
                var prJob = obj.prJob

                SnackBar({
                    message,
                    status
                })

                if (status == 'success') {
                    $('#profile-image').attr('src', prImage);
                    $('#profile-name').text(prName);
                    $('#profile-job').text(prJob);
                }
            }
        });
    });

    // About Settings
    $("form#about-data").submit(function(e) {
        e.preventDefault();
        var formData = new FormData(this);
        formData.append('aboutData', true);
        $.ajax({
            type: 'post',
            url: '<?php echo $adminUrl ?>/process/setting-process.php',
            data: formData,
            contentType: false,
            processData: false,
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
    });

    // Skills Add
    $("form#skill-data").submit(function(e) {
        e.preventDefault();
        var skillName = $('input[name="skillName"]').val();
        var skillPercent = $('input[name="skillPercent"]').val();
        var skillAdd = true;
        $.ajax({
            type: 'post',
            url: '<?php echo $adminUrl ?>/process/setting-process.php',
            data: {
                skillName,
                skillPercent,
                skillAdd
            },
            success: function(result) {
                const obj = JSON.parse(result);
                var status = obj.status;
                var message = obj.message;
                var skillId = obj.skillId;
                var item = obj.item;
                SnackBar({
                    message,
                    status
                })
                if (status == 'success') {
                    $('input[name="skillName"]').val('')
                    $('input[name="skillPercent"]').val(1)
                    $('#percent').html('1%')
                    $('.skill-list-box').prepend(item)
                }
            }
        });
    });

    // Skills Delete
    $('.skill-list-box').on('click', '.skill-delete-btn', function(e) {
        e.preventDefault();
        var deleteId = $(this).attr('data-id');
        var skillDelete = true;
        $.ajax({
            type: 'post',
            url: '<?php echo $adminUrl ?>/process/setting-process.php',
            data: {
                deleteId,
                skillDelete
            },
            success: function(result) {
                const obj = JSON.parse(result);
                var status = obj.status;
                var message = obj.message;
                SnackBar({
                    message,
                    status
                })
                if (status == 'danger') {
                    $('#skill-' + deleteId).remove();
                }
            }
        });
    });

    // Service Add
    $("form#service-data").submit(function(e) {
        e.preventDefault();
        var serviceName = $('input[name="serviceName"]').val();
        var serviceDescription = $('textarea[name="serviceDescription"]').val();
        var serviceAdd = true;
        $.ajax({
            type: 'post',
            url: '<?php echo $adminUrl ?>/process/setting-process.php',
            data: {
                serviceName,
                serviceDescription,
                serviceAdd
            },
            success: function(result) {
                const obj = JSON.parse(result);
                var status = obj.status;
                var message = obj.message;
                var serviceId = obj.serviceId;
                var item = obj.item;
                SnackBar({
                    message,
                    status
                })
                if (status == 'success') {
                    $('input[name="serviceName"]').val('')
                    $('textarea[name="serviceDescription"]').val('')
                    $('.service-list-box').prepend(item)
                }
            }
        });
    });

    // Service Delete
    $('.service-list-box').on('click', '.service-delete-btn', function(e) {
        e.preventDefault();
        var deleteId = $(this).attr('data-id');
        var serviceDelete = true;
        $.ajax({
            type: 'post',
            url: '<?php echo $adminUrl ?>/process/setting-process.php',
            data: {
                deleteId,
                serviceDelete
            },
            success: function(result) {
                const obj = JSON.parse(result);
                var status = obj.status;
                var message = obj.message;
                SnackBar({
                    message,
                    status
                })
                if (status == 'danger') {
                    $('#service-' + deleteId).remove();
                }
            }
        });
    });


    // Password Settings
    $("form#password-data").submit(function(e) {
        e.preventDefault();
        var formData = new FormData(this);
        formData.append('passwordData', true);

        $.ajax({
            type: 'post',
            url: '<?php echo $adminUrl ?>/process/setting-process.php',
            data: formData,
            contentType: false,
            processData: false,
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
    });

    // Mail Settings
    $("form#mail-data").submit(function(e) {
        e.preventDefault();
        var formData = new FormData(this);
        formData.append('mailData', true);

        $.ajax({
            type: 'post',
            url: '<?php echo $adminUrl ?>/process/setting-process.php',
            data: formData,
            contentType: false,
            processData: false,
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
    });
</script>