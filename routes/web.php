<?php

use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
// Route::get('/test', function () {
//     // $users = User::limit(2)->get();
//     // $users = User::paginate(1);
//     // dd($users->links());

//     $data['name'] = 'tets';
//     dd($data['phone']);
// });

Route::get('/test-add-user',[UserController::class,'testAddUser']);
// Route::post();
// Route::put();
// Route::patch();
// Route::delete();
