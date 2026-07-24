<?php
require_once '../../system/config.php';

extract($_POST);

// General Settings
if (isset($general_data)) {

    if ($_FILES["website_background"]["size"] > 0 || $_FILES["website_icon"]["size"] > 0) {

        $imageSelect = $db->prepare('SELECT ws_id, ws_icon, ws_background FROM website_config WHERE ws_id=?');
        $imageSelect->execute(array(1));
        $getImage = $imageSelect->fetch(PDO::FETCH_ASSOC);

        if ($_FILES["website_background"]["size"] > 0 && $_FILES["website_icon"]["size"] > 0) {

            $imagename_1 = $_FILES['website_background']['name'];
            $image_1 = substr(uniqid(rand()), 0, 6) . "_" . $imagename_1;
            $source_1 = $_FILES['website_background']['tmp_name'];
            $target_1 = "../../image/" . $image_1;
            $type_1 = $_FILES["website_background"]["type"];

            $imagename_2 = $_FILES['website_icon']['name'];
            $image_2 = substr(uniqid(rand()), 0, 6) . "_" . $imagename_2;
            $source_2 = $_FILES['website_icon']['tmp_name'];
            $target_2 = "../../image/" . $image_2;
            $type_2 = $_FILES["website_icon"]["type"];

            move_uploaded_file($source_1, $target_1);
            move_uploaded_file($source_2, $target_2);
            $typeArray = array($type_1, $type_2);
            $sqlData = 'ws_background=?, ws_icon=?, ws_theme=?, ws_theme_text=? ';
            $array = array($image_1, $image_2, $website_theme_color, $website_theme_text_color, 1);

            if ($getImage) {
                if (file_exists('../../image/' . $getImage['ws_icon'])) {
                    $oldImage = "../../image/" . $getImage["ws_icon"];
                    if (unlink($oldImage));
                }
                if (file_exists('../../image/' . $getImage['ws_background'])) {
                    $oldImage = "../../image/" . $getImage["ws_background"];
                    if (unlink($oldImage));
                }
            }
        } else {

            if ($_FILES["website_background"]["size"] > 0) {

                $imagename_1 = $_FILES['website_background']['name'];
                $image_1 = substr(uniqid(rand()), 0, 6) . "_" . $imagename_1;
                $source_1 = $_FILES['website_background']['tmp_name'];
                $target_1 = "../../image/" . $image_1;
                $type_1 = $_FILES["website_background"]["type"];

                move_uploaded_file($source_1, $target_1);
                $sqlData = 'ws_background=?, ws_theme=?, ws_theme_text=? ';
                $typeArray = $type_1;
                $array = array($image_1, $website_theme_color, $website_theme_text_color, 1);

                if ($getImage) {
                    if (file_exists('../../image/' . $getImage['ws_background'])) {
                        $oldImage = "../../image/" . $getImage["ws_background"];
                        if (unlink($oldImage));
                    }
                }
            } else {

                if ($_FILES["website_icon"]["size"] > 0) {
                    $imagename_2 = $_FILES['website_icon']['name'];
                    $image_2 = substr(uniqid(rand()), 0, 6) . "_" . $imagename_2;
                    $source_2 = $_FILES['website_icon']['tmp_name'];
                    $target_2 = "../../image/" . $image_2;
                    $type_2 = $_FILES["website_icon"]["type"];

                    move_uploaded_file($source_2, $target_2);
                    $sqlData = 'ws_icon=?, ws_theme=?, ws_theme_text=? ';
                    $typeArray = $type_2;
                    $array = array($image_2, $website_theme_color, $website_theme_text_color, 1);

                    if ($getImage) {
                        if (file_exists('../../image/' . $getImage['ws_icon'])) {
                            $oldImage = "../../image/" . $getImage["ws_icon"];
                            if (unlink($oldImage));
                        }
                    }
                }
            }
        }
        $edit = $db->prepare('UPDATE website_config SET ' . $sqlData . ' WHERE ws_id=?');
        $edit->execute($array);
        if ($edit) {
            $websiteConfig = $db->prepare("SELECT * FROM website_config ORDER BY ws_id DESC");
            $websiteConfig->execute();
            $configGet = $websiteConfig ->fetch(PDO::FETCH_ASSOC);
            echo json_encode([
                'message' => ('Theme Update'),
                'wsIcon' => ($websiteUrl . '/image/' . $configGet['ws_icon']),
                'bgImage' => ($websiteUrl . '/image/' . $configGet['ws_background']),
                'themeColor' => ($configGet['ws_theme']),
                'themeTextColor' => ($configGet['ws_theme_text']),
                'status' => ('success')
            ]);
        }
    } else {
        $edit = $db->prepare('UPDATE website_config SET ws_theme=?, ws_theme_text=? WHERE ws_id=?');
        $edit->execute(array($website_theme_color, $website_theme_text_color, 1));
        if ($edit) {
            $websiteConfig = $db->prepare("SELECT * FROM website_config ORDER BY ws_id DESC");
            $websiteConfig->execute();
            $configGet = $websiteConfig ->fetch(PDO::FETCH_ASSOC);
            echo json_encode([
                'message' => ('Theme Update'),
                'wsIcon' => ($websiteUrl . '/image/' . $configGet['ws_icon']),
                'bgImage' => ($websiteUrl . '/image/' . $configGet['ws_background']),
                'themeColor' => ($configGet['ws_theme']),
                'themeTextColor' => ($configGet['ws_theme_text']),
                'status' => ('success')
            ]);
        }
    }
}

if (isset($btnStatus)) {
    if (!$btnStatusId) {
        echo json_encode([
            'message' => ('Like something is missing'),
            'status' => ('warning')
        ]);
    } else {
        $btn = $db->prepare('UPDATE website_config SET ws_dwnld_btn=? WHERE ws_id=?');
        $btnStatusUpdate = $btn->execute(array($btnStatusId, 1));
        if ($btnStatusUpdate) {
            echo json_encode([
                'message' => ('Change Status'),
                'status' => ('success')
            ]);
        }
    }
}

// Social Settings
if (isset($socialAdd)) {
    if (!$socialName || !$socialLogo || !$socialUrl) {
        echo 'empty';
    } else {
        $query = $db->prepare("INSERT INTO website_social SET social_name=?, social_logo=?, social_url=?, social_status=?");
        $insert = $query->execute(array($socialName, $socialLogo, $socialUrl, 1));
        if ($insert) {

            $websiteSocial = $db->prepare("SELECT * FROM website_social ORDER BY social_id DESC");
            $websiteSocial->execute();
            $socialGet = $websiteSocial->fetchAll(PDO::FETCH_ASSOC);
            foreach ($socialGet as $row) { ?>

                <div class="item" id="social-<?php echo $row['social_id'] ?>">
                    <div class="detail">
                        <div class="logo">
                            <img src="<?php echo $websiteUrl ?>/svg-gallery/<?php echo $row['social_logo'] ?>" alt="<?php echo $row['social_name'] ?>">
                        </div>
                        <div class="url"><?php echo $row['social_url'] ?></div>
                    </div>

                    <div class="btn-box">
                        <label class="switch">
                            <input type="checkbox" class="social-status" <?php if ($row['social_status'] == 1) {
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

<?php }
        } else {
            echo 'error';
        }
    }
}

if (isset($socialDelete)) {
    if (!$socialId) {
        echo json_encode([
            'message' => ('Like something is missing'),
            'status' => ('warning')
        ]);
    } else {
        $social = $db->prepare('DELETE FROM website_social WHERE social_id=?');
        $socialDelete = $social->execute(array($socialId));
        if ($socialDelete) {
            echo json_encode([
                'message' => ('Successfully deleted'),
                'status' => ('danger')
            ]);
        }
    }
}

if (isset($socialStatus)) {
    if (!$socialId || !$socialStatusId) {
        echo json_encode([
            'message' => ('Like something is missing'),
            'status' => ('warning')
        ]);
    } else {
        $social = $db->prepare('UPDATE website_social SET social_status=? WHERE social_id=?');
        $socialUpdate = $social->execute(array($socialStatusId, $socialId));
        if ($socialUpdate) {
            echo json_encode([
                'message' => ('Change Status'),
                'status' => ('success')
            ]);
        }
    }
}


// Contact Settings
if (isset($contact_data)) {
    $edit = $db->prepare('UPDATE website_contact SET contact_description=?, contact_addres=?, contact_phone=?, contact_mail=? WHERE contact_id=?');
    $edit->execute(array($contact_description, $contact_addres, $contact_phone, $contact_mail, 1));
    if ($edit) {
        echo 'success';
    } else {
        echo 'error';
    }
}


// Profile Settings
if (isset($profileData)) {
    if ($_FILES["profile_image"]["size"]) {

        if (!$profile_name || !$profile_job) {
            echo json_encode([
                'message' => ('Please do not leave blank'),
                'status' => ('warning')
            ]);
        } else {
            $imageSelect = $db->prepare('SELECT ad_id, ad_image FROM website_admin WHERE ad_id=?');
            $imageSelect->execute(array(1));
            $getImage = $imageSelect->fetch(PDO::FETCH_ASSOC);

            $imagename_1 = $_FILES['profile_image']['name'];
            $image_1 = substr(uniqid(rand()), 0, 6) . "_" . $imagename_1;
            $source_1 = $_FILES['profile_image']['tmp_name'];
            $target_1 = "../../image/" . $image_1;
            $type_1 = $_FILES["profile_image"]["type"];


            move_uploaded_file($source_1, $target_1);
            $typeArray = array($type_1);
            $sqlData = ' ad_image=?';
            $array = array($profile_name, $profile_job, $image_1, 1);

            if ($getImage) {
                if (file_exists('../../image/' . $getImage['ad_image'])) {
                    $oldImage = "../../image/" . $getImage["ad_image"];
                    if (unlink($oldImage));
                }
            }

            $edit = $db->prepare('UPDATE website_admin SET ad_name=?, ad_job=?, ' . $sqlData . ' WHERE ad_id=?');
            $edit->execute($array);
            if ($edit) {
                $profile = $db->prepare('SELECT * FROM website_admin');
                $profile->execute();
                $profileGet = $profile->fetch(PDO::FETCH_ASSOC);

                echo json_encode([
                    'message' => ('Profile updated'),
                    'prImage' => ($websiteUrl . '/image/' . $profileGet['ad_image']),
                    'prName' => ($profileGet['ad_name']),
                    'prJob' => ($profileGet['ad_job']),
                    'status' => ('success')
                ]);
            }
        }
    } else {
        if (!$profile_name || !$profile_job) {
            echo json_encode([
                'message' => ('Please do not leave blank'),
                'status' => ('warning')
            ]);
        } else {
            $edit = $db->prepare('UPDATE website_admin SET ad_name=?, ad_job=? WHERE ad_id=?');
            $edit->execute(array($profile_name, $profile_job, 1));
            if ($edit) {
                $profile = $db->prepare('SELECT * FROM website_admin');
                $profile->execute();
                $profileGet = $profile->fetch(PDO::FETCH_ASSOC);

                echo json_encode([
                    'message' => ('Profile updated'),
                    'prImage' => ($websiteUrl . '/image/' . $profileGet['ad_image']),
                    'prName' => ($profileGet['ad_name']),
                    'prJob' => ($profileGet['ad_job']),
                    'status' => ('success')
                ]);
            }
        }
    }
}


// Resume Settings
if (isset($aboutData)) {
    if (!$aboutDescription) {
        echo json_encode([
            'message' => ('Please do not leave blank'),
            'status' => ('warning')
        ]);
    } else {
        $edit = $db->prepare('UPDATE website_admin SET ad_description=? WHERE ad_id=?');
        $edit->execute(array($aboutDescription, 1));
        if ($edit) {
            echo json_encode([
                'message' => ('About updated'),
                'status' => ('success')
            ]);
        }
    }
}

if (isset($skillAdd)) {
    if (!$skillName || !$skillPercent) {
        echo json_encode([
            'message' => ('Please do not leave blank'),
            'status' => ('warning')
        ]);
    } else {
        $insert = $db->prepare('INSERT INTO skills SET skill_name=?, skill_percent=?');
        $insert->execute(array($skillName, $skillPercent));
        $lastId = $db->lastInsertId();
        $item = ' <div class="item" id="skill-' . $lastId . '">
        <div class="left">
            <div class="detail">
                <span>' . $skillName . '</span>
                <div class="percent">%' . $skillPercent . '</div>
            </div>
            <div class="progress">
                <div class="progress-bar" style="width:' . $skillPercent . '%"></div>
            </div>
        </div>
        <button class="delete-btn skill-delete-btn" data-id="' . $lastId . '">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 21 27">
                <path id="Icon_material-delete-forever" data-name="Icon material-delete-forever" d="M9,28.5a3.009,3.009,0,0,0,3,3H24a3.009,3.009,0,0,0,3-3v-18H9Zm3.69-10.68L14.805,15.7,18,18.885l3.18-3.18L23.3,17.82,20.115,21l3.18,3.18L21.18,26.3,18,23.115,14.82,26.3,12.7,24.18,15.885,21ZM23.25,6l-1.5-1.5h-7.5L12.75,6H7.5V9h21V6Z" transform="translate(-7.5 -4.5)"></path>
            </svg>
        </button>
        </div>';

        if ($insert) {
            echo json_encode([
                'message' => ('Skill Add'),
                'status' => ('success'),
                'item' => ($item),
                'skillId' => ($lastId)
            ]);
        }
    }
}

if (isset($skillDelete)) {
    if (!$deleteId) {
        echo json_encode([
            'message' => ('Please do not leave blank'),
            'status' => ('warning')
        ]);
    } else {
        $delete = $db->prepare('DELETE FROM skills WHERE skill_id=?');
        $delete->execute(array($deleteId));
        if ($delete) {
            echo json_encode([
                'message' => ('Skill deleted'),
                'status' => ('danger')
            ]);
        }
    }
}

if (isset($serviceAdd)) {
    if (!$serviceName || !$serviceDescription) {
        echo json_encode([
            'message' => ('Please do not leave blank'),
            'status' => ('warning')
        ]);
    } else {
        $insert = $db->prepare('INSERT INTO services SET service_name=?, service_description=?');
        $insert->execute(array($serviceName, $serviceDescription));
        $lastId = $db->lastInsertId();
        $item = ' <div class="item" id="service-' . $lastId . '">
        <div class="left">
            <div class="detail">
                <span>' . $serviceName . '</span>
            </div>
            <div class="service-description">' . $serviceDescription . '</div>
        </div>
        <button class="delete-btn service-delete-btn" data-id="' . $lastId . '">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 21 27">
                <path id="Icon_material-delete-forever" data-name="Icon material-delete-forever" d="M9,28.5a3.009,3.009,0,0,0,3,3H24a3.009,3.009,0,0,0,3-3v-18H9Zm3.69-10.68L14.805,15.7,18,18.885l3.18-3.18L23.3,17.82,20.115,21l3.18,3.18L21.18,26.3,18,23.115,14.82,26.3,12.7,24.18,15.885,21ZM23.25,6l-1.5-1.5h-7.5L12.75,6H7.5V9h21V6Z" transform="translate(-7.5 -4.5)"></path>
            </svg>
        </button>
        </div>';

        if ($insert) {
            echo json_encode([
                'message' => ('Service Add'),
                'status' => ('success'),
                'item' => ($item),
                'serviceId' => ($lastId)
            ]);
        }
    }
}

if (isset($serviceDelete)) {
    if (!$deleteId) {
        echo json_encode([
            'message' => ('Please do not leave blank'),
            'status' => ('warning')
        ]);
    } else {
        $delete = $db->prepare('DELETE FROM services WHERE service_id=?');
        $delete->execute(array($deleteId));
        if ($delete) {
            echo json_encode([
                'message' => ('Service deleted'),
                'status' => ('danger')
            ]);
        }
    }
}


// Password Settings
if (isset($passwordData)) {
    if (isset($_SESSION['loginSession'])) {
        if (!$new_password || !$new_password_repeat) {
            echo json_encode([
                'message' => ('Please do not leave blank'),
                'status' => ('warning')
            ]);
        } else {
            if ($new_password == $new_password_repeat) {
                $password = sha1(md5($new_password));
                $updateaPass = $db->prepare("UPDATE website_admin SET ad_password=? WHERE ad_session=?");
                $updateaPass->execute(array($password, $_SESSION['loginSession']));
                if ($updateaPass) {
                    echo json_encode([
                        'message' => ('Your password has been changed'),
                        'status' => ('success')
                    ]);
                }
            } else {
                echo json_encode([
                    'message' => ('Passwords do not match'),
                    'status' => ('danger')
                ]);
            }
        }
    } else {
        echo json_encode([
            'message' => ('Please login'),
            'status' => ('info')
        ]);
    }
}


// E-Mail Settings
if (isset($mailData)) {
    if (!$old_email || !$old_password || !$new_email) {
        echo json_encode([
            'message' => ('Please do not leave blank'),
            'status' => ('warning')
        ]);
    } else {
        $userPasswordEncrypted = sha1(md5($old_password));
        $check = $db->prepare('SELECT * FROM website_admin WHERE ad_email=? AND ad_password=?');
        $check->execute(array($old_email, $userPasswordEncrypted));
        if ($check->rowCount() > 0) {
            $updateMail = $db->prepare("UPDATE website_admin SET ad_email=? WHERE ad_id=?");
            $updateMail->execute(array($new_email, 1));
            echo json_encode([
                'message' => ('Your e-mail has been changed'),
                'status' => ('success')
            ]);
        } else {
            echo json_encode([
                'message' => ('Password or e-mail is incorrect'),
                'status' => ('danger')
            ]);
        }
    }
}
