<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
	<?php
	require 'vendor/autoload.php';
	require 'app/controllers/employee_controller.php';
	use Jenssegers\Blade\Blade;
	$blade = new Blade('app/views', 'cache');
	$data = handleEmployeeRequest();
	echo $blade->render($data['view'], $data);
	?>

</body>
</html>