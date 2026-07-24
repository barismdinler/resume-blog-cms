<?php

require_once '../../system/config.php';

extract($_POST);

// Message Read
if (isset($messageRead)) {
    $message = $db->prepare('UPDATE messages SET message_read=? WHERE message_id=?');
    $messageRead = $message->execute(array(1, $dataId));
    if ($messageRead) {
      echo 'success';
    }
}

// Message Delete
if (isset($messageDelete)) {
    $message = $db->prepare('DELETE FROM messages WHERE message_id=?');
    $messageDelete = $message->execute(array($messageId));
    if ($messageDelete) {
        echo json_encode([
            'messageId' => ($messageId),
            'status' => ('success')
        ]);
    }
}