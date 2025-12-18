<?php
use App\Models\Activity;
use Illuminate\Support\Facades\Route;

// API lấy danh sách tất cả hoạt động
Route::get('/activities', function () {
    return Activity::all();
});