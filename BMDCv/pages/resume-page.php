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
            Resume
        </div>
    </div>
    <?php
    $admin = $db->prepare('SELECT * FROM website_admin WHERE ad_id=?');
    $admin->execute(array(1));
    $adminGet = $admin->fetch(PDO::FETCH_ASSOC);
    ?>

    <!-- Resume Container -->
    <div class="resume-container">
        <div class="resume-box">
            <!-- About -->
            <div class="about-box">
                <div class="title">
                    <h2>About</h2>
                </div>
                <div class="description">
                    <p>
                        <?php echo $adminGet['ad_description'] ?>
                    </p>
                </div>
            </div>

            <!-- Skills -->
            <div class="skill-box">
                <div class="title">
                    <h2>Skills</h2>
                </div>
                <div class="skill-list">
                    <?php
                    $skill = $db->prepare('SELECT * FROM skills ORDER BY skill_id');
                    $skill->execute();
                    $skillGet = $skill->fetchAll(PDO::FETCH_ASSOC);
                    foreach ($skillGet as $row) { ?>
                        <div class="item">
                            <div class="detail">
                                <span><?php echo $row['skill_name'] ?></span>
                                <div class="percent">%<?php echo $row['skill_percent'] ?></div>
                            </div>
                            <div class="progress">
                                <div class="progress-bar" style="width:<?php echo $row['skill_percent'] ?>%"></div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            </div>

            <!-- What I Do -->
            <div class="what-i-do-box">
                <div class="title">
                    <h2>What I Do</h2>
                </div>
                <div class="what-i-do-list">
                    <?php
                    $service = $db->prepare('SELECT * FROM services ORDER BY service_id');
                    $service->execute();
                    $serviceGet = $service->fetchAll(PDO::FETCH_ASSOC);
                    foreach ($serviceGet as $row) { ?>
                        <div class="item">
                            <div class="name"><?php echo $row['service_name'] ?></div>
                            <div class="description">
                                <?php echo $row['service_description'] ?>
                            </div>
                        </div>
                    <?php } ?>
                </div>

            </div>

            <!-- Statistics -->
            <div class="statistics">
                <div class="title">
                    <h2>Statistics</h2>
                </div>
                <div class="statistics-list">
                    <div class="item">
                        <div class="top">
                            <div class="name">Project</div>
                            <div class="icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 45 36">
                                    <path id="Icon_awesome-project-diagram" data-name="Icon awesome-project-diagram" d="M27,22.5H18a2.25,2.25,0,0,0-2.25,2.25v9A2.25,2.25,0,0,0,18,36h9a2.25,2.25,0,0,0,2.25-2.25v-9A2.25,2.25,0,0,0,27,22.5ZM13.5,2.25A2.25,2.25,0,0,0,11.25,0h-9A2.25,2.25,0,0,0,0,2.25v9A2.25,2.25,0,0,0,2.25,13.5H8.98l5.144,9A4.485,4.485,0,0,1,18,20.25h.02L13.5,12.341V9H29.25V4.5H13.5ZM42.75,0h-9A2.25,2.25,0,0,0,31.5,2.25v9a2.25,2.25,0,0,0,2.25,2.25h9A2.25,2.25,0,0,0,45,11.25v-9A2.25,2.25,0,0,0,42.75,0Z" fill="#bebebe" />
                                </svg>
                            </div>
                        </div>
                        <?php
                        $project = $db->prepare('SELECT * FROM projects');
                        $project->execute();
                        $projectCount = $project->rowCount();
                        ?>
                        <div class="count"><?php echo $projectCount ?></div>
                    </div>

                    <?php
                    $monthlyAnalysis = $db->prepare('SELECT 
                    SUM(read_count) as total_read,
                    SUM(visitor_count) as total_visitor,
                    SUM(comment_count) as total_comment
                    FROM daily_analytics');
                    $monthlyAnalysis->execute();
                    $monthlyGet = $monthlyAnalysis->fetch(PDO::FETCH_ASSOC);
                    ?>

                    <div class="item">
                        <div class="top">
                            <div class="name">Visitor</div>
                            <div class="icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 30.857 27.429">
                                    <path id="Icon_metro-users" data-name="Icon metro-users" d="M23.143,25.784V24.371A7.657,7.657,0,0,0,26.571,18c0-4.26,0-7.714-5.143-7.714S16.286,13.74,16.286,18a7.657,7.657,0,0,0,3.429,6.371v1.414C13.9,26.26,9.429,29.117,9.429,32.571h24c0-3.455-4.47-6.312-10.286-6.787Zm-11.807.662a16.287,16.287,0,0,1,5.351-2.154A9.67,9.67,0,0,1,15.6,22.711,9.816,9.816,0,0,1,14.357,18c0-2.3,0-4.482.82-6.261a5.581,5.581,0,0,1,4.265-3.2c-.453-2.049-1.659-3.4-4.87-3.4-5.143,0-5.143,3.454-5.143,7.714a7.657,7.657,0,0,0,3.429,6.371v1.414c-5.815.475-10.286,3.333-10.286,6.787h7.473a10.98,10.98,0,0,1,1.291-.982Z" transform="translate(-2.571 -5.143)" fill="#bebebe" />
                                </svg>
                            </div>
                        </div>
                        <div class="count"><?php echo number_shorten($monthlyGet['total_visitor']) ?></div>
                    </div>
                    <div class="item">
                        <div class="top">
                            <div class="name">Read</div>
                            <div class="icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 40.5 27">
                                    <path id="Icon_awesome-eye" data-name="Icon awesome-eye" d="M40.255,16.973A22.552,22.552,0,0,0,20.25,4.5,22.555,22.555,0,0,0,.245,16.974a2.275,2.275,0,0,0,0,2.052A22.552,22.552,0,0,0,20.25,31.5,22.555,22.555,0,0,0,40.255,19.026,2.275,2.275,0,0,0,40.255,16.973ZM20.25,28.125A10.125,10.125,0,1,1,30.375,18,10.125,10.125,0,0,1,20.25,28.125Zm0-16.875a6.7,6.7,0,0,0-1.78.266,3.364,3.364,0,0,1-4.7,4.7,6.735,6.735,0,1,0,6.484-4.97Z" transform="translate(0 -4.5)" fill="#bebebe" />
                                </svg>
                            </div>
                        </div>
                        <div class="count"><?php echo number_shorten($monthlyGet['total_read']) ?></div>
                    </div>
                    <div class="item">
                        <div class="top">
                            <div class="name">Comment</div>
                            <div class="icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 30 30">
                                    <path id="Icon_feather-message-circle" data-name="Icon feather-message-circle" d="M31.5,17.25a12.57,12.57,0,0,1-1.35,5.7A12.75,12.75,0,0,1,18.75,30a12.57,12.57,0,0,1-5.7-1.35L4.5,31.5l2.85-8.55A12.57,12.57,0,0,1,6,17.25a12.75,12.75,0,0,1,7.05-11.4,12.57,12.57,0,0,1,5.7-1.35h.75a12.72,12.72,0,0,1,12,12Z" transform="translate(-3 -3)" fill="none" stroke="#bebebe" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" />
                                </svg>
                            </div>
                        </div>
                        <div class="count"><?php echo number_shorten($monthlyGet['total_comment']) ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require 'footer.php' ?>

<script>
    $('title').text('Resume - <?php echo $websiteName ?>');
    $('meta[name=description]').attr('content', '<?php echo $out = strlen($adminGet['ad_description']) > 100 ? substr($adminGet['ad_description'], 0, 100) . "..." : $adminGet['ad_description']; ?>');
    $('link[rel=canonical]').attr('href', '<?php echo $websiteUrl ?>/resume');
    $('link[rel=image_src]').attr('href', '<?php echo $websiteUrl . '/image/' . $adminGet['ad_image'] ?>');
    $('.selected-page').removeClass('selected-page');
    $('.resume-page-btn').addClass('selected-page');
</script>