<?php
session_start();
session_unset();
session_destroy();
header("Location: UC0.php");
exit;
?>
