<!DOCTYPE html>
<html>

<head>

<title>Multiplication Table</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<h2>{{$j}} Multiplication Table</h2>

<table class="table">

@foreach(range(1,10) as $i)

<tr>
<td>{{$i}} × {{$j}}</td>
<td>= {{$i * $j}}</td>
</tr>

@endforeach

</table>

</div>

</body>

</html>