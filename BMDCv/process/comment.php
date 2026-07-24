<?php

require_once '../system/config.php';

$_POST = array_map('strip_tags', $_POST);
$_POST = array_map('trim', $_POST);
extract($_POST);

// Comment Add
if (isset($commentSend)) {

    if (!$commentName || !$commentEmail || !$commentContent) {
        echo json_encode([
            'message' => ('Please do not leave blank spaces'),
            'status' => ('warning')
        ]);
    } else {
        $animation = '
                <div class="send-message-success">
                <script src="' . $websiteUrl . '/svg-gallery/animation-svg.js"></script>
                <lottie-player src="' . $websiteUrl . '/svg-gallery/animation-1.json" background="transparent" speed="1" style="width: 150px; height: 150px;" autoplay></lottie-player>
                <span>Your comment has been sent successfully.</span>
                </div>
                ';

        $insert = $db->prepare("INSERT INTO comments SET comment_name=?, comment_email=?, comment_content=?, post_id=?, post_type=?");
        if ($insert->execute(array($commentName, $commentEmail, $commentContent, $postId, $postType))) {

            // ------ Comment Count 
            $day = date("Y-m-d");
            $dailyComment = $db->prepare("SELECT comment_count FROM daily_analytics WHERE interaction_day=?");
            $dailyComment->execute(array($day));
            $dailyGet = $dailyComment->fetch(PDO::FETCH_ASSOC);
            if ($dailyComment->rowCount() > 0) {
                $update = $db->prepare('UPDATE daily_analytics SET comment_count=? WHERE interaction_day=?');
                $update->execute(array($dailyGet['comment_count'] + 1, $day));
            } else {
                $add = $db->prepare('INSERT INTO daily_analytics SET comment_count=?, interaction_day=?');
                $add->execute(array(1, $day));
            }

            echo json_encode([
                'animation' => ($animation),
                'message' => ('Your comment has been sent successfully'),
                'status' => ('success')
            ]);
        } else {
            echo json_encode([
                'message' => ('Your comment could not be sent'),
                'status' => ('Error')
            ]);
        }
    }
}
