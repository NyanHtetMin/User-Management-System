<?php
include("../vendor/autoload.php");
use Libs\Database\MySQL;
use Libs\Database\Userstable;
use Helpers\HTTP;
use Helpers\Auth;

$auth = Auth::check();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    HTTP::redirect("/profile.php");
}

$name    = trim($_POST['name']    ?? '');
$phone   = trim($_POST['phone']   ?? '');
$address = trim($_POST['address'] ?? '');

if (!$name) {
    HTTP::redirect("/profile.php", "error=name");
}

$table = new Userstable(new MySQL());
$table->updateProfile($auth->id, $name, $phone, $address);

// Update session
session_start();
$_SESSION['user']->name    = $name;
$_SESSION['user']->phone   = $phone;
$_SESSION['user']->address = $address;

HTTP::redirect("/profile.php", "updated=1");
