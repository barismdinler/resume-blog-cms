<section class='login-section'>
    <!-- Login Container -->
    <div class="login-container">
        <form action="" id="loginForm" onsubmit="return false;">
            <div class="form-box">
                <div class="title">Login</div>
                <div class="input-box">
                    <span>E-Mail</span>
                    <input type="email" name="user_email" value="">
                </div>
                <div class="input-box">
                    <span>Password</span>
                    <div class="password-box">
                        <div class="password-box">
                            <input type="password" name="user_password" id="password" value="">
                            <div class="btn" onclick="showPassword()">
                                <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 37.242 37.243">
                                    <g id="Icon_feather-eye-off" data-name="Icon feather-eye-off" transform="translate(0.621 0.621)">
                                        <path id="Path_587" class="theme-icon-stroke" data-name="Path 587" d="M26.91,26.91A15.105,15.105,0,0,1,18,30C7.5,30,1.5,18,1.5,18A27.675,27.675,0,0,1,9.09,9.09m5.76-2.73A13.68,13.68,0,0,1,18,6C28.5,6,34.5,18,34.5,18a27.75,27.75,0,0,1-3.24,4.785m-10.08-1.6a4.5,4.5,0,1,1-6.36-6.36" fill="none" stroke="#000" stroke-linecap="round" stroke-linejoin="round" stroke-width="3"></path>
                                        <path id="Path_588" class="theme-icon-stroke" data-name="Path 588" d="M1.5,1.5l33,33" fill="none" stroke="#000" stroke-linecap="round" stroke-linejoin="round" stroke-width="3"></path>
                                    </g>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="remember-me-box">
                    <span>
                        <input type="checkbox" name="remember_me">
                    </span>
                    <span>Remember Me</span>
                </div>
                <button class="login-form-btn">Login</button>
            </div>
        </form>
    </div>
</section>

<script>
    $(".login-form-btn").on('click', function(e) {
        e.preventDefault();
        var userEmail = $('input[name="user_email"]').val();
        var userPassword = $('input[name="user_password"]').val();
        var rememberMe = $('input[name="remember_me"]:checked').val();
        var login = true;
        $.ajax({
            type: 'post',
            url: '<?php echo $websiteUrl ?>/process/login.php',
            data: {
                userEmail,
                userPassword,
                rememberMe,
                login
            },
            success: function(result) {
                const obj = JSON.parse(result);
                var status = obj.status;
                var message = obj.message;
                var location = obj.location;
                SnackBar({
                    message,
                    status
                })
                if (status == "success") {
                    setInterval(function() {
                        window.location.href = location;
                    }, 1000);
                }
            }
        });
    });

    function showPassword() {
        var x = document.getElementById("password");
        if (x.type === "password") {
            x.type = "text";
            x.style.border = "solid";
            x.style.borderColor = "red";
        } else {
            x.type = "password";
            x.style.border = "none";
        }
    }

    $('title').text('Login - <?php echo $websiteName ?>');
    $('meta[name=description]').attr('content', 'Login to go to the administration panel.');
    $('link[rel=canonical]').attr('href', '<?php echo $websiteUrl ?>/login');
    $('link[rel=image_src]').attr('href', '<?php echo $websiteUrl . '/image/' . $adminGet['ad_image'] ?>');
    $('.selected-page').removeClass('selected-page');
</script>