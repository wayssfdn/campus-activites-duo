<?php
session_start();
$_SESSION = [];
session_destroy();

header('Location: ../../public/index.php', true, 302);
exit();