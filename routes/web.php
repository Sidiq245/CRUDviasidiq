<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\ExportLogController;

Route::get('/export-pdf', [ExportLogController::class, 'exportPdf']);