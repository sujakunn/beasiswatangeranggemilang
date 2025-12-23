<?php
session_start();
session_destroy();
header("Location: /sibetang1/index.php");
exit;
