<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function getIndex()
    {
        return view('admin.role.index');
    }
    
    public function listings()
    {
        $role = \App\Models\Roles::select('*');
        $roleArr = ['In-Active','Active'];
        return \DataTables::of($role)
            ->editColumn('status', function ($query) use($roleArr) {
                return $roleArr[$query->status];
            })
            ->make();
    }
    
    public function getCreate()
    {
        return view('admin.role.create');
    }
    
    public function postCreate(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'name' => 'required|unique:roles,name',
            'status' => 'required',
        ])
        ->stopOnFirstFailure(true);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }

        try {
            $dataObj = \MyHelper::objFromPost(['name', 'status']);
            \DB::beginTransaction();
            $roles = new \App\Models\Roles();
            $roles->name = $dataObj->name;
            $roles->status = $dataObj->status;
            $roles->save();
            \DB::commit();
            return response()->json(['message' => 'Role has been created! Now set the permission for this role.'], 200);
        } catch (\Throwable $th) {
            \DB::rollBack();
            \Log::error($th);
            return response()->json(['message' => 'Something went wrong! Try Later.'], 422);
        }
    }
    
    public function getUpdate(Request $request)
    {
        $roles = \App\Models\Roles::findOrFail($request->id);
        return view('admin.role.update', compact('roles'));
    }
    
    public function postUpdate(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'name' => 'required|unique:roles,name',
            'status' => 'required',
        ])
        ->stopOnFirstFailure(true);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }
        try {
            $dataObj = \MyHelper::objFromPost(['name', 'status']);
            \DB::beginTransaction();
            $roles = \App\Models\Roles::find($request->id);
            $roles->name = $dataObj->name;
            $roles->status = $dataObj->status;
            $roles->save();
            \DB::commit();
            return response()->json(['message' => 'Role Updated.'], 200);
        } catch (\Throwable $th) {
            \DB::rollBack();
            \Log::error($th);
            return response()->json(['message' => 'Something went wrong! Try Later.'], 422);
        }
    }
    
    public function delete(Request $request)
    {
        $role = \App\Models\Roles::findOrFail($request->id);
        $role->delete();
        return response()->json(['message' => 'Role Deleted Successfully.'], 200);
    }
    
    public function getPermission(Request $request)
    {
        $navigations = \MyHelper::getGroupNavigation(true);
        $rolePermissions = \MyHelper::getRolePermission($request->id);
        return view('admin.role.permission', [
            'navigations' => $navigations,
            'rolePermissions' => $rolePermissions,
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
            $dataObj = \MyHelper::objFromPost(['navigation_id']);
            \DB::beginTransaction();
            \DB::table('role_permissions')->where(['role_id' => $request->id])->delete();
            if (count($dataObj->navigation_id)) {
                foreach ($dataObj->navigation_id as $navigation_id) {
                    $rolePermissions = new \App\Models\RolePermissions();
                    $rolePermissions->role_id = $request->id;
                    $rolePermissions->navigation_id = $navigation_id;
                    $rolePermissions->save();
                }
            }
            \DB::commit();
            return response()->json(['message' => 'Persmission updated for the role.'], 200);
        } catch (\Throwable $th) {
            \DB::rollBack();
            \Log::error($th);
            return response()->json(['message' => 'Something went wrong! Try Later.'], 422);
        }
    }
}
