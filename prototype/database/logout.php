<?php
session_start();
$_SESSION = [];
	// katharizei ta cookies otan kaneis logout
setcookie(session_name(), '', time() - 3600, '/');
	// skotonei to session
session_destroy();
header('Location: index.php');
exit;
?>