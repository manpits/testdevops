<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('square-root');
});

Route::get('/square-root', function () {
    return view('square-root');
});

Route::post('/square-root', function (Request $request) {
    $validated = $request->validate([
        'number' => ['required', 'numeric', 'min:0'],
    ], [
        'number.required' => 'Bilangan wajib diisi.',
        'number.numeric' => 'Input harus berupa angka.',
        'number.min' => 'Bilangan tidak boleh negatif.',
    ]);

    $number = (float) $validated['number'];
    $result = sqrt($number);

    return view('square-root', [
        'number' => $validated['number'],
        'result' => $result,
    ]);
});
