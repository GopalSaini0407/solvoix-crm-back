<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function getIndex(Request $request)
    {
        $admin = auth('admin')->user();
        $admin->role = \App\Models\Roles::whereId($admin->role_id)->value('name');

        return view('admin.profile.index', compact('admin'));
    }

    public function postUpdate(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'profile_image' => 'nullable|mimes:jpeg,png,bmp,jpg|max:4096',
            'name' => 'required',
            'email' => 'nullable|email|unique:admins,email,' . auth('admin')->id(),
            'mobile' => 'required|digits:10',
        ]);
        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }
        $dataObj = \MyHelper::objFromPost(['name', 'email', 'mobile']);

        try {
            $user = auth('admin')->user();
            $user->name = $dataObj->name;
            $user->mobile = $dataObj->mobile;

            if ($dataObj->email) {
                $user->email = strtolower($dataObj->email);
            }

            if ($user->profile_image && $request->is_file_removed == 1) {
                unlink(public_path("uploads/profile-images/{$user->profile_image}"));
                $user->profile_image = null;
            }
            if ($request->profile_image) {
                $user->profile_image = \MyHelper::uploadFile('profile_image',"profile-images");
            }
            $user->save();

            return response()->json(['message' => 'Your request processed successfully.']);
        } catch (\Throwable $th) {
            \Log::error($th);
            return response()->json(['message' => 'Failed to process your request. Please try again later.'], 422);
        }
    }

    public function getChangePassword(Request $request)
    {
        return view('admin.profile.change-password');
    }

    public function postChangePassword(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'current_password' => 'required',
            'password' => 'required|min:6|confirmed',
        ]);
        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }
        $dataObj = \MyHelper::objFromPost(['current_password', 'password']);

        try {
            $user = auth('admin')->user();

            if (!\Hash::check($dataObj->current_password, $user->password)) {
                return response()->json(['message' => 'Please enter valid current password.'], 422);
            } elseif (\Hash::check($dataObj->password, $user->password)) {
                return response()->json(['message' => 'Current password and new password can not be same.'], 422);
            }

            $user->password = bcrypt($dataObj->password);
            $user->save();

            return response()->json(['message' => 'Your request processed successfully.']);
        } catch (\Throwable $th) {
            \Log::error($th);
            return response()->json(['message' => 'Failed to process your request. Please try again later.'], 422);
        }
    }

    public function getLogout(Request $request)
    {
        auth('admin')->logout();
        return redirect()->route('admin.login.index');
    }
}
