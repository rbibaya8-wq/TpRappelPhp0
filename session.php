<?php
session_start();

if (!isset($_SESSION['developpeur'])) {
    header("Location: auth/login.php");
    exit();
}