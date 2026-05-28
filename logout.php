<?php
include 'config.php';
session_start();
if (isset($_SESSION['username'])) {
    $conn->query("INSERT INTO audit_logs (username, aksi) VALUES ('".$_SESSION['username']."', 'Melakukan keluar dari sistem (Logout)')");
}
session_destroy();
header("Location: index.php");
exit();
?>