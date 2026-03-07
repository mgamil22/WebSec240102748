<!DOCTYPE html>
<html>

<head>

<title>Multiplication Table</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Multiplication Table</h2>

<form method="GET" action="/multable">

<input type="number" name="number" class="form-control w-25 mb-3" placeholder="Enter number">

<button class="btn btn-primary">Show Table</button>

</form>

<h3>Table of {{ $number }}</h3>

<table class="table table-bordered w-25">

@for ($i = 1; $i <= 10; $i++)

<tr>
<td>{{ $number }}</td>
<td>x</td>
<td>{{ $i }}</td>
<td>=</td>
<td>{{ $number * $i }}</td>
</tr>

@endfor

</table>

<a href="/evenodd" class="btn btn-warning">Even/Odd</a>
<a href="/prime" class="btn btn-success">Prime Checker</a>

</div>

</body>
</html>