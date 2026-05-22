<?php

use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// お問い合わせフォーム
Route::get('/', [ContactController::class, 'index']);
Route::post('/confirm', [ContactController::class, 'confirm']);
Route::post('/thanks', [ContactController::class, 'store']);


// 認証後のみアクセス可能
Route::middleware('auth')->group(function () {

    // 管理画面
    Route::get('/admin', [ContactController::class, 'admin']);

    // 検索機能
    Route::get('/search', [ContactController::class, 'search']);

    // 検索リセット
    Route::get('/reset', [ContactController::class, 'reset']);

    // 削除機能
    Route::post('/delete', [ContactController::class, 'destroy']);

    // エクスポート機能(追加できたらする)
    Route::get('/export', [ContactController::class, 'export']);
    Route::get('/test-register', function () {
        return view('auth.register');
    });
});
