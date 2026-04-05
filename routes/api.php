<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LeadController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\BadgeController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\TagController;
use App\Http\Controllers\Api\StoreController;
use App\Http\Controllers\Api\BeautyEffectController;
use App\Http\Controllers\Api\ReactionController;
use App\Http\Controllers\Api\BannerController;
use App\Http\Controllers\Api\GiftController;

use App\Http\Controllers\Api\RoomController;


use App\Http\Controllers\Api\ConversationController;
use App\Http\Controllers\Api\MessageController;
use App\Http\Controllers\Api\ChatUploadController;

use App\Http\Controllers\Api\FollowController;
use App\Http\Controllers\Api\FriendController;
use App\Http\Controllers\Api\MatchController;

use App\Http\Controllers\Api\ContentController;

use App\Http\Controllers\Api\StripeCheckoutController;

use App\Http\Controllers\Api\CommonController;
use App\Http\Controllers\Api\PayoutController;

use App\Http\Controllers\Api\BuyController;
use App\Http\Controllers\Api\ApplyController;

use App\Http\Controllers\Api\VipController;

use App\Http\Controllers\Api\PasswordApiController;

use App\Http\Controllers\Api\RoleFeatureApiController;

use App\Http\Controllers\Api\WithdrawController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });



  Route::post('/login', [AuthController::class, 'login']);


  Route::post('register', [AuthController::class, 'register']);


  Route::post('forgot-password', [AuthController::class, 'forgotPassword']);
  Route::post('reset-password', [AuthController::class, 'resetPassword']);

    Route::prefix('user')->middleware('auth:api')->group(function () {
        Route::get('/profile', [ProfileController::class, 'show']);
        // Route::put('/profile', [ProfileController::class, 'update']);
         Route::post('/logout', [AuthController::class, 'logout']);
    
         Route::post('/profile/update', [ProfileController::class, 'update']);
        
    });



Route::middleware(['auth:api'])->group(function () {
    Route::get('/users', [UserController::class, 'index']);
    Route::get('/users/{id}', [UserController::class, 'show']);



    Route::get('/badges', [BadgeController::class, 'index']);
    Route::get('/tags', [TagController::class, 'index']);
    Route::get('/frames', [StoreController::class, 'frameList']);
    Route::get('/rides',  [StoreController::class, 'rideList']);
    Route::get('/themes', [StoreController::class, 'themeList']);

    Route::get('/beauty-effects',  [BeautyEffectController::class, 'index']);
    Route::get('/reactions',       [ReactionController::class, 'index']);


    Route::get('/banners/home',   [BannerController::class, 'homeBanners']);
    Route::get('/banners/game',   [BannerController::class, 'gameBanners']);
    Route::get('/banners/splash', [BannerController::class, 'splashBanners']);
    Route::get('/banners/gift',   [BannerController::class, 'giftBanners']);


    Route::get('/gift-categories',                [GiftController::class, 'categories']);
    Route::get('/gift-categories-with-gifts',     [GiftController::class, 'categoryWiseGifts']);
    Route::get('/gift-categories/{id}/gifts',     [GiftController::class, 'giftsByCategory']);
    Route::get('/gifts',                          [GiftController::class, 'allGifts']);
    
    
    //Room 

    Route::get('/rooms', [RoomController::class, 'index']);
    Route::post('/rooms/create', [RoomController::class, 'store']);
    Route::get('/rooms/{id}', [RoomController::class, 'show']);

    Route::post('/rooms/{id}/join', [RoomController::class, 'join']);
    Route::post('/rooms/{id}/leave', [RoomController::class, 'leave']);

    Route::post('/rooms/{id}/close', [RoomController::class, 'close']);
    Route::post('/rooms/{id}/kick/{userId}', [RoomController::class, 'kick']);
    Route::post('/rooms/{id}/mute/{userId}', [RoomController::class, 'mute']);
    
    //set room password
    Route::post('/rooms/{room}/password', [RoomController::class, 'setPassword']);

    // reset room password
    Route::put('/rooms/{room}/password', [RoomController::class, 'resetPassword']);

    // remove password / make public
    Route::delete('/rooms/{room}/password', [RoomController::class, 'removePassword']);



    // Start/get 1-to-1 conversation
    Route::post('/conversations', [ConversationController::class, 'store']);
    Route::get('/conversations', [ConversationController::class, 'index']);
    Route::get('/conversations/{id}', [ConversationController::class, 'show']);

    // Messages
    Route::get('/conversations/{id}/messages', [MessageController::class, 'index']);
    Route::post('/messages', [MessageController::class, 'store']);
    Route::post('/conversations/{id}/read', [MessageController::class, 'markRead']);

    // Upload (your move() style)
    Route::post('/chat/upload', [ChatUploadController::class, 'upload']);



    // FOLLOW
    Route::post('/users/{id}/follow', [FollowController::class, 'follow']);
    Route::post('/users/{id}/unfollow', [FollowController::class, 'unfollow']);
    Route::get('/me/followers', [FollowController::class, 'myFollowers']);
    Route::get('/me/following', [FollowController::class, 'myFollowing']);

    // FRIEND
    Route::post('/users/{id}/friend-request', [FriendController::class, 'sendRequest']);
    Route::post('/friend-requests/{id}/accept', [FriendController::class, 'accept']);
    Route::post('/friend-requests/{id}/reject', [FriendController::class, 'reject']);
    Route::get('/me/friend-requests', [FriendController::class, 'incomingRequests']);
    Route::get('/me/friends', [FriendController::class, 'myFriends']);
    Route::post('/users/{id}/unfriend', [FriendController::class, 'unfriend']);

    // MATCH (LIKE)
    Route::post('/users/{id}/like', [MatchController::class, 'like']);
    Route::post('/users/{id}/unlike', [MatchController::class, 'unlike']);
    Route::get('/me/matches', [MatchController::class, 'myMatches']);
    
    
    
    // TEXT POSTS
    Route::post('/posts', [ContentController::class, 'storeText']);          // create
    Route::post('/posts/{id}', [ContentController::class, 'updateText']);    // edit (or PUT)
    Route::delete('/posts/{id}', [ContentController::class, 'destroyText']); // delete

    // VIDEO POSTS
    Route::post('/videos', [ContentController::class, 'storeVideo']);          // create
    Route::post('/videos/{id}', [ContentController::class, 'updateVideo']);    // edit (or PUT)
    Route::delete('/videos/{id}', [ContentController::class, 'destroyVideo']); // delete

    // (optional) upload endpoints (banner style)
    Route::post('/posts/upload-image', [ContentController::class, 'uploadImage']);
    Route::post('/videos/upload', [ContentController::class, 'uploadVideoFile']);
    
    Route::get('/me/contents', [ContentController::class, 'myContents']);
    




    Route::get('/coin-plans', [CommonController::class, 'coinPlans']);
    Route::get('/coin-withdraws', [CommonController::class, 'coinWithdraws']);
    Route::get('/unique-numbers', [CommonController::class, 'uniqueNumbers']);
    Route::get('/level-ups', [CommonController::class, 'levelUps']);
    Route::get('/sounds', [CommonController::class, 'sound']);
    Route::post('/coins/transfer', [CommonController::class, 'transfer']);
    
    
    Route::get('/resellers', [CommonController::class, 'resellers']);
    
    Route::get('/user/coin-history', [CommonController::class, 'coinHistory']);
    
    Route::delete('/account', [CommonController::class, 'deleteAccount']);
    
    
    Route::get('/host/gift-leaderboard', [CommonController::class, 'hostGiftLeaderboard']);
    
    
    Route::get('/support', [CommonController::class, 'support']);
    
    
    

    
 
    
    
    
    
    Route::get('/payment-methods', [PayoutController::class, 'paymentMethods']);
    
    Route::get('/topup/status', [StripeCheckoutController::class, 'topupStatus']);
    
    Route::post('/buy/ride',  [BuyController::class, 'buyRide']);
    Route::post('/buy/frame', [BuyController::class, 'buyFrame']);
    Route::post('/buy/theme', [BuyController::class, 'buyTheme']);
    
    Route::post('/buy/unique', [BuyController::class, 'buyUnique']);


    Route::post('/buy/tag',   [BuyController::class, 'buyTag']);
    Route::post('/buy/badge', [BuyController::class, 'buyBadge']);

    // MY TAGS & BADGES
    Route::get('/me/tags',    [BuyController::class, 'myTags']);
    Route::get('/me/badges',  [BuyController::class, 'myBadges']);

    // MY PURCHASES (optional but useful)
    Route::get('/my/rides',  [BuyController::class, 'myRides']);
    Route::get('/my/frames', [BuyController::class, 'myFrames']);
    Route::get('/my/themes', [BuyController::class, 'myThemes']);

    // APPLY (must be purchased & Paid)
    Route::post('/apply/ride',  [ApplyController::class, 'applyRide']);
    Route::post('/apply/frame', [ApplyController::class, 'applyFrame']);
    Route::post('/apply/theme', [ApplyController::class, 'applyTheme']);
    
    

    Route::get('/vips', [VipController::class, 'index']);      
    Route::get('/vips/{id}', [VipController::class, 'show']); 
    
    
    
    Route::post('/user/profile-hide', [ProfileController::class, 'toggleProfileHide']);

    // Get user profile (respect hide)
    Route::get('/user/profile/{id}', [ProfileController::class, 'getProfile']);
    
    Route::get('/roles-with-features',  [RoleFeatureApiController::class, 'rolesWithFeatures']);

    Route::post('/withdraw', [WithdrawController::class, 'store']);
    Route::get('/my-withdraws', [WithdrawController::class, 'index']);

});





Route::prefix('auth')->group(function () {
    Route::post('/forgot-password', [PasswordApiController::class, 'forgot'])
        ->middleware('throttle:5,10');   // 5 requests / 10 minutes

    Route::post('/reset-password', [PasswordApiController::class, 'reset'])
        ->middleware('throttle:10,10');
});



Route::middleware('auth:api')->group(function () {
    Route::post('/coins/topup/stripe', [StripeCheckoutController::class, 'createCheckout']);
    Route::get('/coins/topup/{id}', [StripeCheckoutController::class, 'topupStatus']);
});

// Stripe calls this endpoint, so keep it PUBLIC
Route::post('/stripe/webhook', [StripeCheckoutController::class, 'webhook']);













   





