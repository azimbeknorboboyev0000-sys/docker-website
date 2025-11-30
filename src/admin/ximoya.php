<?php
	session_start();

	if($_SESSION['rol']!="admin"){
		header("Location: ../index.php");
		exit;
	}

	include_once '../db.php';
?>