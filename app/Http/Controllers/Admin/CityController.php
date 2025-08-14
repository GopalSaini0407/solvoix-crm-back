<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CityController extends Controller
{
    public function getIndex()
    {
        return view('admin.city.index');
    }
    
    public function listings()
    {
        $city = \App\Models\Cities::select([
            'cities.id', 'cities.city_name','cities.created_at', 'states.state_name'
        ])
        ->leftJoin('states', 'states.id', '=', 'cities.state_id');
        return \DataTables::of($city)
        ->make();
    }
    
    public function getCreate()
    {
        $states = \App\Models\States::all();
        return view('admin.city.create', compact(['states']));
    }
    
    public function postCreate(Request $request)
    {
        $dataArr = \MyHelpers::arrayFromPost(['city_name', 'state_id']);
        $this->validate($request, [
            'city_name' => 'required',
            'state_id' => 'required',
        ]);
        try {
            \DB::beginTransaction();
            $cities = \App\Models\Cities::where([
                'state_id' => $dataArr->state_id,
                'city_name' => $dataArr->city_name
            ])->first();
            if(!$cities) {
                $city = new \App\Models\Cities();
                $city->state_id = $dataArr->state_id;
                $city->city_name = $dataArr->city_name;
                $city->save();
            }
            \DB::commit();
            return \MyHelpers::success_message('city_created');
        } catch (\Illuminate\Database\QueryException $e) {
            \DB::rollBack();
            \MyHelpers::error_message($e->errorInfo[2], true);
        }
    }
    
    public function getUpdate(Request $request)
    {
        $states = \App\Models\States::all();
        $city = \App\Models\Cities::findOrFail($request->id);
        return view('admin.city.update', compact(['states', 'city']));
    }
    
    public function delete(Request $request)
    {
        $city = \App\Models\Cities::findOrFail($request->id);
        $city->delete();
        return \MyHelpers::success_message('city_deleted');
    }
    
    public function getCities(Request $request)
    {
        $city = \App\Models\Cities::select([
            'id', 'city_name'
        ])
        ->where([
            'state_id' => $request->state_id
        ])->get();
        return \MyHelpers::success_message('success', 200, $city);
    }
    
    public function postUpdate(Request $request)
    {
        $dataArr = \MyHelpers::arrayFromPost(['city_name', 'state_id']);
        $this->validate($request, [
            'city_name' => 'required',
            'state_id' => 'required',
        ]);
        try {
            \DB::beginTransaction();
            $city = \App\Models\Cities::find($request->id);
            $city->state_id = $dataArr->state_id;
            $city->city_name = $dataArr->city_name;
            $city->save();
            \DB::commit();
            return \MyHelpers::success_message('city_updated');
        } catch (\Illuminate\Database\QueryException $e) {
            \DB::rollBack();
            \MyHelpers::error_message($e->errorInfo[2], true);
        }
    }
    
    public function downloadSample()
    {
        return response()->download(str_replace("/local/public", "", public_path() . "/sample/city-sample.xlsx"));
    }
    
    public function getImportExcel()
    {
        return view('admin.city.import-excel');
    }
    
    public function postImportExcel(Request $request)
    {
        $dataArr = \MyHelpers::arrayFromPost(['import_excel']);
        $this->validate($request, [
            'import_excel' => 'required',
        ]);
        try {
            if (!in_array($request->import_excel->getClientOriginalExtension(), explode(",", config("app.allowed_excel_mimes")))) {
                \MyHelpers::error_message('invalid_file_format');
            }
            \DB::beginTransaction();
            \Excel::import(new \App\Models\Cities, request()->file('import_excel'));
            \DB::commit();
            return \MyHelpers::success_message('file_imported');
        } catch (\Illuminate\Database\QueryException $e) {
            \DB::rollBack();
            \MyHelpers::error_message($e->errorInfo[2], true);
        }
    }
}
