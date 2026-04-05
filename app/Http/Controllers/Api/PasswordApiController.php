<?php

namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use App\Mail\PasswordResetCodeMail;
use App\Models\PasswordResetCode;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class PasswordApiController extends Controller
{
    // POST /api/auth/forgot-password
    public function forgot(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $code = (string) random_int(100000, 999999);

        PasswordResetCode::updateOrCreate(
            ['email' => $request->email],
            [
                'code_hash' => Hash::make($code),
                'attempts' => 0,
                'expires_at' => now()->addMinutes(10),
            ]
        );

        // Security: don't reveal if user exists
        if (User::where('email', $request->email)->exists()) {
            Mail::to($request->email)->send(new PasswordResetCodeMail($code));
        }

        return response()->json([
            'message' => 'If that email exists, a reset code was sent.',
        ]);
    }

    // POST /api/auth/reset-password
    public function reset(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'code' => 'required|string',
            'password' => 'required|min:8|confirmed',
        ]);

        $row = PasswordResetCode::where('email', $request->email)->first();

        if (!$row || now()->greaterThan($row->expires_at)) {
            optional($row)->delete();
            return response()->json(['message' => 'Invalid/expired code.'], 422);
        }

        if ($row->attempts >= 5) {
            $row->delete();
            return response()->json(['message' => 'Too many attempts. Request new code.'], 429);
        }

        if (!Hash::check($request->code, $row->code_hash)) {
            $row->increment('attempts');
            return response()->json(['message' => 'Invalid/expired code.'], 422);
        }

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            $row->delete();
            return response()->json(['message' => 'Invalid/expired code.'], 422);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        // one-time use
        $row->delete();

        return response()->json(['message' => 'Password reset successful.']);
    }
}