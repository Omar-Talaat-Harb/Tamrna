<?php

namespace app\services;


use App\Models\EmailVerificationToken;
use App\Models\User;
use App\Notifications\EmailVerificationOtpNotification;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;


class EmailVerificationService
{

  /**
   * Generate Verification Otp
   */
  public function generateVerificationOtp( String $email) : string
  {

    $token = random_int(100000, 999999);
    $saveToken = EmailVerificationToken::updateOrCreate(
            ['email' => $email],
            ['token'=>$token ,
            'expired_at' => now()->addMinutes(15)]
        );

    if($saveToken){
      return $token;
    }else{
      return response()->json([
      'status'=> 'fail',
      'message' => 'something went wrong when creating the verification code'
      ],500);
    }

  }

  // /**
  //  * Send Verification token to user
  //  */
  public function sendVerificationCode (object $user) : void
  {
    Notification::send($user, new EmailVerificationOtpNotification($this->generateVerificationOtp($user->email)));
  }

  /**
   * verify Token
   */
  public function verifyOtp (string $email , string $token)
  {
    $record = EmailVerificationToken::where('email' , $email)->latest()->first();

      if(!$record){
          return response()->json([
              'status'=>'failed',
              'message'=>'No verification request found for this email;'
          ],422);
      }
      if(!Hash::check($token,$record->token)){
          return response()->json([
          'status' => 'failed',
          'message' => 'Invalid Otp.',
          ], 422);
      }
      if ($record->isExpired()) {
        return response()->json([
          'status' => 'failed',
          'message' => 'OTP has expired. Please request a new one.',
        ], 422);
      }

      $record->delete();
  }

  /**
   * check if user has already been verified
   */
  public function checkIfEmailIsVerified(object $user) //:bool
  {
    //return (bool) $user->email_verified_at;
    if($user->email_verified_at){
      return response()->json([
        'status'=> 'failed',
        'message' => 'Email has already been verified'
      ],400);

     }
  }

  /**
   * Verify user email
   */

  public function verifyEmail(string $email, string $token)
{
    $user = User::where('email', $email)->first();

    if (!$user) {
        return response()->json([
            'status'  => 'failed',
            'message' => 'User not found'
        ], 404);
    }
    // check if already verified — return early if so
    $alreadyVerified = $this->checkIfEmailIsVerified($user);
    if ($alreadyVerified) return $alreadyVerified;

    // validate OTP — return early if invalid
    $otpResult = $this->verifyOtp($email, $token);
    if ($otpResult) return $otpResult;

    // only reaches here if OTP is valid and email not yet verified
    if ($user->markEmailAsVerified()) {

        return response()->json([
            'status'  => 'success',
            'message' => 'Email has been verified successfully'
        ]);
    }

    return response()->json([
        'status'  => 'failed',
        'message' => 'Email verification failed, please try again later'
    ], 400);
}

  /**
   * Resend verification link with token
  */
  public function resendCode(string $email)
  {
      $user = User::where('email', $email)->first();
      if($user){
        $this->sendVerificationCode($user);
        return response()->json([
          'status'=> 'success',
          'message'=>'verification link sent successfully'
        ]);
      }else{
        return response()->json([
          'status'=>'failed',
          'message' => 'User Not Found'
        ],404);
      }

  }

}
