<?php
session_start();
session_destroy(); // Papason ang tanan data sa session
header("Location: login.php");
exit();
?>