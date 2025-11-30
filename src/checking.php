<?php
	session_start();

	if(isset($_SESSION['rol'])){
		header("Location: ".$_SESSION['rol']."/index.php");
		exit;
	}
	else{

	}
	include_once 'db.php';
?>