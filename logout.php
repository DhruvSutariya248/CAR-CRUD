<?php
session_start();
session_unset();
session_destroy();
header("Location: page1.php"); // or "login.php" if you prefer
exit();
