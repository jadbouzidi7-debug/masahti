<?php
session_start();
session_destroy();
header('Location: medecin_login.html');
exit;
?>
