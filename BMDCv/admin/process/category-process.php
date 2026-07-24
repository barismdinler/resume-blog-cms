<?php
require_once '../../system/config.php';

extract($_POST);

// Category Add
if (isset($categoryAdd)) {

    if (!$_FILES["categoryImage"]["size"] > 0) {
        echo json_encode([
            'message' => ('Image Not Selected'),
            'status' => ('info')
        ]);
    } else {
        $imagename = $_FILES['categoryImage']['name'];
        $image = substr(uniqid(rand()), 0, 11) . "_" . $imagename;
        $source = $_FILES['categoryImage']['tmp_name'];
        $target = "../../image/" . $image;
        $type = $_FILES["categoryImage"]["type"];

        if ($type == "image/jpeg" || $type == "image/jpg" || $type == "image/png" || $type == "image/webp") {
            if (!$categoryName || !$categoryDescription || !$categoryType) {
                echo json_encode([
                    'message' => ('Please Do Not Leave Space'),
                    'status' => ('warning')
                ]);
            } else {
                if (move_uploaded_file($source, $target)) {
                    $titleCheck = $db->prepare("SELECT * FROM categories WHERE category_name=?");
                    $titleCheck->execute(array($categoryName));
                    if ($titleCheck->rowCount()) {
                        echo json_encode([
                            'message' => ('This Name Is Registered'),
                            'status' => ('info')
                        ]);
                    } else {
                        $query = $db->prepare("INSERT INTO categories SET category_image=?, category_name=?, category_url=?, category_description=?, category_type=?");
                        $insert = $query->execute(array($image, $categoryName, seoLink($categoryName), $categoryDescription, $categoryType));
                        if ($insert) {
                            echo json_encode([
                                'message' => ('Category Added'),
                                'status' => ('success')
                            ]);
                        } else {
                            echo json_encode([
                                'message' => ('Error Adding Category'),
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

// category Edit
if (isset($categoryEdit)) {

    if (!$_FILES["categoryImage"]["size"] > 0) {
        if (!$categoryName || !$categoryDescription || !$categoryType) {
            echo json_encode([
                'message' => ('Please Do Not Leave Space'),
                'status' => ('warning')
            ]);
        } else {
            $update = $db->prepare("UPDATE categories SET category_name=?, category_url=?, category_description=?, category_type=? WHERE category_id=?");
            $updateCheck = $update->execute(array($categoryName, seoLink($categoryName), $categoryDescription, $categoryType, $categoryId));
            if ($updateCheck) {
                echo json_encode([
                    'message' => ('Category Updated'),
                    'status' => ('success')
                ]);
            } else {
                echo json_encode([
                    'message' => ('Error Updating Category'),
                    'status' => ('danger')
                ]);
            }
        }
    } else {
        $imagename = $_FILES['categoryImage']['name'];
        $image = substr(uniqid(rand()), 0, 11) . "-" . $imagename;
        $source = $_FILES['categoryImage']['tmp_name'];
        $target = "../../image/" . $image;
        $type = $_FILES["categoryImage"]["type"];

        if ($type == "image/jpeg" || $type == "image/jpg" || $type == "image/png" || $type == "image/webp") {
            if (!$categoryName || !$categoryDescription || !$categoryType) {
                echo json_encode([
                    'message' => ('Please Do Not Leave Space'),
                    'status' => ('warning')
                ]);
            } else {
                if (move_uploaded_file($source, $target)) {
                    $imageSelect = $db->prepare('SELECT category_image, category_id FROM categories WHERE category_id=?');
                    $imageSelect->execute(array($categoryId));
                    $getImage = $imageSelect->fetch(PDO::FETCH_ASSOC);
                    if ($getImage) {
                        if (file_exists('../../image/' . $getImage['category_image'])) {
                            $oldImage = "../../image/" . $getImage["category_image"];
                            if (unlink($oldImage));
                        }
                    }
                    $query = $db->prepare("UPDATE categories SET category_image=?, category_name=?, category_url=?, category_description=?, category_type=? WHERE category_id=?");
                    $insert = $query->execute(array($image, $categoryName, seoLink($categoryName), $categoryDescription, $categoryType, $categoryId));
                    if ($insert) {
                        echo json_encode([
                            'message' => ('Category Updated'),
                            'status' => ('success')
                        ]);
                    } else {
                        echo json_encode([
                            'message' => ('Error Updating Category'),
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

/* category Delete */
if (isset($delete_popup)) {

    $post = $db->prepare('SELECT * FROM categories WHERE category_id=?');
    $post->execute(array($postId));
    $postGet = $post->fetch(PDO::FETCH_ASSOC);

    if (file_exists('../../image/' . $postGet['category_image'])) {
        $postImage = $postGet['category_image'];
    } else {
        $postImage = 'not-found-blog.jpg';
    }

    echo json_encode([
        'postId' => ($postGet['category_id']),
        'postImage' => ($postImage),
        'postTitle' => ($postGet['category_name']),
        'status' => ('success')
    ]);
};

if (isset($post_delete)) {

    $imageSelect = $db->prepare('SELECT category_image, category_id FROM categories WHERE category_id=?');
    $imageSelect->execute(array($postId));
    $getImage = $imageSelect->fetch(PDO::FETCH_ASSOC);

    $post = $db->prepare('DELETE FROM categories WHERE category_id=?');
    $postDelete = $post->execute(array($postId));
    if ($postDelete) {

        if ($getImage) {
            if (file_exists('../../image/' . $getImage['category_image'])) {
                $oldImage = "../../image/" . $getImage["category_image"];
                if (unlink($oldImage));
            }
        }
        echo json_encode([
            'postId' => ($postId),
            'status' => ('success')
        ]);
    }
}
