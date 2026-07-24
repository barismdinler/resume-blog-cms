<?php
require_once '../../system/config.php';

extract($_POST);

// Project Add
if (isset($projectAdd)) {

    if (!$_FILES["projectImage"]["size"] > 0) {
        echo json_encode([
            'message' => ('Image Not Selected'),
            'status' => ('info')
        ]);
    } else {
        $imagename = $_FILES['projectImage']['name'];
        $image = substr(uniqid(rand()), 0, 11) . "_" . $imagename;
        $source = $_FILES['projectImage']['tmp_name'];
        $target = "../../image/" . $image;
        $type = $_FILES["projectImage"]["type"];

        if ($type == "image/jpeg" || $type == "image/jpg" || $type == "image/png" || $type == "image/webp") {
            if (!$projectTitle || !$projectDescription || !$projectCategory) {
                echo json_encode([
                    'message' => ('Please Do Not Leave Space'),
                    'status' => ('warning')
                ]);
            } else {
                if (move_uploaded_file($source, $target)) {
                    $titleCheck = $db->prepare("SELECT * FROM projects WHERE project_title=?");
                    $titleCheck->execute(array($projectTitle));
                    if ($titleCheck->rowCount()) {
                        echo json_encode([
                            'message' => ('This Title Is Registered'),
                            'status' => ('info')
                        ]);
                    } else {

                        $query = $db->prepare("INSERT INTO projects SET project_image=?, project_title=?, project_url=?, project_description=?, project_category=?");
                        $insert = $query->execute(array($image, $projectTitle, seoLink($projectTitle), $projectDescription, $projectCategory));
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

// Project Edit
if (isset($projectEdit)) {

    if (!$_FILES["projectImage"]["size"] > 0) {
        if (!$projectTitle || !$projectDescription || !$projectCategory) {
            echo json_encode([
                'message' => ('Please Do Not Leave Space'),
                'status' => ('warning')
            ]);
        } else {
            $update = $db->prepare("UPDATE projects SET project_title=?, project_url=?, project_description=?, project_category=? WHERE project_id=?");
            $updateCheck = $update->execute(array($projectTitle, seoLink($projectTitle), $projectDescription, $projectCategory, $projectId));
            if ($updateCheck) {
                echo json_encode([
                    'message' => ('Project Updated'),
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
        $imagename = $_FILES['projectImage']['name'];
        $image = substr(uniqid(rand()), 0, 11) . "-" . $imagename;
        $source = $_FILES['projectImage']['tmp_name'];
        $target = "../../image/" . $image;
        $type = $_FILES["projectImage"]["type"];

        if ($type == "image/jpeg" || $type == "image/jpg" || $type == "image/png" || $type == "image/webp") {
            if (!$projectTitle || !$projectDescription || !$projectCategory) {
                echo json_encode([
                    'message' => ('Please Do Not Leave Space'),
                    'status' => ('warning')
                ]);
            } else {
                if (move_uploaded_file($source, $target)) {
                    $imageSelect = $db->prepare('SELECT project_image, project_id FROM projects WHERE project_id=?');
                    $imageSelect->execute(array($projectId));
                    $getImage = $imageSelect->fetch(PDO::FETCH_ASSOC);
                    if ($getImage) {
                        if (file_exists('../../image/' . $getImage['project_image'])) {
                            $oldImage = "../../image/" . $getImage["project_image"];
                            if (unlink($oldImage));
                        }
                    }
                    $query = $db->prepare("UPDATE projects SET project_image=?, project_title=?, project_url=?, project_description=?, project_category=? WHERE project_id=?");
                    $insert = $query->execute(array($image, $projectTitle, seoLink($projectTitle), $projectDescription, $projectCategory, $projectId));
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

/* Project Delete */
if (isset($delete_popup)) {

    $post = $db->prepare('SELECT * FROM projects WHERE project_id=?');
    $post->execute(array($postId));
    $postGet = $post->fetch(PDO::FETCH_ASSOC);

    if (file_exists('../../image/' . $postGet['project_image'])) {
        $postImage = $postGet['project_image'];
    } else {
        $postImage = 'not-found-blog.jpg';
    }

    echo json_encode([
        'postId' => ($postGet['project_id']),
        'postImage' => ($postImage),
        'postTitle' => ($postGet['project_title']),
        'status' => ('success')
    ]);
};

if (isset($post_delete)) {

    $imageSelect = $db->prepare('SELECT project_image, project_id FROM projects WHERE project_id=?');
    $imageSelect->execute(array($postId));
    $getImage = $imageSelect->fetch(PDO::FETCH_ASSOC);

    $post = $db->prepare('DELETE FROM projects WHERE project_id=?');
    $postDelete = $post->execute(array($postId));
    if ($postDelete) {

        if ($getImage) {
            if (file_exists('../../image/' . $getImage['project_image'])) {
                $oldImage = "../../image/" . $getImage["project_image"];
                if (unlink($oldImage));
            }
        }
        echo json_encode([
            'postId' => ($postId),
            'status' => ('success')
        ]);
    }
}
