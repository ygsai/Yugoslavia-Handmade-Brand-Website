<?php
session_start();
session_unset();
session_destroy();
header('Location: first_page.html');
exit();
?>