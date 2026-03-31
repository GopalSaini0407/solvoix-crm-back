<?php

namespace App\Http\Controllers\Api\v1\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class CustomFieldsController extends Controller
{
    public function saveField (Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'field_name' => 'required|alpha_dash',
            'field_for' => 'required|in:Contacts,Leads',
            'field_type' => 'required|in:Integer,Decimal,String,LargeText,Options,Date,DateTime,List,File',
            'display_text' => 'required|string',
            'field_options' => 'nullable',
            'is_required' => 'required|in:1,0',
            'is_email' => 'required|in:1,0',
            'is_multiple' => 'nullable|in:1,0',
            'placeholder' => 'nullable|string',
            'table_name' => 'nullable',
            'table_column' => 'nullable',
            'field_group' => 'nullable|string',
            'allowed_extensions' => 'nullable|string',
            'file_size' => 'nullable|string',
            'dimensions' => 'nullable|string',
            'file_width' => 'nullable|string',
            'file_height' => 'nullable|string',
            'priority' => 'required|numeric|min:1|max:100',
        ])
            ->stopOnFirstFailure(true);
        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }
        
        try {
                $dataObj = \MyHelper::objFromPost(['field_name','field_type','display_text','field_options','is_required','is_multiple','placeholder','table_name','table_column','field_group','priority','is_email','field_for','allowed_extensions','file_size','dimensions','file_width','file_height']);

                $checkDuplicateEntry = \App\Models\CustomFields::where(['field_name'=>$dataObj->field_name,'field_for'=>$dataObj->field_for])->first();
                
                $pattern = '/^[a-zA-Z_\\x7f-\\xff][a-zA-Z0-9_\\x7f-\\xff]*$/';
                
                if(!preg_match($pattern, $dataObj->field_name) )
                    return response()->json(['message'=>'Field name should not contain Space, Special Characters and start with digits, only (_) is allowed with proper naming'],422);


                if(!blank($checkDuplicateEntry))
                    return response()->json(['message'=>'Field already exists!'],422);

                    $customField = new \App\Models\CustomFields();
                    $customField->field_for = $dataObj->field_for;
                    $customField->field_name = $dataObj->field_name;
                    $customField->field_type = $dataObj->field_type;
                    $customField->display_text = $dataObj->display_text;
                    $customField->field_options = $dataObj->field_options;
                    $customField->is_email = $dataObj->is_email;
                    $customField->is_required = $dataObj->is_required;
                    $customField->is_multiple = $dataObj->is_multiple;
                    $customField->placeholder = $dataObj->placeholder;
                    $customField->table_name = $dataObj->table_name;
                    $customField->table_column = $dataObj->table_column;
                    $customField->field_group = $dataObj->field_group;
                    $customField->priority = $dataObj->priority;
                    $customField->allowed_extensions = $dataObj->allowed_extensions;
                    $customField->file_size = $dataObj->file_size;
                    $customField->dimensions = $dataObj->dimensions;
                    $customField->file_width = $dataObj->file_width;
                    $customField->file_height = $dataObj->file_height;
                    $customField->validation_rule = \MyHelper::createFieldValidationRule($dataObj);
                    $customField->save();

                    \App\Models\CustomFields::where(['field_group'=>$dataObj->field_group,'field_for'=>$dataObj->field_for])->whereRaw(\DB::raw('priority >= '.$dataObj->priority.' AND id <> '.$customField->id))->increment('priority',1);

                    $fieldDataType = $dataObj->field_type == 'LargeText'?'Text':( $dataObj->field_type == 'Decimal'?'DECIMAL(10,2)':( $dataObj->field_type == 'Integer'?'INT(10)':( in_array($dataObj->field_type, ['String','Options','List'])?'VARCHAR(255)':( $dataObj->field_type == 'DateTime'?'DATETIME': ($dataObj->field_type == 'Date'?'DATE':'VARCHAR(255)')) ) ) );

                    
                $tableColumns = Schema::getColumnListing(str_replace(" ","_",strtolower($dataObj->field_for)));
                \DB::statement('ALTER TABLE '.str_replace(" ","_",strtolower($dataObj->field_for)).' ADD COLUMN '.$dataObj->field_name.' '.$fieldDataType.' NULL AFTER '.$tableColumns[count($tableColumns)-3]);

                return response()->json(['message' => 'Success.','data'=>$customField]);


        } catch (\Throwable $th) {
                \Log::error($th);
                return response()->json(['message' => 'Failed to process your request. Please try again later.'], 422);
            }
    }

    public function updateField (Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'id' => 'required|exists:custom_fields',
            'field_name' => 'required|alpha_dash',
            'field_type' => 'required|in:Integer,Decimal,String,LargeText,Options,Date,DateTime,List,File',
            'display_text' => 'required|string',
            'field_options' => 'nullable',
            'is_required' => 'required|in:1,0',
            'is_email' => 'required|in:1,0',
            'is_multiple' => 'nullable|in:1,0',
            'placeholder' => 'nullable|string',
            'table_name' => 'nullable',
            'table_column' => 'nullable',
            'field_group' => 'nullable|string',
            'priority' => 'required|numeric|min:1|max:100',
            'consent' => 'required|in:0,1',
            'change_type' => 'nullable|in:0,1',

        ])
            ->stopOnFirstFailure(true);
        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }
        
        try {
                $dataObj = \MyHelper::objFromPost(['field_name','field_type','display_text','field_options','is_required','is_multiple','placeholder','table_name','table_column','field_group','priority','is_email','field_for','consent','change_type']);

                $checkDuplicateEntry = \App\Models\CustomFields::where(['field_name'=>$dataObj->field_name,'field_for'=>$dataObj->field_for])->whereNotIn('id',[$request->id])->first();
                
                if(!blank($checkDuplicateEntry))
                    return response()->json(['message'=>'Field already exists!'],422);

                $pattern = '/^[a-zA-Z_\\x7f-\\xff][a-zA-Z0-9_\\x7f-\\xff]*$/';
                
                
                if(!preg_match($pattern, $dataObj->field_name) )
                    return response()->json(['message'=>'Field name should not contain Space, Special Characters and start with digits, only (_) is allowed with proper naming'],422);

                $customField = \App\Models\CustomFields::findOrFail($request->id);
                
                    if($dataObj->priority != $customField->priority || $dataObj->field_group != $customField->field_group)
                    {
                        if($dataObj->priority < $customField->priority)
                            \App\Models\CustomFields::where(['field_group'=>$dataObj->field_group,'field_for'=>$customField->field_for])->whereRaw(\DB::raw('priority >= '.$dataObj->priority.' AND priority < '.$customField->priority))->increment('priority',1);
                        else
                            \App\Models\CustomFields::where(['field_group'=>$dataObj->field_group,'field_for'=>$customField->field_for])->whereRaw(\DB::raw('priority >'.$dataObj->priority.' AND priority <= '.$customField->priority))->decrement('priority',1);
                        
                        if($dataObj->field_group != $customField->field_group)
                            \App\Models\CustomFields::where(['field_group'=>$customField->field_group,'field_for'=>$customField->field_for])->whereRaw(\DB::raw('priority >'.$dataObj->priority))->decrement('priority',1);
                    }

                    if($dataObj->consent == 0)
                    {
                        if(in_array($dataObj->field_type,['Decimal','Integer']) && !in_array($customField->field_type,['Decimal','Integer','LargeText','Text','String','Options','List']))
                        return response()->json(['message'=>'success','warning'=>true,'warning_msg'=>'You may loose the data, by changing the type of field. Please confirm if you really want to change it?']);

                        if(in_array($dataObj->field_type,['Date','DateTime']) && !in_array($customField->field_type,['Date','DateTime']))
                        return response()->json(['message'=>'success','warning'=>true,'warning_msg'=>'You may loose the data, by changing the type of field. Please confirm if you really want to change it?']);
                        
                        if(in_array($dataObj->field_type,['LargeText','Text','String','Options','List']) && !in_array($customField->field_type,['LargeText','Text','String','Options','List']))
                        return response()->json(['message'=>'success','warning'=>true,'warning_msg'=>'You may loose the data, by changing the type of field. Please confirm if you really want to change it?']);
                    }

                    if($customField->field_name != $dataObj->field_name || $customField->field_type != $dataObj->field_type)
                    {
                        $fieldDataType = $dataObj->field_type == 'LargeText'?'Text':( $dataObj->field_type == 'Decimal'?'DECIMAL(10,2)':( $dataObj->field_type == 'Integer'?'INT(10)':( in_array($dataObj->field_type, ['String','Options','List'])?'VARCHAR(255)':( $dataObj->field_type == 'DateTime'?'DATETIME': ($dataObj->field_type == 'Date'?'DATE':'VARCHAR(255)')) ) ) );

                        if($dataObj->change_type)
                            \DB::statement('ALTER TABLE '.str_replace(" ","_",strtolower($customField->field_for)).' ADD COLUMN '.$dataObj->field_name.' '.$fieldDataType.' NULL AFTER '.$customField->field_name);
                        else
                            \DB::statement('ALTER TABLE '.str_replace(" ","_",strtolower($customField->field_for)).' CHANGE COLUMN '.$customField->field_name.' '.$dataObj->field_name.' '.$fieldDataType.' NULL');
                    }

                    $customField->field_name = $dataObj->field_name;
                    $customField->field_type = $dataObj->field_type;
                    $customField->display_text = $dataObj->display_text;
                    $customField->field_options = $dataObj->field_options;
                    $customField->is_email = $dataObj->is_email;
                    $customField->is_required = $dataObj->is_required;
                    $customField->is_multiple = $dataObj->is_multiple;
                    $customField->placeholder = $dataObj->placeholder;
                    $customField->table_name = $dataObj->table_name;
                    $customField->table_column = $dataObj->table_column;
                    $customField->field_group = $dataObj->field_group;
                    $customField->priority = $dataObj->priority;
                    $customField->validation_rule = \MyHelper::createFieldValidationRule($dataObj);
                    $customField->save();
                    

                return response()->json(['message' => 'Success.']);

        } catch (\Throwable $th) {
                \Log::error($th);
                return response()->json(['message' => 'Failed to process your request. Please try again later.'], 422);
            }
    }

    public function updateFieldPriority (Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'field_group' => 'nullable|string',
            'priority' => 'required|numeric|min:1|max:100',
        ])
            ->stopOnFirstFailure(true);
        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }
        
        try {
                $dataObj = \MyHelper::objFromPost(['field_group','priority']);

                $customField = \App\Models\CustomFields::findOrFail($request->id);
                if($dataObj->priority != $customField->priority || $dataObj->field_group != $customField->field_group)
                {
                    if($dataObj->priority < $customField->priority)
                        \App\Models\CustomFields::where(['field_group'=>$dataObj->field_group,'field_for'=>$customField->field_for])->whereRaw(\DB::raw('priority >='.$dataObj->priority.' AND priority < '.$customField->priority))->increment('priority',1);
                    else
                        \App\Models\CustomFields::where(['field_group'=>$dataObj->field_group,'field_for'=>$customField->field_for])->whereRaw(\DB::raw('priority >'.$dataObj->priority.' AND priority <= '.$customField->priority))->decrement('priority',1);
                    
                    if($dataObj->field_group != $customField->field_group)
                        \App\Models\CustomFields::where(['field_group'=>$customField->field_group,'field_for'=>$customField->field_for])->whereRaw(\DB::raw('priority >'.$dataObj->priority))->decrement('priority',1);
                }

                
                $customField->field_group = $dataObj->field_group;
                $customField->priority = $dataObj->priority;
                $customField->save();

                return response()->json(['message' => 'Success.']);

        } catch (\Throwable $th) {
                \Log::error($th);
                return response()->json(['message' => 'Failed to process your request. Please try again later.'], 422);
            }
    }
}

