<?php
require '../../system/config.php';
extract($_POST);
$imagename = $_FILES['upload']['name'];
$image = substr(uniqid(rand()), 0, 11) . "_" . $imagename;
$source = $_FILES['upload']['tmp_name'];
$target = "../../image/" . $image;
$type = $_FILES["upload"]["type"];

$url = $websiteUrl . '/image/' . $image;
move_uploaded_file($source, $target);
echo json_encode([
    'url' => ($url)
]);
exit();
