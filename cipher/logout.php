<?php
require_once __DIR__ . '/../includes/bootstrap.php';
requirePost();
signOut();
header('Location: index.php', true, 303);
exit;
