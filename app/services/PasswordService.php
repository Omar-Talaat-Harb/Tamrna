<?php

namespace app\services;

use App\Models\PasswordResetToken;
use App\Models\User;
use App\Notifications\ResetPasswordOtpNotification;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;


class PasswordService
{

  private function validateCurrentPassword(string $current_password)
  {
    //dd(auth()->user()->password);
    if(!password_verify($current_password , auth()->user()->password)){
       response()->json([
        'status'=>'failed',
        'message' => 'password did not match the current password'
      ],401)->send();
      exit;
    }
  }


  public function changePassword(array $data)
  {
    $this->validateCurrentPassword($data['current_password']);
    $user = auth('api')->user();
    $user->password = Hash::make($data['password']);
    $user->token_version++;
    $user->save();

    auth('api')->invalidate();
    $newToken = auth('api')->login($user);

    return response()->json([
        'status'=>'success',
        'message'=>'Password updated successfully',
        'access_token' => $newToken
    ]);

  }

  public function forgotPassword(string $email)
  {
    $user = User::where('email', $email)->first();

        $token = random_int(100000, 999999);


        $notification =PasswordResetToken::updateOrCreate(
            ['email' => $email],
            ['token'=>$token , 'created_at'=>now()]
        );

        try {
            Notification::send($user, new ResetPasswordOtpNotification($token));
        } catch (Exception $e) {
          return response()->json([
              'status' => 'failed',
              'message' => $e,
          ], 500);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'OTP sent to your email.',
        ]);

  }

  public function verifyOtp(string $email , string $token)
  {
        $record = PasswordResetToken::where(
            'email' , $email)->latest()->first();

        if(!$record){
            return response()->json([
                'status'=>'failed',
                'message'=>'No Otp request found for this email;'
            ],422);
        }
        if(!Hash::check($token,$record->token)){
           return response()->json([
            'status' => 'failed',
            'message' => 'Invalid OTP.',
            ], 422);
        }
        $record->update(['is_verified'=>true]);
        return response()->json([
            'status' => 'success',
            'message' => 'OTP verified. You may now reset your password.',
        ]);
  }

  public function resetPassword(string $email,string $password)
  {
      $record = PasswordResetToken::where('email',$email)
        ->where('is_verified',true)
        ->latest()
        ->first();

        if (!$record) {
        return response()->json(['message' => 'OTP verification required'], 422);
        }

        $user = User::where('email',$email)->first();
        $user->update(['password' => Hash::make($password)]);

        $record->delete();

        return response()->json(['message' => 'Password reset successfully.']);
  }
}
