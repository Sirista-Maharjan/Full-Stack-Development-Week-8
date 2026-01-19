<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
	<?php
	$host = 'localhost';
	$db = 'workshop8';
	$user = 'root';
	$pass = '';
	try {
		$pdo = new PDO( "mysql:host=$host;dbname=$db;charset=utf8",
		$user,
		$pass,
		[
			PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
		]
	);
	} 
	catch (PDOException $e) {
		die("Database connection failed");
	}
	?>

</body>
</html>