<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    //
    public function __construct()
    {

        if(\Auth::guard('admin')->check())
            return redirect()->route('admin.dashboard');

    }

    public function index(){
        return view('admin.login');
    }

    public function postLogin(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'email' => 'required|email|exists:admins',
            'password'=> 'required',
        ])
        ->stopOnFirstFailure(true);
        
        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }

        $dataObj = \MyHelper::objFromPost(['email','password','remember_me']);

        $remember = !blank($dataObj->remember_me)?1:0;

        $credentials = $request->only('email', 'password');

        if (!\Auth::guard('admin')->attempt($credentials, $remember)) {
            return response()->json(['message' => 'The combination of username & password is not registered with us.'], 422);
        }

        $admin = \Auth::guard('admin')->user();

        if ($admin->is_blocked == 1) {
            \Auth::logout();
            return response()->json(['message' => 'Your account status is inactive, Kindly contact to Administrator.'], 422);
        }

        return response()->json([
            'message' => 'Redirecting..',
            'redirect_url' => route("admin.dashboard"),
        ]);

    }

    public function getForgotPassword(){
        return view('admin.forgot-password');
    }

    public function postForgotPassword(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'email' => "required|exists:admins",
        ])->stopOnFirstFailure(true);
        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }
        $dataObj = \MyHelper::objFromPost(['email']);

        try {
            $user = \App\Models\Admin::whereEmail($dataObj->email)->first();
            if (blank($user)) {
                return response()->json(['message' => 'This email is not registered with us.'], 422);
            } elseif ($user->status != 1) {
                return response()->json(['message' => 'Your account status is inactive, Kindly contact to Administrator.'], 422);
            }

            if (blank($user->hash_token)) {
                $user->hash_token = \MyHelper::generateRandomString(50);
                $user->save();
            }

            // Try to send email
            $dataArr = [
                'name' => $user->name,
                'link' => route('admin.recover.password.index', [$user->hash_token])
            ];
            \App\Helpers\MailHelper::send($user->email, $dataArr, \App\Mail\ForgotPasswordMail::class);

            return response()->json(['message' => 'We have send an email to your registered email id. Please check it.']);
        } catch (\Throwable $th) {
            \Log::error($th);
            return response()->json(['message' => 'Failed to process your request. Please try again later.'], 422);
        }
    }

    public function getResetPassword(Request $request)
    {
        $user = \App\Models\Admin::whereHashToken($request->token)->first();
        if (blank($user)) {
            exit('This link has expired.');
        }

        return view('admin.recover-password', compact('user'));
    }

    public function postResetPassword(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'hash_token' => 'required|exists:admins',
            'password' => 'required|confirmed|min:6',
        ])->stopOnFirstFailure(true);
        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }

        try {
            $dataObj = \MyHelper::objFromPost(['hash_token', 'password']);

            $user = \App\Models\Admin::whereHashToken($dataObj->hash_token)->first();
            if ($user) {
                $user->password = bcrypt($dataObj->password);
                $user->hash_token = null;
                $user->save();
            }

            return response()->json(['message' => 'You have successfully changed your password.']);
        } catch (\Throwable $th) {
            \Log::error($th);
            return response()->json(['message' => 'Failed to process your request. Please try again later.'], 422);
        }
    }
}
