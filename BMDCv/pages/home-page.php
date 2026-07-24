<section>
    <?php
    $admin = $db->prepare('SELECT * FROM website_admin WHERE ad_id=?');
    $admin->execute(array(1));
    $adminGet = $admin->fetch(PDO::FETCH_ASSOC);
    ?>

    <!-- Home Container  -->
    <div class="home-container">
        <!-- Profile Image -->
        <div class="home-image">
            <img src="<?php echo $websiteUrl . '/image/' . $adminGet['ad_image'] ?>" onerror="this.onerror=null; this.src='<?php echo $websiteUrl . '/image/image-not-found.jpg' ?>'" alt="<?php echo $adminGet['ad_name'] ?>">
        </div>
        <!-- Name -->
        <h1 class="ml12 name"><?php echo $adminGet['ad_name'] ?></h1>
        <!-- Job -->
        <div class="job"><?php echo $adminGet['ad_job'] ?></div>
        <!-- Button List -->
        <div class="btn-list">
            <a href="<?php echo $websiteUrl ?>/resume" class="page-btn" data-name='resume' title='Resume'>
                <div class="item">Who am I?</div>
            </a>
            <a href="<?php echo $websiteUrl ?>/portfolio" class="page-btn" data-name='portfolio' title='Portfolio'>
                <div class="item">Portfolio</div>
            </a>
            <a href="<?php echo $websiteUrl ?>/blog" class="page-btn" data-name='blog' title='Blog'>
                <div class="item">Blog</div>
            </a>
        </div>
    </div>
</section>

<script>
    // Wrap every letter in a span
    var textWrapper = document.querySelector('.ml12');
    textWrapper.innerHTML = textWrapper.textContent.replace(/\S/g, "<span class='letter'>$&</span>");

    anime.timeline({
            loop: true
        })
        .add({
            targets: '.ml12 .letter',
            translateX: [40, 0],
            translateZ: 0,
            opacity: [0, 1],
            easing: "easeOutExpo",
            duration: 5200,
            delay: (el, i) => 500 + 30 * i
        }).add({
            targets: '.ml12 .letter',
            translateX: [0, -30],
            opacity: [1, 0],
            easing: "easeInExpo",
            duration: 2100,
            delay: (el, i) => 100 + 30 * i
        });

    // Meta
    $('title').text('<?php echo $adminGet['ad_name'] . ' - ' . $adminGet['ad_job'] ?>');
    $('meta[name=description]').attr('content', '<?php echo $out = strlen($adminGet['ad_description']) > 100 ? substr($adminGet['ad_description'], 0, 100) . "..." : $adminGet['ad_description']; ?>');
    $('link[rel=canonical]').attr('href', '<?php echo $websiteUrl ?>/');
    $('link[rel=image_src]').attr('href', '<?php echo $websiteUrl . '/image/' . $adminGet['ad_image'] ?>');
    $('.selected-page').removeClass('selected-page');
    $('.home-page-btn').addClass('selected-page');
</script>