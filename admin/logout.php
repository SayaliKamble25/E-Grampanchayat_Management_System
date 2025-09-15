<?php
require_once '../includes/functions.php';

$gp = new GrampanchayatSystem();
$gp->logout();

header('Location: login.php');
exit;
?>