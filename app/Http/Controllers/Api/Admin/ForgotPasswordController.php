<?php

namespace App\Http\Controllers\Api\Admin;
// namespace App\Mailers;

// use PHPMailer\PHPMailer\PHPMailer;
// use PHPMailer\PHPMailer\Exception;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use App\Mailers\CustomMailer;

class ForgotPasswordController extends Controller
{
    //
    // ===============================
    // 1. SEND OTP
    // ===============================
    public function sendOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email'
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 0, 'errors' => $validator->errors()], 422);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'status' => 0,
                'message' => 'Email not found.'
            ], 404);
        }

        $otp = rand(1000, 9999);

        // Store or update OTP
        DB::table('password_resets')->updateOrInsert(
            ['email' => $request->email],
            [
                'otp' => $otp,
                'expires_at' => Carbon::now()->addMinutes(10),
                'created_at' => Carbon::now()
            ]
        );

        // SEND EMAIL USING CUSTOM MAILER (PHPMailer + Blade UI)
        try {
            $mailer = new CustomMailer();
            $mailer->sendMail(
                $request->email,                      // to
                'Your Password Reset OTP',           // subject
                'emails.forgot_password_otp',        // blade file
                ['otp' => $otp]                      // data passed to UI
            );
        } catch (\Exception $ex) {
            return response()->json([
                'status' => 0,
                'message' => 'Failed to send OTP email.',
                'error' => $ex->getMessage()
            ], 500);
        }

        return response()->json([
            'status' => 1,
            'message' => 'OTP sent successfully.'
        ]);
    }

    // send otp to mail
    public function createOTP($email_id, $subject, $message)
    {
        $mailer = new CustomMailer();

        // Assuming CustomMailer uses PHPMailer internally
        $mailer->SMTPDebug = 0;

        // Send the email
        $result = $mailer->sendMail($email_id, $subject, $message);

        if ($result === true) {
            return true;
        } else {
            return false;
        }
    }
    
    // ===============================
    // 2. VERIFY OTP
    // ===============================
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:4'
        ]);

        $record = DB::table('password_resets')
            ->where('email', $request->email)
            ->where('otp', $request->otp)
            ->first();

        if (!$record) {
            return response()->json([
                'status' => 0,
                'message' => 'Invalid OTP.'
            ], 400);
        }

        if (Carbon::now()->greaterThan($record->expires_at)) {
            return response()->json([
                'status' => 0,
                'message' => 'OTP expired.'
            ], 400);
        }

        return response()->json([
            'status' => 1,
            'message' => 'OTP verified successfully.'
        ]);
    }

    // ===============================
    // 3. RESET PASSWORD
    // ===============================
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:4',
            'password' => 'required|min:8'
        ]);

        $record = DB::table('password_resets')
            ->where('email', $request->email)
            ->where('otp', $request->otp)
            ->first();

        if (!$record) {
            return response()->json([
                'status' => 0,
                'message' => 'Invalid request.'
            ], 400);
        }

        $user = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        $user->save();

        // Delete the OTP record
        DB::table('password_resets')->where('email', $request->email)->delete();

        return response()->json([
            'status' => 1,
            'message' => 'Password reset successfully.'
        ]);
    }
}
