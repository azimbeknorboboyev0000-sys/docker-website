<?php
	session_start();

	if($_SESSION['rol']!="user"){
		header("Location: ../index.php");
		exit;
	}
	include_once '../db.php';
?>