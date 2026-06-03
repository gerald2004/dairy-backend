<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\OtpCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class AuthController extends Controller
{
    // Send OTP to phone
    public function sendOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required|string|regex:/^\+?[0-9]{9,15}$/',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $phone = $request->phone;
        $otp = rand(100000, 999999); // 6 digit OTP

        // Save OTP
        OtpCode::updateOrCreate(
            ['phone' => $phone],
            [
                'otp' => $otp,
                'expires_at' => Carbon::now()->addMinutes(10),
                'used' => false
            ]
        );

        // TODO: Integrate real SMS service later (e.g. Africa's Talking, Twilio, etc.)
        // For now, return OTP in response for Postman testing
        return response()->json([
            'status' => 'success',
            'message' => 'OTP sent successfully',
            'phone' => $phone,
            'otp' => $otp,           // Remove this in production!
            'expires_in' => 600
        ]);
    }

    // Verify OTP
    public function verifyOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required|string',
            'otp' => 'required|string|size:6',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $otpCode = OtpCode::where('phone', $request->phone)
            ->where('otp', $request->otp)
            ->where('used', false)
            ->where('expires_at', '>', Carbon::now())
            ->first();

        if (!$otpCode) {
            return response()->json(['message' => 'Invalid or expired OTP'], 400);
        }

        $otpCode->update(['used' => true]);

        return response()->json([
            'status' => 'success',
            'message' => 'OTP verified successfully'
        ]);
    }

    // Register or Login
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required|string|unique:users,phone',
            'name' => 'required|string|max:255',
            'country_code' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = User::create([
            'phone' => $request->phone,
            'name' => $request->name,
            'country_code' => $request->country_code ?? '+256',
            'auth_provider' => 'phone',
            'phone_verified' => true,
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status' => 'success',
            'user' => $user,
            'token' => $token,
            'token_type' => 'Bearer'
        ], 201);
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = User::where('phone', $request->phone)->first();

        if (!$user || !$user->phone_verified) {
            return response()->json(['message' => 'User not found or not verified'], 404);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        $user->update(['last_login' => now()]);

        return response()->json([
            'status' => 'success',
            'user' => $user,
            'token' => $token,
            'token_type' => 'Bearer'
        ]);
    }

    public function me(Request $request)
    {
        return response()->json($request->user());
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out successfully']);
    }
}