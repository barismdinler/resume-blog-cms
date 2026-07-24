        <!-- Header -->
        <div class="header-box">

            <div class="nav">
                <div class="image">
                    <img id="profile-image" src="<?php echo $websiteUrl . '/image/' . $adminGet['ad_image'] ?>" onerror="this.onerror=null; this.src='<?php echo $websiteUrl . '/image/image-not-found.jpg' ?>'" alt="<?php echo $adminGet['ad_name'] ?>">
                </div>
                <div id="profile-name" class="name"><?php echo $adminGet['ad_name'] ?></div>
                <div id='profile-job' class="job"><?php echo $adminGet['ad_job'] ?></div>
                <div class="social-btn-list">
                    <?php
                    $social = $db->prepare('SELECT * FROM website_social WHERE social_status=?');
                    $social->execute(array(1));
                    $socialGet = $social->fetchAll(PDO::FETCH_ASSOC);
                    if ($social->rowCount() > 0) {
                        foreach ($socialGet as $row) {
                    ?>
                            <a href="<?php echo $row['social_url']; ?>" title="<?php echo $row['social_name'] ?>">
                                <div class="item">
                                    <img src="<?php echo $websiteUrl . '/svg-gallery/white-svg/' . $row['social_logo']; ?>" alt="<?php echo $row['social_name'] ?>">
                                </div>
                            </a>
                    <?php  }
                    } ?>
                </div>
                <?php
                $contact = $db->prepare('SELECT * FROM website_contact WHERE contact_id=?');
                $contact->execute(array(1));
                $contactGet = $contact->fetch(PDO::FETCH_ASSOC);
                ?>
                <div class="contact-box">
                    <a href="mailto:<?php echo $contactGet['contact_mail'] ?>" title='Send Mail'>
                        <div class="btn">
                            <span>Contact Me</span>
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="23.735" height="18.75" viewBox="0 0 23.735 18.75">
                                    <g id="Icon_feather-mail" data-name="Icon feather-mail" transform="translate(-0.633 -3.125)">
                                        <path id="Path_8" data-name="Path 8" d="M4.167,4.167H20.833A2.089,2.089,0,0,1,22.917,6.25v12.5a2.089,2.089,0,0,1-2.083,2.083H4.167A2.089,2.089,0,0,1,2.083,18.75V6.25A2.089,2.089,0,0,1,4.167,4.167Z" fill="none" stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.083" />
                                        <path id="Path_9" data-name="Path 9" d="M22.917,6.25,12.5,13.542,2.083,6.25" fill="none" stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.083" />
                                    </g>
                                </svg>
                            </span>
                        </div>
                    </a>
                </div>
            </div>
            <div class="bottom">
                © 2022 All rights reserved.
            </div>
        </div>