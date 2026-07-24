<?php

require_once '../../system/config.php';

extract($_POST);

// Status Change
if (isset($statusChange)) {
    if ($dataType || $dataId) {

        if ($dataType == 'accept') {
            $commentStatus = 1;
        }
        if ($dataType == 'reject') {
            $commentStatus = 2;
        }
        if ($dataType == 'pinned') {
            $commentStatus = 3;
        }

        $statusUpdate = $db->prepare('UPDATE comments SET comment_status=? WHERE comment_id=?');
        $updateCheck = $statusUpdate->execute(array($commentStatus, $dataId));

        if ($updateCheck) {
            echo json_encode([
                'status' => ('success')
            ]);
        } else {
            echo json_encode([
                'status' => ('error')
            ]);
        }
    } else {
        echo json_encode([
            'status' => ('empty')
        ]);
    }
}

// Reply Add
if (isset($replyAdd)) {
    if ($dataContent || $authorData || $dataId) {
        $reply = $db->prepare('SELECT comment_id FROM comments WHERE comment_id=?');
        $reply->execute(array($dataId));
        $replyTest = $reply->fetch(PDO::FETCH_ASSOC);
        if ($reply->rowCount() > 0) {
            $replyUpdate = $db->prepare('UPDATE comments SET comment_reply=?, reply_content=? WHERE comment_id=?');
            $updateCheck = $replyUpdate->execute(array(1, $dataContent, $dataId));
            if ($updateCheck) {
                echo json_encode([
                    'content' => ($dataContent),
                    'status' => ('success')
                ]);
            } else {
                echo json_encode([
                    'status' => ('error')
                ]);
            }
        } else {
            echo json_encode([
                'status' => ('notFound')
            ]);
        }
    } else {
        echo json_encode([
            'status' => ('empty')
        ]);
    }
}

// Reply Delete
if (isset($replyDelete)) {
    if ($dataId) {
        $statusUpdate = $db->prepare('UPDATE comments SET comment_reply=?, reply_content=? WHERE comment_id=?');
        if ($statusUpdate->execute(array(0, ' ', $dataId))) {
            echo json_encode([
                'deletedId' => ($dataId),
                'status' => ('success')
            ]);
        } else {
            echo json_encode([
                'status' => ('error')
            ]);
        }
    } else {
        echo json_encode([
            'status' => ('empty')
        ]);
    }
}

/* Comments Delete */
if (isset($commentDelete)) {
    $comment = $db->prepare('DELETE FROM comments WHERE comment_id=?');
    $commentDelete = $comment->execute(array($commentId));
    if ($commentDelete) {
        echo json_encode([
            'commentId' => ($commentId),
            'status' => ('success')
        ]);
    }
}
