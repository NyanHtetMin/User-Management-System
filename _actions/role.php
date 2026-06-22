<?php
include("../vendor/autoload.php");
use Libs\Database\MySQL;
use Libs\Database\Userstable;
use Helpers\Auth;
use Helpers\HTTP;

$auth = Auth::check();
$table = new Userstable(new MySQL());

$id=$_GET['id'];
$role=$_GET['role'];
$table->changeRole($id,$role);

HTTP::redirect("/admin.php");