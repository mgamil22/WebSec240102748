<!DOCTYPE html>
<html>

<head>

<title>Even Numbers</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<h2>Even Numbers</h2>

@foreach(range(1,100) as $i)

@if($i % 2 == 0)

<span class="badge bg-primary">{{$i}}</span>

@else

<span class="badge bg-secondary">{{$i}}</span>

@endif

@endforeach

</div>

</body>

</html>