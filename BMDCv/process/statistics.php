<?php

require_once '../system/config.php';

$_POST = array_map('strip_tags', $_POST);
$_POST = array_map('trim', $_POST);
extract($_POST);

$day = date("Y-m-d");
$week = date("w");
$mounth = date("Y-m");
$year = date("Y");

// ------ Read Count 
if (isset($readCount) == true) {
    if (!$postType || !$postId) {
        // False
    } else {

        // Post Read Count
        $postDetail = $db->prepare('SELECT ' . $postType .'_id as post_id, ' . $postType .'_read as read_count FROM ' . $postType . 's WHERE ' . $postType . '_id=?');
        $postDetail->execute(array($postId));
        $postGet = $postDetail->fetch(PDO::FETCH_ASSOC);
        if ($postDetail->rowCount() > 0) {
            $postRead = $db->prepare('UPDATE ' . $postType . 's SET ' . $postType .'_read=? WHERE ' . $postType . '_id=?');
            $postRead->execute(array($postGet['read_count'] + 1, $postId));
        }

        // Daily Read Count
        $dailyRead = $db->prepare("SELECT read_count FROM daily_analytics WHERE interaction_day=?");
        $dailyRead->execute(array($day));
        $dailyGet = $dailyRead->fetch(PDO::FETCH_ASSOC);
        if ($dailyRead->rowCount() > 0) {
            $update = $db->prepare('UPDATE daily_analytics SET read_count=? WHERE interaction_day=?');
            $update->execute(array($dailyGet['read_count'] + 1, $day));
            echo 'ok';
        } else {
            $add = $db->prepare('INSERT INTO daily_analytics SET read_count=?, interaction_day=?');
            $add->execute(array(1, $day));
        }

    }
}

// ------ Visitor Count 
if (isset($visitorCount) == true) {

    // Daily Visitor Count
    $dailyVisitor = $db->prepare("SELECT visitor_count FROM daily_analytics WHERE interaction_day=?");
    $dailyVisitor->execute(array($day));
    $dailyGet = $dailyVisitor->fetch(PDO::FETCH_ASSOC);
    if ($dailyVisitor->rowCount() > 0) {
        $update = $db->prepare('UPDATE daily_analytics SET visitor_count=? WHERE interaction_day=?');
        $update->execute(array($dailyGet['visitor_count'] + 1, $day));
        if ($update) {
            echo 'upd';
        }
    } else {
        $add = $db->prepare('INSERT INTO daily_analytics SET visitor_count=?, interaction_day=?');
        $add->execute(array(1, $day));
        if ($add) {
            echo 'add';
        }
    }
}

