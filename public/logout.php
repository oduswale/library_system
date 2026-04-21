<?php
session_start();
session_unset();
session_destroy();
header('Location: /library_system/public/index.php');
exit;
