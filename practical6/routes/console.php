<?php

use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Log;
use App\Models\Student;

Schedule::call(function () {
    Log::info("Daily Scheduler Running: " . now());
})->daily();

Schedule::call(function () {
    Student::where('is_active', 0)->delete();
})->daily();
