<?php

require_once '../system/config.php';

$_POST = array_map('strip_tags', $_POST);
$_POST = array_map('trim', $_POST);
extract($_POST);

if (isset($messageSend)) {

    if (!$messageName || !$messageEmail || !$messageContent) {
        echo json_encode([
            'message' => ('Please do not leave blank spaces'),
            'status' => ('warning')
        ]);
    } else {
        $check = $db->prepare("SELECT * FROM messages WHERE message_name=? AND message_email=? AND message_content=?");
        $check->execute(array($messageName, $messageEmail, $messageContent));
        if ($check->rowCount() > 0) {
            echo json_encode([
                'message' => ("You have already sent this message"),
                'status' => ('info')
            ]);
        } else {

            $animation = '
                <div class="send-message-success">
                <script src="' . $websiteUrl . '/svg-gallery/animation-svg.js"></script>
                <lottie-player src="' . $websiteUrl . '/svg-gallery/animation-1.json" background="transparent" speed="1" style="width: 150px; height: 150px;" autoplay></lottie-player>
                <span>Your message has been sent</span>
                </div>
                ';

            $messageeInsert = $db->prepare("INSERT INTO messages SET message_name=?, message_email=?, message_content=?");
            if ($messageeInsert->execute(array($messageName, $messageEmail, $messageContent))) {
                echo json_encode([
                    'animation' => ($animation),
                    'message' => ('Your message has been sent'),
                    'status' => ('success')
                ]);
            } else {
                echo json_encode([
                    'message' => ('Your message could not be sent'),
                    'status' => ('Error')
                ]);
            }
        }
    }
}

 