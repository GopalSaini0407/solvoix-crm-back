<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function getIndex()
    {
        $roles = \App\Models\Roles::all();
        return view('admin.admin.index', compact(['roles']));
    }
    
    public function listings(Request $request)
    {
        $admin = \App\Models\Admin::select([
            'admins.id', 'admins.name', 'admins.mobile', 'admins.email', 'admins.status', 'admins.created_at', 'admins.role_id'
        ]);
        return \DataTables::of($admin)->make();
    }
    
    public function buildAdminPattern(Request $request)
    {
        $account_code = \MyHelper::buildAdminPattern($request->state_id, $request->account_access_id);
        return \MyHelper::success_message('success', 200, [
            'account_code' => $account_code,
        ]);
    }
    
    public function getCreate()
    {
        $roles = \App\Models\Roles::all();
        return view('admin.admin.create', compact(['roles']));
    }
    
    public function postCreate(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'nullable|email',
            'mobile' => 'nullable|numeric|digits_between:5,15',
            'role' => 'required|exists:roles,id',
            'password' => 'required',
            'status' => 'required',
            'profile_image' => 'nullable|' . config('app.allowed_mimes'),
        ])
        ->stopOnFirstFailure(true);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }

        try {
            $dataArr = \MyHelper::objFromPost(['name', 'email', 'password', 'status', 'profile_image', 'mobile','role']);
            \DB::beginTransaction();
            $admins = new \App\Models\Admin();
            $admins->name = $dataArr->name;
            $admins->mobile = $dataArr->mobile;
            $admins->role_id = $dataArr->role;
            $admins->email = $dataArr->email;
            $admins->password = \Hash::make($dataArr->password);
            $admins->status = $dataArr->status; //0.Inactive, 1.Active, 2.Block
            if ($request->hasFile('profile_image')) {
                $filename = \MyHelper::uploadFile('profile_image',"profile-images");
                if ($filename) {
                    $admins->profile_image = $filename;
                } else {
                    \DB::rollBack();
                    return response()->json(['message'=>"Error while uploading the profile image."],422);
                }
            }
            $admins->save();
            \DB::commit();
            return response()->json(['message'=>"User Account has been created!"],200);
        } catch (\Throwable $th) {
            \DB::rollBack();
            \Log::error($th);
            return response()->json(['message'=>"Something went wrong! Please try later."],200);
        }
    }
    
    public function getUpdate(Request $request)
    {
        $admin = \App\Models\Admin::findOrFail($request->id);
        $admin->profile_image = $admin->profile_image ? \MyHelper::build_file_link($admin->profile_image, 'admin') : '';
        $roles = \App\Models\Roles::all();
        return view('admin.admin.update', compact(['admin', 'roles']));
    }
    
    public function delete(Request $request)
    {
        $admin = \App\Models\Admin::findOrFail($request->id);
        $admin->delete();
        return response()->json(['message'=>"User Account has been deleted!"],200);
    }
    
    public function view(Request $request)
    {
        $admin = \App\Models\Admin::select([
            'admins.*', 'roles.name as role_name',
        ])
            ->leftJoin("roles", 'roles.id', '=', 'admins.role_id')
            ->where(['admins.id' => $request->id])
            ->first();
        if (!$admin) {
            return redirect()->route('admin.admin.index')->with(['fail' => __('validation.no_record_found')]);
        }
        $admin->profile_image = $admin->profile_image ? \MyHelper::build_file_link($admin->profile_image, 'admin') : '';
        // dd($admin->toArray());
        return view('admin.admin.view', compact(['admin']));
    }
    
    public function postUpdate(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'nullable|email',
            'mobile' => 'nullable|numeric|digits_between:5,15',
            'role' => 'required|exists:roles,id',
            'status' => 'required',
            'profile_image' => 'nullable|' . config('app.allowed_mimes'),
        ])
        ->stopOnFirstFailure(true);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }

        try {
            \DB::beginTransaction();
            $dataArr = \MyHelper::objFromPost(['name', 'email', 'role', 'profile_image', 'mobile','status']);
            $admins = \App\Models\Admin::find($request->id);
            $admins->role_id = $dataArr->role;
            $admins->name = $dataArr->name;
            $admins->mobile = $dataArr->mobile;
            $admins->email = $dataArr->email;
            $admins->status = $dataArr->status; //0.Inactive, 1.Active, 2.Block
            if ($request->hasFile('profile_image')) {
                $filename = \MyHelper::uploadFile('profile_image',"profile-images");
                if ($filename) {
                    $admins->profile_image = $filename;
                } else {
                    \DB::rollBack();
                    return response()->json(['message'=>"Error while uploading the profile image."],422);
                }
            }
            $admins->save();
            \DB::commit();
            return response()->json(['message'=>"User account details updated."],200);
        } catch (\Throwable $th) {
            \DB::rollBack();
            \Log::error($th);
            return response()->json(['message'=>"Something went wrong! Please try later."],422);
        }
    }
    
    public function getUpdateProfile(Request $request)
    {
        $admin = \App\Models\Admin::findOrFail($request->id);
        $admin->profile_image = $admin->profile_image ? \MyHelper::build_file_link($admin->profile_image, 'admin') : '';
        return view('admin.admin.update-profile', compact(['admin']));
    }
    
    public function postUpdateProfile(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'nullable|email',
        ])
        ->stopOnFirstFailure(true);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }
        
        try {
            $dataArr = \MyHelper::objFromPost(['name', 'email', 'profile_image']);
            \DB::beginTransaction();
            $admins = \App\Models\Admin::find($request->id);
            $admins->name = $dataArr->name;
            $admins->email = $dataArr->email;
            if ($request->hasFile('profile_image')) {
                $filename = \MyHelper::uploadFile('profile_image',"profile-images");
                if ($filename) {
                    $admins->profile_image = $filename;
                } else {
                    \DB::rollBack();
                    return response()->json(['message'=>"Error while uploading the profile image."],422);
                }
            }
            $admins->save();
            \DB::commit();
            return response()->json(['message'=>"User account details updated."],200);
        } catch (\Throwable $th) {
            \DB::rollBack();
            \Log::error($th);
            return response()->json(['message'=>"Something went wrong! Please try later."],422);
        }
    }
    
    public function getChangePassword(Request $request)
    {
        $admin = \App\Models\Admin::findOrFail($request->id);
        return view('admin.admin.change-password', compact(['admin']));
    }
    
    public function postChangePassword(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'password' => 'required|min:5|confirmed',
        ])
        ->stopOnFirstFailure(true);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }
        
        try {
            \DB::beginTransaction();
            $dataArr = \MyHelper::objFromPost(['password']);
            $admins = \App\Models\Admin::find($request->id);
            $admins->password = \Hash::make($dataArr->password);
            $admins->save();
            \DB::commit();
            return response()->json(['message'=>"Password updated for the User"],200);
        } catch (\Throwable $th) {
            \DB::rollBack();
            \Log::error($th);
            return response()->json(['message'=>"Something went wrong! Please try later."],422);
        }
    }
    
    public function getPermission(Request $request)
    {
        $admin = \App\Models\Admin::findOrFail($request->id);
        $navigations = \MyHelper::getGroupNavigation(true);
        $adminPermissions = \MyHelper::getAdminPermission($request->id);
        return view('admin.admin.permission', [
            'admin' => $admin,
            'navigations' => $navigations,
            'adminPermissions' => $adminPermissions,
        ]);
    }
    
    public function postPermission(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'navigation_id' => 'required|array',
        ])
        ->stopOnFirstFailure(true);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }
        try {
            \DB::beginTransaction();
            $dataArr = \MyHelper::objFromPost(['navigation_id']);
            \DB::table('admin_permissions')->where(['admin_id' => $request->id])->delete();
            if (count($dataArr->navigation_id)) {
                foreach ($dataArr->navigation_id as $navigation_id) {
                    $adminPermissions = new \App\Models\AdminPermissions();
                    $adminPermissions->admin_id = $request->id;
                    $adminPermissions->navigation_id = $navigation_id;
                    $adminPermissions->save();
                }
            }
            \DB::commit();
            return response()->json(['message'=>"Permission updated for the User"],200);
        } catch (\Throwable $th) {
            \DB::rollBack();
            \Log::error($th);
            return response()->json(['message'=>"Something went wrong! Please try later."],422);
        }
    }
}
