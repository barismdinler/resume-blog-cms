<?php
$contact = $db->prepare('SELECT * FROM website_contact WHERE contact_id=?');
$contact->execute(array(1));
$contactGet = $contact->fetch(PDO::FETCH_ASSOC);
if ($contact->rowCount() > 0) {
?>

    <!-- Contact -->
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
                Contact
            </div>
        </div>
      
        <!-- Contact Content -->
        <div class="contact-container">
            <!-- Detail -->
            <div class="detail">
                <div class="pn">Contact Us</div>
                <div class="title">
                    <h1>Get In Touch With Us</h1>
                </div>
                <div class="description">
                    <?php echo $contactGet['contact_description'] ?>
                </div>
                <div class="widget-list">
                    <div class="item">
                        <div class="icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 30 33">
                                <g id="Icon_feather-home" data-name="Icon feather-home" transform="translate(-3 -1.5)">
                                    <path id="Path_3" stroke='#fff' data-name="Path 3" d="M4.5,13.5,18,3,31.5,13.5V30a3,3,0,0,1-3,3H7.5a3,3,0,0,1-3-3Z" fill="none" stroke="#000" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" />
                                    <path id="Path_4" stroke='#fff' data-name="Path 4" d="M13.5,33V18h9V33" fill="none" stroke="#000" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" />
                                </g>
                            </svg>
                        </div>
                        <div class="desc">
                            <span>Our Location</span>
                            <div class="inp"><?php echo $contactGet['contact_addres'] ?></div>
                        </div>
                    </div>

                    <div class="item">
                        <div class="icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 32.835 32.895">
                                <path id="Icon_feather-phone" stroke='#fff' data-name="Icon feather-phone" d="M33,25.38v4.5a3,3,0,0,1-3.27,3,29.685,29.685,0,0,1-12.945-4.6,29.25,29.25,0,0,1-9-9A29.685,29.685,0,0,1,3.18,6.27,3,3,0,0,1,6.165,3h4.5a3,3,0,0,1,3,2.58A19.26,19.26,0,0,0,14.715,9.8a3,3,0,0,1-.675,3.165l-1.905,1.9a24,24,0,0,0,9,9l1.9-1.905a3,3,0,0,1,3.165-.675,19.26,19.26,0,0,0,4.215,1.05A3,3,0,0,1,33,25.38Z" transform="translate(-1.667 -1.5)" fill="none" stroke="#000" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" />
                            </svg>
                        </div>
                        <div class="desc">
                            <span>Phone Number</span>
                            <div class="inp"><?php echo $contactGet['contact_phone'] ?></div>
                        </div>
                    </div>

                    <div class="item">
                        <div class="icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" viewBox="0 0 34.178 27">
                                <g id="Icon_feather-mail" data-name="Icon feather-mail" transform="translate(-0.911 -4.5)">
                                    <path id="Path_5" data-name="Path 5" d="M6,6H30a3.009,3.009,0,0,1,3,3V27a3.009,3.009,0,0,1-3,3H6a3.009,3.009,0,0,1-3-3V9A3.009,3.009,0,0,1,6,6Z" fill="none" stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" />
                                    <path id="Path_6" data-name="Path 6" d="M33,9,18,19.5,3,9" fill="none" stroke="#fff" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" />
                                </g>
                            </svg>
                        </div>
                        <div class="desc">
                            <span>E-Mail Addres</span>
                            <div class="inp"><?php echo $contactGet['contact_mail'] ?></div>
                        </div>
                    </div>
                </div>
            </div>
         
            <!-- Form Box -->
            <div class="form-box">
                <form id="contact-form">
                    <div class="input-box">
                        <input type="text" name="messageName" placeholder="Name">
                    </div>

                    <div class="input-box">
                        <input type="text" name="messageEmail" placeholder='E-Mail'>
                    </div>

                    <div class="input-box">
                        <textarea name="messageContent" cols="30" rows="10" placeholder='Message'></textarea>
                    </div>

                    <div class="btn-box">
                        <button class="send-btn">Send</button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <script>
        // Page Title
        $('title').text('Contact - <?php echo $websiteName ?>');
        $('meta[name=description]').attr('content', 'For contact please send me a message at my email address or here.');
        $('link[rel=canonical]').attr('href', '<?php echo $websiteUrl ?>/contact');
        $('link[rel=image_src]').attr('href', '<?php echo $websiteUrl . "/image/" . $adminGet['ad_image'] ?>');
        $('.selected-page').removeClass('selected-page');
        $('.contact-page-btn').addClass('selected-page');

        // Message Send
        $("form#contact-form").on('submit', function(e) {
            e.preventDefault();

            var formData = new FormData(this);
            var messageSend = true;
            formData.append('messageSend', messageSend);

            $.ajax({
                type: 'post',
                url: '<?php echo $websiteUrl ?>/process/message.php',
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
                        $('form#contact-form').remove();
                        $('.form-box').html(animation);
                    }
                }
            });
        });
    </script>
<?php } ?>

<?php require 'footer.php'; ?>