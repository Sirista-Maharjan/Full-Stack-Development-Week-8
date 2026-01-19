<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
</head>
<body>
	@extends('layout')
	@section('title','Edit Employees')
	@section('content')
	<form method="post" action="index.php?action=update">
		<input type="hidden" name="id" value="{{ $employee['id']
	}}">
		<input name="name" value="{{ $employee['name']
	}}"><br><br>
		<input name="title" value="{{ $employee['title']
	}}"><br><br>
		<input name="skills" value="{{ $employee['skills']
	}}"><br><br>
	<button>Update</button>
	</form>
	@endsection

</body>
</html>