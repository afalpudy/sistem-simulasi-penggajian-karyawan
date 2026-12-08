<?php
require 'functions/auth.php';

session_unset();
session_destroy();

header('Location: login.php?status=logout');
exit;
?>
