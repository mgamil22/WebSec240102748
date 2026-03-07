<!DOCTYPE html>
<html>

<head>

<title>Prime Checker</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2>Prime Number Checker</h2>

<form method="GET" action="/prime">

<input type="number" name="number" class="form-control w-25 mb-3" placeholder="Enter number">

<button class="btn btn-primary">Check</button>

</form>

@if($result != "")

<h3>{{ $number }} is {{ $result }}</h3>

@endif

<a href="/multable" class="btn btn-secondary">Multiplication</a>
<a href="/evenodd" class="btn btn-warning">Even/Odd</a>

</div>

</body>
</html>