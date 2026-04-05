<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BuyRide;
use App\Models\BuyFrame;
use App\Models\BuyTheme;
use App\Models\BuyUnique;
use App\Models\UniqueNumber;
use App\Models\Ride;
use App\Models\Frame;
use App\Models\Theme;
use App\Models\UserTag;
use App\Models\UserBadge;
use App\Models\Tag;
use App\Models\Badge;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Http\Request;

class BuyController extends Controller
{
    // -------- BUY --------

     public function buyRide(Request $request)
    {
        $data = $request->validate([
            'ride_id' => ['required','integer','exists:rides,id'],
        ]);

        $userId = $request->user()->id;

        $exists = BuyRide::where('user_id', $userId)
            ->where('ride_id', $data['ride_id'])
            ->where('status', 'Paid')
            ->exists();

        if ($exists) {
            return response()->json(['success'=>false,'message'=>'Already purchased'], 422);
        }

        return DB::transaction(function () use ($userId, $data) {

            $user = User::lockForUpdate()->findOrFail($userId);
            $ride = Ride::findOrFail($data['ride_id']);

            $price = $ride->coins; // ✅ coins price

            if ($user->coin < $price) {
                return response()->json(['success'=>false,'message'=>'Insufficient coins'], 422);
            }

            $user->coin -= $price;
            $user->coin_spent = ($user->coin_spent ?? 0) + $price;
            $user->save();

            $row = BuyRide::create([
                'user_id' => $userId,
                'ride_id' => $data['ride_id'],
                'status'  => 'Paid',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Ride purchased',
                'data' => [
                    'purchase' => $row,
                    'deducted' => $price,
                    'balance'  => $user->coin,
                    'coin_spent' => $user->coin_spent,
                ]
            ], 201);
        });
    }

    public function buyFrame(Request $request)
    {
        $data = $request->validate([
            'frame_id' => ['required','integer','exists:frames,id'],
        ]);

        $userId = $request->user()->id;

        $exists = BuyFrame::where('user_id', $userId)
            ->where('frame_id', $data['frame_id'])
            ->where('status', 'Paid')
            ->exists();

        if ($exists) {
            return response()->json(['success'=>false,'message'=>'Already purchased'], 422);
        }

        return DB::transaction(function () use ($userId, $data) {

            $user  = User::lockForUpdate()->findOrFail($userId);
            $frame = Frame::findOrFail($data['frame_id']);

            $price = $frame->coins; // ✅ coins price

            if ($user->coin < $price) {
                return response()->json(['success'=>false,'message'=>'Insufficient coins'], 422);
            }

            $user->coin -= $price;
            $user->coin_spent = ($user->coin_spent ?? 0) + $price;
            $user->save();

            $row = BuyFrame::create([
                'user_id'  => $userId,
                'frame_id' => $data['frame_id'],
                'status'   => 'Paid',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Frame purchased',
                'data' => [
                    'purchase' => $row,
                    'deducted' => $price,
                    'balance'  => $user->coin,
                    'coin_spent' => $user->coin_spent,
                ]
            ], 201);
        });
    }

    public function buyTheme(Request $request)
    {
        $data = $request->validate([
            'theme_id' => ['required','integer','exists:themes,id'],
        ]);

        $userId = $request->user()->id;

        $exists = BuyTheme::where('user_id', $userId)
            ->where('theme_id', $data['theme_id'])
            ->where('status', 'Paid')
            ->exists();

        if ($exists) {
            return response()->json(['success'=>false,'message'=>'Already purchased'], 422);
        }

        return DB::transaction(function () use ($userId, $data) {

            $user  = User::lockForUpdate()->findOrFail($userId);
            $theme = Theme::findOrFail($data['theme_id']);

            $price = $theme->coins; // ✅ coins price

            if ($user->coin < $price) {
                return response()->json(['success'=>false,'message'=>'Insufficient coins'], 422);
            }

            $user->coin -= $price;
            $user->coin_spent = ($user->coin_spent ?? 0) + $price;
            $user->save();

            $row = BuyTheme::create([
                'user_id'  => $userId,
                'theme_id' => $data['theme_id'],
                'status'   => 'Paid',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Theme purchased',
                'data' => [
                    'purchase' => $row,
                    'deducted' => $price,
                    'balance'  => $user->coin,
                    'coin_spent' => $user->coin_spent,
                ]
            ], 201);
        });
    }

    // -------- MY PURCHASE LISTS (optional) --------

    public function myRides(Request $request)
    {
        $data = BuyRide::where('user_id', $request->user()->id)
            ->where('status', 'Paid')
            ->latest()
            ->paginate(20);

        return response()->json(['success'=>true,'data'=>$data]);
    }

    public function myFrames(Request $request)
    {
        $data = BuyFrame::where('user_id', $request->user()->id)
            ->where('status', 'Paid')
            ->latest()
            ->paginate(20);

        return response()->json(['success'=>true,'data'=>$data]);
    }

    public function myThemes(Request $request)
    {
        $data = BuyTheme::where('user_id', $request->user()->id)
            ->where('status', 'Paid')
            ->latest()
            ->paginate(20);

        return response()->json(['success'=>true,'data'=>$data]);
    }


    public function buyTag(Request $request)
    {
        $data = $request->validate([
            'tag_id' => ['required','integer','exists:tags,id'],
        ]);

        $userId = $request->user()->id;

        $exists = UserTag::where('user_id', $userId)
            ->where('tag_id', $data['tag_id'])
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'Tag already owned'
            ], 422);
        }

        $row = UserTag::create([
            'user_id' => $userId,
            'tag_id'  => $data['tag_id'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Tag purchased',
            'data' => $row
        ], 201);
    }
    
    public function buyBadge(Request $request)
    {
        $data = $request->validate([
            'badge_id' => ['required','integer','exists:badges,id'],
        ]);
    
        $userId = $request->user()->id;
    
        $exists = UserBadge::where('user_id', $userId)
            ->where('badge_id', $data['badge_id'])
            ->exists();
    
        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'Badge already owned'
            ], 422);
        }
    
        $row = UserBadge::create([
            'user_id'  => $userId,
            'badge_id' => $data['badge_id'],
        ]);
    
        return response()->json([
            'success' => true,
            'message' => 'Badge purchased',
            'data' => $row
        ], 201);
    }
    
    
    
    public function myTags(Request $request)
    {
        $tags = UserTag::with('tag')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();
    
        return response()->json([
            'success' => true,
            'data' => $tags
        ]);
    }
    
    
    public function myBadges(Request $request)
    {
        $badges = UserBadge::with('badge')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();
    
        return response()->json([
            'success' => true,
            'data' => $badges
        ]);
    }
    
    
    
    public function buyUnique(Request $request)
    {
        $data = $request->validate([
            'unique_id' => ['required', 'integer', 'exists:unique_numbers,id'],
        ]);
    
        $authUser = $request->user();
    
        return DB::transaction(function () use ($authUser, $data) {
    
            // ock user for safe coin deduction
            $user = User::lockForUpdate()->findOrFail($authUser->id);
    
            $unique = UniqueNumber::findOrFail($data['unique_id']);
    
            // rice from your schema column
            $price = (int) $unique->coin_value;
    
            // f already purchased (Paid) then just apply
            $alreadyPaid = BuyUnique::where('user_id', $user->id)
                ->where('unique_id', $unique->id)
                ->where('status', 'Paid')
                ->exists();
    
            if (!$alreadyPaid) {
    
                if ($user->coin < $price) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Insufficient coins'
                    ], 422);
                }
    
                // educt coins
                $user->coin -= $price;
                $user->coin_spent = ($user->coin_spent ?? 0) + $price;
                $user->save();
    
                // reate purchase row (or update if exists)
                BuyUnique::updateOrCreate(
                    ['user_id' => $user->id, 'unique_id' => $unique->id],
                    ['status' => 'Paid']
                );
            }
    
            // Apply unique to user
            $user->unique_id = $unique->id; // make sure users table has unique_id nullable
            $user->save();
    
            return response()->json([
                'success' => true,
                'message' => $alreadyPaid
                    ? 'Unique already purchased, applied successfully'
                    : 'Unique purchased & applied successfully',
                'data' => [
                    'unique_id'   => $unique->id,
                    'unique_number' => $unique->unique_number,
                    'validity_type' => $unique->validity_type,
                    'validity'      => $unique->validity,
                    'deducted'    => $alreadyPaid ? 0 : $price,
                    'balance'     => $user->coin,
                    'coin_spent'  => $user->coin_spent,
                ]
            ], $alreadyPaid ? 200 : 201);
        });
    }

}
