<?php
// php/logout.php — выход из аккаунта
session_start();
session_unset();
session_destroy();

header('Location: ../Index.php');
exit;