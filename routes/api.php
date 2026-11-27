<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\TwitterController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\FavoriteController;
use App\Http\Controllers\Api\EnterpriseController;
use App\Http\Controllers\Api\SocialAuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('login/{provider}', [SocialAuthController::class, 'redirectToProvider']);
Route::get('login/{provider}/callback', [SocialAuthController::class, 'handleProviderCallback']);
Route::post('signup/verifyEmail', [AuthController::class, 'verifyEmailToSignUp']);
Route::post('signup/verifyCode', [AuthController::class, 'verifyCodeToSignUp']);
Route::post('signup/finishSignUp', [AuthController::class, 'finishSignUp']);
Route::post('password/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('password/reset', [AuthController::class, 'passwordReset']);

Route::middleware(['apiAuth'])->group(function () {
    Route::get('/logout', [AuthController::class, 'logout']);
    Route::get('/project', function () {
        return 'Projects Fetch Successfully!';
    });
    Route::group(['prefix' => 'user', 'namespace' => 'User'], function () {
        Route::get('getCurrent', [UserController::class, "getCurrent"]);
        Route::post('profile/update', [UserController::class, "updateBasicInformation"]);
        Route::post('change/password', [UserController::class, "updatePassword"]);
        Route::get('searchHistory', [UserController::class, "searchHistory"]);

    });
    Route::group(['prefix' => 'favorite', 'namespace' => 'Favorite'], function () {
        Route::get('/', [FavoriteController::class, "get"]);
        Route::post('/toggle', [FavoriteController::class, "toggle"]);
    });
    Route::get('search', [TwitterController::class, 'searchTweets']);
    Route::group(['prefix' => 'enterprise', 'namespace' => 'Enterprise'], function () {
        Route::get('/', [EnterpriseController::class, "get"]);
        Route::get('/promotions/{enterprise_id?}', [EnterpriseController::class, "promotions"]);
    });
});


Route::group(['prefix' => 'categories', 'namespace' => 'Category'], function () {
    Route::get('/', [CategoryController::class, "get"]);
});
Route::get('search', [TwitterController::class, 'searchTweets']);

