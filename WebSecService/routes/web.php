<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
    return redirect('/multable');
});


Route::get('/multable', function (Request $request) {

    $number = $request->input('number', 1);

    return view('multable', ['number' => $number]);

});


Route::get('/evenodd', function (Request $request) {

    $number = $request->input('number', 0);

    $result = "";

    if ($number != 0) {

        if ($number % 2 == 0) {
            $result = "Even";
        } else {
            $result = "Odd";
        }

    }

    return view('evenodd', compact('number','result'));

});


Route::get('/prime', function (Request $request) {

    $number = $request->input('number', 0);

    $result = "";

    if ($number > 1) {

        $prime = true;

        for ($i = 2; $i <= sqrt($number); $i++) {

            if ($number % $i == 0) {
                $prime = false;
                break;
            }

        }

        if ($prime) {
            $result = "Prime Number";
        } else {
            $result = "Not Prime Number";
        }

    }

    return view('prime', compact('number','result'));

});