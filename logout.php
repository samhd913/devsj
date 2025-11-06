<?php
require_once 'config.php';
require_once VIEWMODELS_PATH . '/AuthViewModel.php';

$authViewModel = new AuthViewModel();
$authViewModel->logout();

header('Location: index.php');
exit;
?>

