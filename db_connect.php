<?php 
	$servername = "localhost"; 
	$username = "root"; 
	$password = ""; 
	$database = "staffman";
	// Create connection 
	$conn = new mysqli($servername, $username, $password, $database);
	// Check connection 
	if ($conn->connect_error) { 
		die("Connection failed: " . $conn->connect_error); 
	}

	date_default_timezone_set('Africa/Lagos');
?> 