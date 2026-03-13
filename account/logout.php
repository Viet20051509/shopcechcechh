<?php
session_start();
// Xoá session user
unset($_SESSION['user']);
// Tuỳ chọn: hủy toàn bộ session
// session_unset();
// session_destroy();
header('Location: ../index.php');
exit;
