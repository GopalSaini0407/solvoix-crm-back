<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StateController extends Controller
{
    public function getIndex()
    {
        return view('admin.state.index');
    }
    
    public function listings()
    {
        $state = \App\Models\States::select([
            'id', 'state_name'
        ]);
        return \DataTables::of($state)->make();
    }
    
    public function getCreate()
    {
        return view('admin.state.create');
    }
    
    public function postCreate(Request $request)
    {
        $dataArr = \MyHelpers::arrayFromPost(['state_name']);
        $this->validate($request, [
            'state_name' => 'required|unique:states',
        ]);
        try {
            \DB::beginTransaction();
            $state = new \App\Models\States();
            $state->state_name = $dataArr->state_name;
            $state->save();
            \DB::commit();
            return \MyHelpers::success_message('state_created');
        } catch (\Illuminate\Database\QueryException $e) {
            \DB::rollBack();
            \MyHelpers::error_message($e->errorInfo[2], true);
        }
    }
    
    public function getUpdate(Request $request)
    {
        $state = \App\Models\States::findOrFail($request->id);
        return view('admin.state.update', [
            'state' => $state
        ]);
    }
    
    public function delete(Request $request)
    {
        $state = \App\Models\States::findOrFail($request->id);
        $state->delete();
        return \MyHelpers::success_message('state_deleted');
    }
    
    public function postUpdate(Request $request)
    {
        $dataArr = \MyHelpers::arrayFromPost(['state_name']);
        $this->validate($request, [
            'state_name' => 'required|unique:states,state_name,' . $request->id,
        ]);
        try {
            \DB::beginTransaction();
            $state = \App\Models\States::find($request->id);
            $state->state_name = $dataArr->state_name;
            $state->save();
            \DB::commit();
            return \MyHelpers::success_message('state_updated');
        } catch (\Illuminate\Database\QueryException $e) {
            \DB::rollBack();
            \MyHelpers::error_message($e->errorInfo[2], true);
        }
    }
    
    public function downloadSample()
    {
        return response()->download(str_replace("/local/public", "", public_path() . "/sample/state-sample.xlsx"));
    }
    
    public function getImportExcel()
    {
        return view('admin.state.import-excel');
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
            \Excel::import(new \App\Models\States, request()->file('import_excel'));
            \DB::commit();
            return \MyHelpers::success_message('file_imported');
        } catch (\Illuminate\Database\QueryException $e) {
            \DB::rollBack();
            \MyHelpers::error_message($e->errorInfo[2], true);
        }
    }
}
