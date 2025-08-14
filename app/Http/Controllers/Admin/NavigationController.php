<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NavigationController extends Controller
{
    public function getIndex()
    {
        return view('admin.navigation.index');
    }
    
    public function listings()
    {
        $navigation = \App\Models\Navigations::select('*')
                        ->whereNull('parent_id')->orderBy('priority');
        $action_status = [0=>"Inactive",1=>"Active"];
        $action_array = [0=>"No",1=>"Yes"];
        return \DataTables::of($navigation)
            ->editColumn('parent_id', function ($query) {
                return $query->parent_id ? 'yes' : 'no';
            })
            ->editColumn('status', function ($query) use ($action_status)  {
                return $action_status[$query->status];
            })
            ->editColumn('show_in_menu', function ($query) use ($action_array)  {
                return $action_array[$query->show_in_menu];
            })
            ->editColumn('show_in_permission', function ($query) use ($action_array)  {
                return $action_array[$query->show_in_permission];
            })
            ->make();
    }
    
    public function getCreate()
    {
        $navigations = \App\Models\Navigations::whereNull('parent_id')->where(['status' => 1])->get();
        return view('admin.navigation.create', ['navigations' => $navigations]);
    }
    
    public function postCreate(Request $request)
    {
        
        $validator = \Validator::make($request->all(), [
            'navigation_name' => 'required',
            'action_path' => 'required',
            'navigation_priority' => 'required|numeric',
            'navigation_status' => 'required',
        ])
        ->stopOnFirstFailure(true);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }

        try {
            $dataObj = \MyHelper::objFromPost(['navigation_name', 'action_path', 'navigation_icon', 'navigation_priority', 'parent_navigation', 'navigation_status', 'show_in_menu', 'show_in_permission']);
            \DB::beginTransaction();
            $navigations = new \App\Models\Navigations();
            $navigations->name = $dataObj->navigation_name;
            $navigations->action_path = $dataObj->action_path;
            $navigations->icon = $dataObj->navigation_icon;
            $navigations->priority = $dataObj->navigation_priority;
            $navigations->parent_id = $dataObj->parent_navigation ? $dataObj->parent_navigation : NULL;
            $navigations->status = $dataObj->navigation_status;//0.Inactive, 1.Active
            $navigations->show_in_menu = $dataObj->show_in_menu;//0.No, 1.Yes
            $navigations->show_in_permission = $dataObj->show_in_permission;//0.No, 1.Yes
            $navigations->save();
            \DB::commit();
            \MyHelper::navigationMenuListing();
            return response()->json(['message'=>'Navigation Created'],200);
        } catch (\Throwable $th) {
            \DB::rollBack();
            return response()->json(['message'=>$th], 422);
        }
    }
    
    public function getUpdate(Request $request)
    {
        $navigation = \App\Models\Navigations::findOrFail($request->id);
        $navigations = \App\Models\Navigations::where(function($where) use ($navigation) {
            $where->whereNull('parent_id')->orWhere(['id' => $navigation->parent_id]);
        })
        ->where(['status' => 1])
        ->get();
        return view('admin.navigation.update', [
            'navigation' => $navigation,
            'navigations' => $navigations,
        ])->render();
    }
    
    public function delete(Request $request)
    {
        $navigation = \App\Models\Navigations::findOrFail($request->id);
        $navigation->delete();
        \MyHelper::navigationMenuListing();
        return response()->json(['message'=>'Navigation Deleted'],200);
    }
    
    public function postUpdate(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'navigation_name' => 'required',
            'action_path' => 'required',
            'navigation_priority' => 'required|numeric',
            'navigation_status' => 'required',
        ])
        ->stopOnFirstFailure(true);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }
        
        try {
            
            $dataObj = \MyHelper::objFromPost(['navigation_name', 'action_path', 'navigation_icon', 'navigation_priority', 'parent_navigation', 'navigation_status', 'show_in_menu', 'show_in_permission']);
            \DB::beginTransaction();
            $navigations = \App\Models\Navigations::find($request->id);
            $navigations->name = $dataObj->navigation_name;
            $navigations->action_path = $dataObj->action_path;
            $navigations->icon = $dataObj->navigation_icon;
            $navigations->priority = $dataObj->navigation_priority;
            $navigations->parent_id = $dataObj->parent_navigation ? $dataObj->parent_navigation : NULL;
            $navigations->status = $dataObj->navigation_status;//0.Inactive, 1.Active
            $navigations->show_in_menu = $dataObj->show_in_menu;//0.No, 1.Yes
            $navigations->show_in_permission = $dataObj->show_in_permission;//0.No, 1.Yes
            $navigations->save();
            \DB::commit();
            \MyHelper::navigationMenuListing();
            return response()->json(['message'=>'Navigation Updated'],200);
        } catch (\Illuminate\Database\QueryException $e) {
            \DB::rollBack();
            return response()->json(['message'=>$e->errorInfo[2]], 422);
        }
    }
}
