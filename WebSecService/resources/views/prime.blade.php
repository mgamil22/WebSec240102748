<?php

function isPrime($number)
{
    if ($number <= 1) return false;

    for ($i = 2; $i < $number; $i++) {
        if ($number % $i == 0)
            return false;
    }

    return true;
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Prime Numbers</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<h2>Prime Numbers</h2>

@foreach(range(1,100) as $i)

@if(isPrime($i))

<span class="badge bg-primary">{{$i}}</span>

@else

<span class="badge bg-secondary">{{$i}}</span>

@endif

@endforeach

</div>

</body>

</html>