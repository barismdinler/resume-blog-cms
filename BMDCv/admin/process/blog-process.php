<?php
require_once '../../system/config.php';

extract($_POST);

// Blog Add
if (isset($blogAdd)) {

    if (!$_FILES["blogImage"]["size"] > 0) {
        echo json_encode([
            'message' => ('Image Not Selected'),
            'status' => ('info')
        ]);
    } else {
        $imagename = $_FILES['blogImage']['name'];
        $image = substr(uniqid(rand()), 0, 11) . "_" . $imagename;
        $source = $_FILES['blogImage']['tmp_name'];
        $target = "../../image/" . $image;
        $type = $_FILES["blogImage"]["type"];

        if ($type == "image/jpeg" || $type == "image/jpg" || $type == "image/png" || $type == "image/webp") {
            if (!$blogTitle || !$blogDescription || !$blogCategory || !$blogContent) {
                echo json_encode([
                    'message' => ('Please Do Not Leave Space'),
                    'status' => ('warning')
                ]);
            } else {
                if (move_uploaded_file($source, $target)) {
                    $titleCheck = $db->prepare("SELECT * FROM blogs WHERE blog_title=?");
                    $titleCheck->execute(array($blogTitle));
                    if ($titleCheck->rowCount()) {
                        echo json_encode([
                            'message' => ('This Title Is Registered'),
                            'status' => ('info')
                        ]);
                    } else {

                        $query = $db->prepare("INSERT INTO blogs SET blog_image=?, blog_title=?, blog_url=?, blog_description=?, blog_category=?, blog_content=?");
                        $insert = $query->execute(array($image, $blogTitle, seoLink($blogTitle), $blogDescription, $blogCategory, $blogContent));
                        if ($insert) {
                            echo json_encode([
                                'message' => ('Post Added'),
                                'status' => ('success')
                            ]);
                        } else {
                            echo json_encode([
                                'message' => ('Error Adding Post'),
                                'status' => ('danger')
                            ]);
                        }
                    }
                } else {
                    echo json_encode([
                        'message' => ('Image Failed To Load'),
                        'status' => ('danger')
                    ]);
                }
            }
        } else {
            echo json_encode([
                'message' => ('Image Extension Is Incorrect'),
                'status' => ('info')
            ]);
        }
    }
}

// blog Edit
if (isset($blogEdit)) {

    if (!$_FILES["blogImage"]["size"] > 0) {
        if (!$blogTitle || !$blogDescription || !$blogCategory || !$blogContent) {
            echo json_encode([
                'message' => ('Please Do Not Leave Space'),
                'status' => ('warning')
            ]);
        } else {
            $update = $db->prepare("UPDATE blogs SET blog_title=?, blog_url=?, blog_description=?, blog_category=?, blog_content=? WHERE blog_id=?");
            $updateCheck = $update->execute(array($blogTitle, seoLink($blogTitle), $blogDescription, $blogCategory, $blogContent, $blogId));
            if ($updateCheck) {
                echo json_encode([
                    'message' => ('blog Updated'),
                    'status' => ('success')
                ]);
            } else {
                echo json_encode([
                    'message' => ('Error Updating Post'),
                    'status' => ('danger')
                ]);
            }
        }
    } else {
        $imagename = $_FILES['blogImage']['name'];
        $image = substr(uniqid(rand()), 0, 11) . "-" . $imagename;
        $source = $_FILES['blogImage']['tmp_name'];
        $target = "../../image/" . $image;
        $type = $_FILES["blogImage"]["type"];

        if ($type == "image/jpeg" || $type == "image/jpg" || $type == "image/png" || $type == "image/webp") {
            if (!$blogTitle || !$blogDescription || !$blogCategory || !$blogContent) {
                echo json_encode([
                    'message' => ('Please Do Not Leave Space'),
                    'status' => ('warning')
                ]);
            } else {
                if (move_uploaded_file($source, $target)) {
                    $imageSelect = $db->prepare('SELECT blog_image, blog_id FROM blogs WHERE blog_id=?');
                    $imageSelect->execute(array($blogId));
                    $getImage = $imageSelect->fetch(PDO::FETCH_ASSOC);
                    if ($getImage) {
                        if (file_exists('../../image/' . $getImage['blog_image'])) {
                            $oldImage = "../../image/" . $getImage["blog_image"];
                            if (unlink($oldImage));
                        }
                    }
                    $query = $db->prepare("UPDATE blogs SET blog_image=?, blog_title=?, blog_url=?, blog_description=?, blog_category=?, blog_content=? WHERE blog_id=?");
                    $insert = $query->execute(array($image, $blogTitle, seoLink($blogTitle), $blogDescription, $blogCategory, $blogContent, $blogId));
                    if ($insert) {
                        echo json_encode([
                            'message' => ('Post Updated'),
                            'status' => ('success')
                        ]);
                    } else {
                        echo json_encode([
                            'message' => ('Error Updating Post'),
                            'status' => ('danger')
                        ]);
                    }
                } else {
                    echo json_encode([
                        'message' => ('Image Failed To Load'),
                        'status' => ('danger')
                    ]);
                }
            }
        } else {
            echo json_encode([
                'message' => ('Image Extension Is Incorrect'),
                'status' => ('info')
            ]);
        }
    }
}

/* blog Delete */
if (isset($delete_popup)) {

    $post = $db->prepare('SELECT * FROM blogs WHERE blog_id=?');
    $post->execute(array($postId));
    $postGet = $post->fetch(PDO::FETCH_ASSOC);

    if (file_exists('../../image/' . $postGet['blog_image'])) {
        $postImage = $postGet['blog_image'];
    } else {
        $postImage = 'not-found-blog.jpg';
    }

    echo json_encode([
        'postId' => ($postGet['blog_id']),
        'postImage' => ($postImage),
        'postTitle' => ($postGet['blog_title']),
        'status' => ('success')
    ]);
};

if (isset($post_delete)) {

    $imageSelect = $db->prepare('SELECT blog_image, blog_id FROM blogs WHERE blog_id=?');
    $imageSelect->execute(array($postId));
    $getImage = $imageSelect->fetch(PDO::FETCH_ASSOC);

    $post = $db->prepare('DELETE FROM blogs WHERE blog_id=?');
    $postDelete = $post->execute(array($postId));
    if ($postDelete) {

        if ($getImage) {
            if (file_exists('../../image/' . $getImage['blog_image'])) {
                $oldImage = "../../image/" . $getImage["blog_image"];
                if (unlink($oldImage));
            }
        }
        echo json_encode([
            'postId' => ($postId),
            'status' => ('success')
        ]);
    }
}
