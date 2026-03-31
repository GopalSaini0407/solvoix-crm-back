<?php

namespace App\Http\Controllers\Api\v1\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function postRegisterUser (Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|confirmed'
        ])
            ->stopOnFirstFailure(true);
        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }
        

        try {
                \DB::beginTransaction();

                $user = new \App\Models\User();
                $user->name = $request->name;
                $user->email = strtolower($request->email);
                $user->password = Hash::make($request->password);

                $user->save();

                \DB::commit();
                return response()->json(['message' => 'Your request processed successfully.']);

            } catch (\Throwable $th) {
                \DB::rollBack();
                \Log::error($th);
                return response()->json(['message' => 'Failed to process your request. Please try again later.'], 422);
            }
    }

    
    public function validateUser(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'email' => 'required|email|exists:users',
            'password'=> 'required',
        ])
        ->stopOnFirstFailure(true);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }

        try{
                $credentials = request(['email', 'password']);

                if (! $token = auth('api')->attempt($credentials)) {
                    return response()->json(['error' => 'Unauthorized'], 401);
                }

                return response()->json([
                    'access_token' => $token,
                    'token_type' => 'bearer',
                    'expires_in' => auth('api')->factory()->getTTL() * 60
                ]);

        } catch(\Throwable $th)
        {
            \Log::error($th);
            return response()->json(['message'=>'Oops something went wrong'],422);
        }

    }
    
    public function getUserProfile(Request $request)
    {
        return response()->json(['message'=>'success','data'=>auth('api')->user()]);
    }
    
    public function postUserProfile(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email|unique:users,email,'.auth('api')->user()->id,
        ])
            ->stopOnFirstFailure(true);
        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }

        try {
                \DB::beginTransaction();

                $user = \App\Models\User::find(auth('api')->user()->id);
                $user->name = $request->name;
                $user->email = strtolower($request->email);

                $user->save();

                \DB::commit();
                return response()->json(['message' => 'Your request processed successfully.']);

            } catch (\Throwable $th) {
                \DB::rollBack();
                \Log::error($th);
                return response()->json(['message' => 'Failed to process your request. Please try again later.'], 422);
            }

    }


    public function logoutUser(Request $request)
    {
        auth('api')->logout();

        return response()->json(['message' => 'Successfully logged out']);
    }

    public function refresh()
    {
        $token = auth('api')->refresh();

        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60
        ]);
    }
}