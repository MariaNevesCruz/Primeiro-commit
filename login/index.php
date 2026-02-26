<?php
session_start();

$_SESSION['user'] = 'Duda';
header('Location: welcome.php');
exit();