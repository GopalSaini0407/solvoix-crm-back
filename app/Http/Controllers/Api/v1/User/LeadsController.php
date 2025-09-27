<?php

namespace App\Http\Controllers\Api\v1\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class LeadsController extends Controller
{
    public function getLeadStages (Request $request)
    {
        try{
                return response()->json(['message' => 'Your request processed successfully.','data'=>\App\Models\LeadStages::where('is_active',1)->orderBy('priority')->get()]);

        } catch (\Throwable $th) {
                \Log::error($th);
                return response()->json(['message' => 'Failed to process your request. Please try again later.'], 422);
            }
    }

    public function postAddLeadStage (Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'stage_name' => 'required|string|unique:lead_stages',
            'priority' => 'required|numeric|min:1',
            'is_default' => 'nullable|numeric',
            'color_code' => 'required|string',
        ])
            ->stopOnFirstFailure(true);
        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }

        try{

            $dataObj = \MyHelper::objFromPost(['stage_name','priority','is_default','color_code']);

            $leadStage = new \App\Models\LeadStages();
            $leadStage->stage_name = $dataObj->stage_name;
            $leadStage->priority = $dataObj->priority;
            $leadStage->is_default = $dataObj->is_default;
            $leadStage->color_code = $dataObj->color_code;
            $leadStage->save();

            return response()->json(['message' => 'Success']);


        } catch (\Throwable $th) {
                \Log::error($th);
                return response()->json(['message' => 'Failed to process your request. Please try again later.'], 422);
        }
    }
    
    public function postUpdateLeadStage (Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'stage_name' => 'required|string|unique:lead_stages,id,'.$request->id,
            'priority' => 'required|numeric|min:1',
            'is_default' => 'nullable|numeric',
            'color_code' => 'required|string',
        ])
            ->stopOnFirstFailure(true);
        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }

        try{

            $dataObj = \MyHelper::objFromPost(['stage_name','priority','is_default','color_code']);

            $leadStage = \App\Models\LeadStages::findOrFail($request->id);
            $leadStage->stage_name = $dataObj->stage_name;
            $leadStage->priority = $dataObj->priority;
            $leadStage->is_default = $dataObj->is_default;
            $leadStage->color_code = $dataObj->color_code;
            $leadStage->save();

            return response()->json(['message' => 'Success']);


        } catch (\Throwable $th) {
                \Log::error($th);
                return response()->json(['message' => 'Failed to process your request. Please try again later.'], 422);
        }
    }

    public function postUpdateLeadStagePriority (Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'priority' => 'required|numeric|min:1',
        ])
            ->stopOnFirstFailure(true);
        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }

        try{

            $dataObj = \MyHelper::objFromPost(['priority']);

            $leadStage = \App\Models\LeadStages::findOrFail($request->id);

            if($dataObj->priority < $leadStage->priority)
                \App\Models\LeadStages::whereRaw(\DB::raw('priority >= '.$dataObj->priority.' AND priority < '.$leadStage->priority))->increment('priority',1);
            else
                \App\Models\LeadStages::whereRaw(\DB::raw('priority >'.$dataObj->priority.' AND priority <= '.$leadStage->priority))->decrement('priority',1);

            $leadStage->priority = $dataObj->priority;
            $leadStage->save();

            return response()->json(['message' => 'Success']);


        } catch (\Throwable $th) {
                \Log::error($th);
                return response()->json(['message' => 'Failed to process your request. Please try again later.'], 422);
        }
    }

    public function getLeads (Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'page' => 'required|numeric|min:1',
            'name' => 'nullable',
            'email' => 'nullable',
            'mobile' => 'nullable',
            'lead_stage'=>'nullable',
            'start_date' => 'nullable|date|date_format:Y-m-d',
            'end_date' => 'nullable|date|date_format:Y-m-d',
        ])
            ->stopOnFirstFailure(true);
        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }
        
        try {
                $fields = \App\Models\ContactFields::select('field_name')->get()->pluck('field_name')->toArray();

                $fields = array_merge(['name','email','mobile'],$fields);

                $contacts = \App\Models\Contacts::select($fields)->orderBy('name');

                if(!blank($request->name))
                    $contacts->whereLike('name',$request->name.'%');

                if(!blank($request->email))
                    $contacts->whereLike('email','%'.$request->email.'%');

                if(!blank($request->mobile))
                    $contacts->where('mobile',$request->mobile);

                if(!blank($request->start_date))
                {
                    $end_date = blank($request->end_date)? \Carbon::now():$request->end_date;
                    $contacts->whereBetween(\DB::raw('DATE(created_at)'),[$request->start_date,$end_date]);
                }

                $contactData = $contacts->paginate(10);
                return response()->json(['message' => 'Your request processed successfully.','data'=>$contactData]);

            } catch (\Throwable $th) {
                \Log::error($th);
                return response()->json(['message' => 'Failed to process your request. Please try again later.'], 422);
            }
    }

    public function getContactFormFields (Request $request)
    {
        $contactFormFields = [['field_name'=>'name','field_type'=>'String','display_text'=>'Full Name','field_options'=>NULL,'is_required'=>1,'is_multiple'=>0,'placeholder'=>'Enter Contact Full Name','table_name'=>NULL,'table_column'=>NULL,'field_group'=>'Contact Details','priority'=>1],['field_name'=>'email','field_type'=>'String','display_text'=>'Email','field_options'=>NULL,'is_required'=>1,'is_multiple'=>0,'placeholder'=>'Enter Valid Email','table_name'=>NULL,'table_column'=>NULL,'field_group'=>'Contact Details','priority'=>2],['field_name'=>'mobile','field_type'=>'String','display_text'=>'Mobile','field_options'=>NULL,'is_required'=>1,'is_multiple'=>0,'placeholder'=>'Enter Mobile','table_name'=>NULL,'table_column'=>NULL,'field_group'=>'Contact Details','priority'=>3]];

        $contactFormleadStages = \App\Models\ContactFields::select('field_name','field_type','display_text','field_options','is_required','is_multiple','placeholder','table_name','table_column','field_group','priority')->get()->toArray();

        $allContactFormFields = collect(array_merge($contactFormFields,$contactFormleadStages));
        $groupedContactFormFields = $allContactFormFields->groupBy('field_group');

        return response()->json(['message'=>'success','data'=>$groupedContactFormFields]);
    }

    public function saveContact (Request $request)
    {
        $ruleArr = [
            'salutation' => 'required|in:Mr.,Mrs.,Miss,Ms,Master,Dr.,Smt.,Shri',
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:contacts',
            'country_code' => 'required|string|max:5',
            'mobile' => 'required|numeric|unique:contacts',
        ];

        $postObj = ['salutation','first_name','middle_name','last_name','email','mobile','country_code'];

        $contactFields = \App\Models\ContactFields::select(['field_name', 'validation_rule'])->get();

        if($contactFields->isNotEmpty())
        {
            foreach($contactFields as $contactField)
            {
                if(!blank($contactField->validation_rule))
                    $ruleArr[$contactField->field_name] = $contactField->validation_rule;
                
                $postObj[] = $contactField->field_name;
            }
        }

        $validator = \Validator::make($request->all(), $ruleArr)
            ->stopOnFirstFailure(true);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }
        
        try {
                $dataObj = \MyHelper::objFromPost($postObj);

                $contactData = new \App\Models\Contacts();

                foreach($postObj as $postData)
                    $contactData->$postData = $dataObj->$postData;

                $contactData->save();
                
                return response()->json(['message' => 'Your request processed successfully.','data'=>$contactData]);

            } catch (\Throwable $th) {
                \Log::error($th);
                return response()->json(['message' => 'Failed to process your request. Please try again later.'], 422);
            }
    }

    public function updateContact (Request $request)
    {
        $ruleArr = [
            'salutation' => 'required|in:Mr.,Mrs.,Miss,Ms,Master,Dr.,Smt.,Shri',
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:contacts,id,'.$request->id,
            'country_code' => 'required|string|max:5',
            'mobile' => 'required|numeric|unique:contacts,id,'.$request->id,
        ];

        $postObj = ['salutation','first_name','middle_name','last_name','email','mobile','country_code'];

        $contactFields = \App\Models\ContactFields::select(['field_name', 'validation_rule'])->get();

        if($contactFields->isNotEmpty())
        {
            foreach($contactFields as $contactField)
            {
                if(!blank($contactField->validation_rule))
                    $ruleArr[$contactField->field_name] = $contactField->validation_rule;
                
                $postObj[] = $contactField->field_name;
            }
        }

        $validator = \Validator::make($request->all(), $ruleArr)
            ->stopOnFirstFailure(true);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }
        
        try {
                $dataObj = \MyHelper::objFromPost($postObj);

                $contactData = \App\Models\Contacts::findOrFail($request->id);

                foreach($postObj as $postData)
                {
                    if($contactData->$postData != $dataObj->$postData)
                    {
                        $contactActivityLog = new \App\Models\ContactActivityLogs();
                        $contactActivityLog->contact_id = $contactData->id;
                        $contactActivityLog->field_name = $postData;
                        $contactActivityLog->old_value = $contactData->$postData;
                        $contactActivityLog->new_value = $dataObj->$postData;
                        $contactActivityLog->user_id = auth('api')->user()->id;
                        $contactActivityLog->save();
                    }
                    $contactData->$postData = $dataObj->$postData;
                }

                $contactData->save();
                
                return response()->json(['message' => 'Your request processed successfully.','data'=>$contactData]);

            } catch (\Throwable $th) {
                \Log::error($th);
                return response()->json(['message' => 'Failed to process your request. Please try again later.'], 422);
            }
    }

    public function saveContactField (Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'field_name' => 'required|string|unique:contact_fields',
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
        ])
            ->stopOnFirstFailure(true);
        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }
        
        try {
                $dataObj = \MyHelper::objFromPost(['field_name','field_type','display_text','field_options','is_required','is_multiple','placeholder','table_name','table_column','field_group','priority','is_email']);

                $contactField = new \App\Models\ContactFields();
                $contactField->field_name = $dataObj->field_name;
                $contactField->field_type = $dataObj->field_type;
                $contactField->display_text = $dataObj->display_text;
                $contactField->field_options = $dataObj->field_options;
                $contactField->is_email = $dataObj->is_email;
                $contactField->is_required = $dataObj->is_required;
                $contactField->is_multiple = $dataObj->is_multiple;
                $contactField->placeholder = $dataObj->placeholder;
                $contactField->table_name = $dataObj->table_name;
                $contactField->table_column = $dataObj->table_column;
                $contactField->field_group = $dataObj->field_group;
                $contactField->priority = $dataObj->priority;
                $contactField->validation_rule = \MyHelper::createFieldValidationRule($dataObj);
                $contactField->save();

                \App\Models\ContactFields::where('field_group',$dataObj->field_group)->whereRaw(\DB::raw('priority >= '.$dataObj->priority.' AND id <> '.$contactField->id))->increment('priority',1);

                $fieldDataType = $dataObj->field_type == 'LargeText'?'Text':( $dataObj->field_type == 'Decimal'?'DECIMAL(10,2)':( $dataObj->field_type == 'Integer'?'INT(10)':( in_array($dataObj->field_type, ['String','Options','List'])?'VARCHAR(255)':( $dataObj->field_type == 'DateTime'?'DATETIME': ($dataObj->field_type == 'Date'?'DATE':'')) ) ) );

                $contactTableColumns = Schema::getColumnListing('contacts');
                
                \DB::statement('ALTER TABLE contacts ADD COLUMN '.$dataObj->field_name.' '.$fieldDataType.' NULL AFTER '.$contactTableColumns[count($contactTableColumns)-3]);

                return response()->json(['message' => 'Success.']);


        } catch (\Throwable $th) {
                \Log::error($th);
                return response()->json(['message' => 'Failed to process your request. Please try again later.'], 422);
            }
    }

    public function updateContactField (Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'field_name' => 'required|string|unique:contact_fields,id,'.$request->id,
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
        ])
            ->stopOnFirstFailure(true);
        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }
        
        try {
                $dataObj = \MyHelper::objFromPost(['field_name','field_type','display_text','field_options','is_required','is_multiple','placeholder','table_name','table_column','field_group','priority','is_email']);

                $contactField = \App\Models\ContactFields::findOrFail($request->id);
                if($dataObj->priority != $contactField->priority || $dataObj->field_group != $contactField->field_group)
                {
                    if($dataObj->priority < $contactField->priority)
                        \App\Models\ContactFields::where('field_group',$dataObj->field_group)->whereRaw(\DB::raw('priority >= '.$dataObj->priority.' AND priority < '.$contactField->priority))->increment('priority',1);
                    else
                        \App\Models\ContactFields::where('field_group',$dataObj->field_group)->whereRaw(\DB::raw('priority >'.$dataObj->priority.' AND priority <= '.$contactField->priority))->decrement('priority',1);
                    
                    if($dataObj->field_group != $contactField->field_group)
                        \App\Models\ContactFields::where('field_group',$contactField->field_group)->whereRaw(\DB::raw('priority >'.$dataObj->priority))->decrement('priority',1);
                }

                if($contactField->field_name != $dataObj->field_name || $contactField->field_type != $dataObj->field_type)
                {
                    $fieldDataType = $dataObj->field_type == 'LargeText'?'Text':( $dataObj->field_type == 'Decimal'?'DECIMAL(10,2)':( $dataObj->field_type == 'Integer'?'INT(10)':( in_array($dataObj->field_type, ['String','Options','List'])?'VARCHAR(255)':( $dataObj->field_type == 'DateTime'?'DATETIME': ($dataObj->field_type == 'Date'?'DATE':'')) ) ) );
                
                    \DB::statement('ALTER TABLE contacts CHANGE COLUMN '.$contactField->field_name.' '.$dataObj->field_name.' '.$fieldDataType.' NULL');
                }

                $contactField->field_name = $dataObj->field_name;
                $contactField->field_type = $dataObj->field_type;
                $contactField->display_text = $dataObj->display_text;
                $contactField->field_options = $dataObj->field_options;
                $contactField->is_email = $dataObj->is_email;
                $contactField->is_required = $dataObj->is_required;
                $contactField->is_multiple = $dataObj->is_multiple;
                $contactField->placeholder = $dataObj->placeholder;
                $contactField->table_name = $dataObj->table_name;
                $contactField->table_column = $dataObj->table_column;
                $contactField->field_group = $dataObj->field_group;
                $contactField->priority = $dataObj->priority;
                $contactField->validation_rule = \MyHelper::createFieldValidationRule($dataObj);
                $contactField->save();

                return response()->json(['message' => 'Success.']);

        } catch (\Throwable $th) {
                \Log::error($th);
                return response()->json(['message' => 'Failed to process your request. Please try again later.'], 422);
            }
    }

    public function updateContactFieldPriority (Request $request)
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

                $contactField = \App\Models\ContactFields::findOrFail($request->id);
                if($dataObj->priority != $contactField->priority || $dataObj->field_group != $contactField->field_group)
                {
                    if($dataObj->priority < $contactField->priority)
                        \App\Models\ContactFields::where('field_group',$dataObj->field_group)->whereRaw(\DB::raw('priority >='.$dataObj->priority.' AND priority < '.$contactField->priority))->increment('priority',1);
                    else
                        \App\Models\ContactFields::where('field_group',$dataObj->field_group)->whereRaw(\DB::raw('priority >'.$dataObj->priority.' AND priority <= '.$contactField->priority))->decrement('priority',1);
                    
                    if($dataObj->field_group != $contactField->field_group)
                        \App\Models\ContactFields::where('field_group',$contactField->field_group)->whereRaw(\DB::raw('priority >'.$dataObj->priority))->decrement('priority',1);
                }

                
                $contactField->field_group = $dataObj->field_group;
                $contactField->priority = $dataObj->priority;
                $contactField->save();

                return response()->json(['message' => 'Success.']);

        } catch (\Throwable $th) {
                \Log::error($th);
                return response()->json(['message' => 'Failed to process your request. Please try again later.'], 422);
            }
    }

    public function sampleContactCSV (Request $request)
    {
        $fieldNames = [
            'salutation' => 'required|in:Mr.,Mrs.,Miss,Ms,Master,Dr.,Smt.,Shri',
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:contacts',
            'country_code' => 'required|string|max:5',
            'mobile' => 'required|numeric|unique:contacts',
        ];

        $contactFields = \App\Models\ContactFields::select(['field_name', 'validation_rule'])->get();

    }

    public function importContactCSV (Request $request)
    {

    }
    
    public function contactActivityLog (Request $request)
    {
        $activityLogs = \App\Models\ContactActivityLogs::select(\DB::raw('contact_activity_logs.*,users.name,contact_fields.display_text'))->where('contact_activity_logs.contact_id',$request->id)
                        ->join('users','users.id','=','contact_activity_logs.user_id')
                        ->leftJoin('contact_fields','contact_fields.field_name','=','contact_activity_logs.field_name')
                        ->orderBy('contact_activity_logs.created_at')
                        ->get();

        $contactActivityLogs = $activityLogs->map(function ($activityLog) {
                                    $activityLog['log_date'] = date('d M, Y',strtotime($activityLog->created_at));
                                    $activityLog['log_time'] = date('h:i A',strtotime($activityLog->created_at));
                                    return $activityLog;
                                });
                        
        return response()->json(['message'=>'success','data'=>$contactActivityLogs]);

    }
}

