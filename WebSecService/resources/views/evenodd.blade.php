<!DOCTYPE html>
<html>

<head>

<title>Even or Odd</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Even / Odd Checker</h2>

<form method="GET" action="/evenodd">

<input type="number" name="number" class="form-control w-25 mb-3" placeholder="Enter number">

<button class="btn btn-primary">Check</button>

</form>

@if($result != "")

<h3>Number {{ $number }} is {{ $result }}</h3>

@endif

<a href="/multable" class="btn btn-secondary">Multiplication</a>
<a href="/prime" class="btn btn-success">Prime Checker</a>

</div>

</body>
</html>