<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Auth\ForgotPasswordRequest;
use App\Http\Requests\Api\Auth\LoginRequest;
use App\Http\Requests\Api\Auth\RegisterRequest;
use App\Http\Requests\Api\Auth\ResendEmailVerificationTokenRequest;
use App\Http\Requests\Api\Auth\ResetPasswordRequest;
use App\Http\Requests\Api\Auth\VerifyEmailRequest;
use App\Http\Requests\Api\Auth\VerifyOtpRequest;
use App\Models\Role;
use App\Models\User;
use App\Services\EmailVerificationService;
use App\Services\PasswordService;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;


class AuthController extends Controller
{
    public function __construct(private EmailVerificationService $emailService,
    private PasswordService $passwordService
    ){}


    public function login(LoginRequest $request)
    {

        $field = str_contains($request->login, '@') ? 'email' : 'phone_number';
        $validated = $request->validated();

        $user = User::where($field, $validated['login'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Invalid credentials.',
            ], 401);
        }

        if (!$user->isVerified()) {
            return response()->json([
                'status' => 'failed',
                'message' => 'You need to verify your account first.',
            ], 403);
        }

        $token = auth()->login($user);
        if($token){
            return $this->respondWithToken($token);
        }
        return response()->json([
            'status' => 'failed',
            'message' => 'something went wrong when creating the token'
        ],500);
    }

     public function register(RegisterRequest $request)
    {
        $data = $request->validated();
        $data['role_id'] =Role::where('name', 'user')->value('id');
        $user = User::create($data);
        if($user){
            $this->emailService->sendVerificationCode($user);
        return response()->json([
            'status' => 'success',
            'message' => 'user registered successfully , we sent you verification otp to your email please verify your email to use our application'
        ],200);
        }
        return response()->json([
            'status' => 'failed',
            'message' => 'An error occured while trying to create a new user'
        ],500);
    }

    /**
     * Verify User Email
     */
    public function verifyUserEmail(VerifyEmailRequest $request)
    {
        return $this->emailService->verifyEmail($request->validated('email'),$request->validated('token'));
    }

    public function resendEmailVerificationOtp(ResendEmailVerificationTokenRequest $request)
    {
        return $this->emailService->resendCode($request->validated('email'));
    }

    public function forgotPassword(ForgotPasswordRequest $request)
    {
        return $this->passwordService->forgotPassword($request->validated('email'));
    }


    public function verifyOtp(VerifyOtpRequest $request)
    {

        $validated = $request->validated();
        return $this->passwordService->verifyOtp($validated['email'],$validated['token']);

    }

    public function resetPassword(ResetPasswordRequest $request)
    {
        $validated = $request->validated();
        return $this->passwordService->resetPassword($validated['email'],$validated['password']);
    }

    /**
     * Log the user out (Invalidate the token).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout()
    {
        auth()->logout();

        return response()->json(['message' => 'Successfully logged out']);
    }

    /**
     * Refresh a token.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function refresh()
    {
        $payload = auth('api')->checkOrFail() ? auth('api')->payload()
                : JWTAuth::manager()->setRefreshFlow()->decode(JWTAuth::getToken());
        $user = User::find($payload->get('sub'));

        if (!$user || $payload->get('tv') !== $user->token_version) {
            return response()->json(['message' => 'Session revoked'], 401);
        }

        return response()->json(['access_token' => auth('api')->refresh()]);
    }

    /**
     * Get the token array structure.
     *
     * @param  string $token
     *
     * @return \Illuminate\Http\JsonResponse
     */
    protected function respondWithToken($token)
    {
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth()->factory()->getTTL() * 60
        ]);
    }
}
