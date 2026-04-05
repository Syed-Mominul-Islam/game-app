<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RolePermissionController;
use App\Http\Controllers\UserManagerController;


use App\Http\Controllers\NotificationController;

use App\Http\Controllers\AgencyController;

use App\Http\Controllers\HomeBannerController;
use App\Http\Controllers\GiftBannerController;

use App\Http\Controllers\SplashBannerController;
use App\Http\Controllers\GameBannerController;

use App\Http\Controllers\ContentController;

use App\Http\Controllers\GiftCategoryController;
use App\Http\Controllers\GiftController;
use App\Http\Controllers\CoinTraderController;
use App\Http\Controllers\Store\RideController;
use App\Http\Controllers\Store\ThemeController;
use App\Http\Controllers\Store\FrameController;
use App\Http\Controllers\Store\ReactionController;
use App\Http\Controllers\Store\BeautyEffectController;

use App\Http\Controllers\TagController;
use App\Http\Controllers\BadgeController;

use App\Http\Controllers\CoinPlanController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\HostController;

use App\Http\Controllers\LevelUpController;

use App\Http\Controllers\UniqueNumberController;


use App\Http\Controllers\RoomController;


use App\Http\Controllers\CoinWithdrawController;


use App\Http\Controllers\PaymentMethodController;

use App\Http\Controllers\ElementController;


use App\Http\Controllers\SpecialUserController;
use App\Http\Controllers\RoleFeatureWebController;
use App\Http\Controllers\WithdrawController;
use App\Http\Controllers\SupportController;






use Carbon\Carbon;

Route::get('/site-down', function () {
    Artisan::call('down');
    return "Website is now in maintenance mode.";
});

Route::get('/site-up', function () {
    Artisan::call('up');
    return "Website is live again.";
});

Route::get('/maintenance/refresh', function () {
    Artisan::call('optimize:clear');    // clears route, config, view, cache
    Artisan::call('optimize');          // rebuilds cache
    return 'App optimized & caches cleared.';
});

Route::get('/create-personal-access-client', function () {
    // Run the Artisan command to create a personal access client
    Artisan::call('passport:client', ['--personal' => true]);

    // Return a response
    return response()->json([
        'message' => 'Personal access client created successfully.',
    ]);
});

Route::get('/', function () {
    return view('auth.login');
});



Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home'); //->middleware('role');

Route::resource('roles', RoleController::class);
//Route::resource('permissions', PermissionController::class);

Route::resource('role_user', UserManagerController::class);

Route::get('/host/users', [HostController::class, 'hostUsers'])->name('host.users');
Route::get('/host/application', [HostController::class, 'hostRequest'])->name('host.application');

Route::get('/admin-profile', [UserManagerController::class, 'profileEdit'])->name('profile.edit');
Route::post('/admin-profile', [UserManagerController::class, 'profileUpdate'])->name('profile.update');







Route::get('send-sms', [SmsController::class, 'sendSms']);
Route::get('check-status/{clienttransid}', [SmsController::class, 'checkStatus']);






Route::prefix('permissions')->group(function () {
    Route::get('/', [PermissionController::class, 'index'])->name('permissions.index');
    Route::get('create', [PermissionController::class, 'create'])->name('permissions.create');
    Route::post('store', [PermissionController::class, 'store'])->name('permissions.store');
    Route::get('edit/{id}', [PermissionController::class, 'edit'])->name('permissions.edit');
    Route::put('update/{id}', [PermissionController::class, 'update'])->name('permissions.update');
    Route::delete('destroy/{id}', [PermissionController::class, 'destroy'])->name('permissions.destroy');
    
    // Bulk actions
    Route::post('bulk-delete', [PermissionController::class, 'bulkDelete'])->name('permissions.bulk-destroy');
    Route::post('bulk-update', [PermissionController::class, 'bulkEdit'])->name('permissions.bulk-update');
    Route::post('bulk-store', [PermissionController::class, 'bulkCreate'])->name('permissions.bulk-store');
});



Route::middleware('auth')->group(function () {
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::get('/notifications/all', [NotificationController::class, 'fetchAll'])->name('notifications.all');
    
    
    
});












Route::prefix('role-permissions')->group(function () {
    Route::get('/create', [RolePermissionController::class, 'create'])->name('role-permissions.create');
    Route::post('/store', [RolePermissionController::class, 'store'])->name('role-permissions.store');
    Route::get('/{role}/edit', [RolePermissionController::class, 'edit'])->name('role-permissions.edit');
    Route::get('/{role}/permissions', [RolePermissionController::class, 'getRolePermissions'])->name('role-permissions.get');
});

Route::get('/create-personal-access-client', [TestController::class, 'createPersonalAccessClient']);



Route::resource('agencies', AgencyController::class);
Route::resource('coin-traders', CoinTraderController::class);

Route::resource('home-banners', HomeBannerController::class);

Route::resource('gift-banners', GiftBannerController::class);

Route::resource('splash-banners', SplashBannerController::class);

Route::resource('game-banners', GameBannerController::class);

Route::resource('contents', ContentController::class);




Route::get('/social-media/posts', [ContentController::class, 'textIndex'])->name('contents.text');
Route::get('/social-media/video', [ContentController::class, 'videoIndex'])->name('contents.video');

Route::resource('gifts', GiftController::class);

Route::resource('gift-categories', GiftCategoryController::class);

Route::resource('rides', RideController::class);


Route::resource('themes', ThemeController::class);
Route::resource('frames', FrameController::class);


Route::resource('reactions', ReactionController::class);
Route::resource('beauty_effects', BeautyEffectController::class);


Route::resource('tags', TagController::class);
Route::resource('badges', BadgeController::class);


Route::resource('games', GameController::class);
Route::resource('coin-plans', CoinPlanController::class);



Route::resource('level-ups', LevelUpController::class);

Route::resource('unique-numbers', UniqueNumberController::class);

Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');
Route::post('/rooms/{id}/close', [RoomController::class, 'close'])->name('rooms.close');
Route::post('/rooms/{id}/ban',   [RoomController::class, 'ban'])->name('rooms.ban');

Route::delete('/rooms/{id}', [RoomController::class, 'destroy'])->name('rooms.destroy');


Route::resource('coin-withdraws', CoinWithdrawController::class);



    Route::get('/admin/payment-methods', [PaymentMethodController::class, 'index'])->name('payment_methods.index');
    Route::post('/admin/payment-methods', [PaymentMethodController::class, 'store'])->name('payment_methods.store');
    Route::post('/admin/payment-methods/{paymentMethod}', [PaymentMethodController::class, 'update'])->name('payment_methods.update');
    Route::delete('/admin/payment-methods/{paymentMethod}', [PaymentMethodController::class, 'destroy'])->name('payment_methods.destroy');




Route::resource('elements', ElementController::class);


Route::post('/coin-traders/adjust-coins', [CoinTraderController::class, 'adjustCoins'])
    ->name('coin-traders.adjust-coins');

Route::get('/coin-traders/{id}/transactions', [CoinTraderController::class, 'transactions']);


Route::put('/users/{user}/toggle-status', [UserManagerController::class, 'toggleStatus'])
    ->name('users.toggle-status');
    
    
    
Route::resource('special-users', SpecialUserController::class);



Route::get('/role-features', [RoleFeatureWebController::class, 'index'])->name('role.features.index');

Route::post('/role-features', [RoleFeatureWebController::class, 'store'])->name('role.features.store');

Route::post('/role-features/toggle/{id}', [RoleFeatureWebController::class, 'toggle'])->name('role.features.toggle');

Route::delete('/role-features/{id}', [RoleFeatureWebController::class, 'destroy'])->name('role.features.destroy');

Route::get('/payouts', [WithdrawController::class, 'index'])->name('admin.payouts.index');
Route::post('/payouts/{withdrawal}/approve', [WithdrawController::class, 'approve'])->name('admin.payouts.approve');
Route::post('/payouts/{withdrawal}/cancel', [WithdrawController::class, 'cancel'])->name('admin.payouts.cancel');


//support 

Route::get('/support', [SupportController::class,'edit'])->name('admin.support.edit');

Route::post('/support/update', [SupportController::class,'update'])->name('admin.support.update');


















