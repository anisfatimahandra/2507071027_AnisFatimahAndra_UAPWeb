<?php
require 'koneksi.php';

$_SESSION = [];
session_destroy();
header('Location: auth.php');
exit;
