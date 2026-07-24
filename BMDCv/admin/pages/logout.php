<?php 
session_destroy();
setcookie('rememberMe', null, time() + (86400), "/");
header('Location:'. $websiteUrl .'/index');
?>