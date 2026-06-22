<?php
include("../vendor/autoload.php");
use Libs\Database\MySQL;
use Libs\Database\Userstable;
use Helpers\Auth;
use Helpers\HTTP;

$auth = Auth::check();
$table = new Userstable(new MySQL());
$id=$_GET['id'];
$table->unsuspend($id);
HTTP::redirect("/admin.php");