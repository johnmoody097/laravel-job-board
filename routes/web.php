<?php

use App\Models\Job;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('job.index', [
        'jobs' => Job::all(),
    ]);
});