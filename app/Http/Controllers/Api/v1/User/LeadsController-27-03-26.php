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
                return response()->json(['message' => 'Your request processed successfully.','data'=>\App\Models\LeadStages::orderBy('priority')->get()]);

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
            'is_active' => 'required|in:1,0'
        ])
            ->stopOnFirstFailure(true);
        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }

        try{

            $dataObj = \MyHelper::objFromPost(['stage_name','priority','is_default','color_code','is_active']);

            $leadStage = \App\Models\LeadStages::findOrFail($request->id);
            $leadStage->stage_name = $dataObj->stage_name;
            $leadStage->priority = $dataObj->priority;
            $leadStage->is_default = $dataObj->is_default;
            $leadStage->color_code = $dataObj->color_code;
            $leadStage->is_active = $dataObj->is_active;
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

public function getLeads(Request $request)
{
    // 1️⃣ Validate request
    $validator = \Validator::make($request->all(), [
        'page' => 'required|numeric|min:1',
        'name' => 'nullable|string',
        'email' => 'nullable|string',
        'mobile' => 'nullable|string',
        'lead_stage_id' => 'nullable|numeric',
        'lead_source_id' => 'nullable|numeric',
        'start_date' => 'nullable|date|date_format:Y-m-d',
        'end_date' => 'nullable|date|date_format:Y-m-d',
    ])->stopOnFirstFailure(true);

    if ($validator->fails()) {
        return response()->json([
            'message' => $validator->errors()->first()
        ], 422);
    }

    try {
        // 2️⃣ Get custom fields
        $customFields = \App\Models\CustomFields::where('field_for', 'Leads')
                            ->pluck('field_name')
                            ->toArray();

        // 3️⃣ Select fields
        $selectFields = array_merge(
            ['leads.*', 'contacts.name as contact_name', 'contacts.email', 'contacts.mobile'],
            array_map(fn($f) => "leads.$f", $customFields)
        );

        // 4️⃣ Build query
        $leadsQuery = \App\Models\Leads::select($selectFields)
                        ->leftJoin('contacts', 'contacts.id', '=', 'leads.contact_id')
                        ->orderBy('leads.created_at', 'desc');

        // 5️⃣ Apply filters
        if ($request->filled('name')) {
            $leadsQuery->where('contacts.name', 'like', $request->name.'%');
        }

        if ($request->filled('email')) {
            $leadsQuery->where('contacts.email', 'like', '%'.$request->email.'%');
        }

        if ($request->filled('mobile')) {
            $leadsQuery->where('contacts.mobile', $request->mobile);
        }

        if ($request->filled('lead_stage_id')) {
            $leadsQuery->where('leads.lead_stage_id', $request->lead_stage_id);
        }

        if ($request->filled('lead_source_id')) {
            $leadsQuery->where('leads.lead_source_id', $request->lead_source_id);
        }

        if ($request->filled('start_date')) {
            $endDate = $request->end_date ?? now()->format('Y-m-d');
            $leadsQuery->whereBetween(\DB::raw('DATE(leads.created_at)'), [$request->start_date, $endDate]);
        }

        // 6️⃣ Pagination
        $paginatedLeads = $leadsQuery->paginate(10);

        // 7️⃣ Ensure custom fields exist
        $paginatedLeads->getCollection()->transform(function($lead) use ($customFields) {
            foreach ($customFields as $field) {
                if (!isset($lead->$field)) {
                    $lead->$field = null;
                }
            }
            return $lead;
        });

        return response()->json([
            'message' => 'Success',
            'data' => $paginatedLeads
        ]);

    } catch (\Throwable $th) {
        \Log::error($th);
        return response()->json([
            'message' => 'Something went wrong'
        ], 500);
    }
}

public function saveLead(Request $request)
{
    // 1️⃣ Validation rules
    $ruleArr = [
        'contact_id'    => 'required|exists:contacts,id',
        'lead_stage_id' => 'required|exists:lead_stages,id',
        'lead_source_id'=> 'required|exists:lead_sources,id',
        'currency'      => 'nullable|string|max:10',
        'lead_value'    => 'nullable|numeric',
        'message'       => 'nullable|string',
    ];

    // 2️⃣ Basic fields
    $postFields = ['contact_id','lead_stage_id','lead_source_id','currency','lead_value','message'];

    // 3️⃣ Add dynamic custom fields
    $customFields = CustomFields::where('field_for','Leads')->get();
    $tableColumns = Schema::getColumnListing('leads');

    foreach($customFields as $field) {
        if(in_array($field->field_name, $tableColumns)) {
            if(!blank($field->validation_rule)) {
                $ruleArr[$field->field_name] = $field->validation_rule;
            }
            $postFields[] = $field->field_name;
        }
    }

    // 4️⃣ Validate request
    $validator = Validator::make($request->all(), $ruleArr)->stopOnFirstFailure(true);
    if($validator->fails()) {
        return response()->json(['message' => $validator->errors()->first()], 422);
    }

    try {
        // 5️⃣ Save lead
        $lead = new Leads();
        foreach($postFields as $field) {
            if($field === 'lead_value') {
                $lead->$field = floatval($request->input($field));
            } else {
                $lead->$field = $request->input($field);
            }
        }
        $lead->save();

        return response()->json([
            'message' => 'Lead created successfully.',
            'data' => $lead
        ]);

    } catch (\Throwable $th) {
        \Log::error($th);
        return response()->json([
            'message' => 'Failed to process your request. Please try again later.'
        ], 500);
    }
}
    public function updateLead(Request $request)
    {
        $ruleArr = [
            'contact_id'   => 'required|exists:contacts,id',
            'lead_stage'   => 'nullable',
            'lead_source'  => 'nullable|string|max:255',
            'currency'     => 'nullable|string|max:10',
            'lead_value'   => 'nullable|numeric',
            'message'      => 'nullable|string',
        ];
    
        $postObj = [
            'contact_id',
            'lead_stage',
            'lead_source',
            'currency',
            'lead_value',
            'message',
        ];
    
        $validator = \Validator::make($request->all(), $ruleArr)
            ->stopOnFirstFailure(true);
    
        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }
    
        try {
    
            $dataObj = \MyHelper::objFromPost($postObj);
    
            // 👇 IMPORTANT — same pattern
            $leadData = \App\Models\Leads::findOrFail($request->id);
    
            foreach($postObj as $postData)
            {
                if($leadData->$postData != $dataObj->$postData)
                {
                    $leadData->$postData = $dataObj->$postData;
                }
            }
    
            $leadData->save();
    
            return response()->json([
                'message' => 'Lead updated successfully.',
                'data'    => $leadData
            ]);
    
        } catch (\Throwable $th) {
    
            \Log::error($th);
    
            return response()->json([
                'message' => 'Failed to process your request.'
            ], 422);
        }
    }
    public function deleteLead(Request $request)
    {
        try {
    
            $lead = \App\Models\Leads::findOrFail($request->id);
    
            // Save Activity Log
            $leadActivityLog = new \App\Models\LeadActivityLogs();
            $leadActivityLog->status = "deleted";
            $leadActivityLog->lead_id = $lead->id;
            $leadActivityLog->field_name = null;
            $leadActivityLog->old_value = json_encode($lead);
            $leadActivityLog->new_value = null;
            $leadActivityLog->user_id = auth('api')->user()->id;
            $leadActivityLog->save();
    
            // Delete Lead
            $lead->delete();
    
            return response()->json([
                'message' => 'Lead has been deleted successfully.'
            ]);
    
        } catch (\Throwable $th) {
    
            \Log::error($th);
    
            return response()->json([
                'message' => 'Failed to delete lead.'
            ],422);
        }
    }
    // public function deleteLead(Request $request)
    // {
    //     try {
    
    //         $lead = \App\Models\Leads::findOrFail($request->id);
    
    //         // Delete Lead
    //         $lead->delete();
    
    //         return response()->json([
    //             'message' => 'Lead has been deleted successfully.'
    //         ]);
    
    //     } catch (\Throwable $th) {
    
    //         \Log::error($th);
    
    //         return response()->json([
    //             'message' => 'Failed to delete lead.'
    //         ],422);
    //     }
    // }

    public function getLeadsFormFields (Request $request)
    {
        $leadsFormFields = [['id'=>null,'field_name'=>'name','field_type'=>'String','display_text'=>'Full Name','field_options'=>NULL,'is_required'=>1,'is_multiple'=>0,'placeholder'=>'Enter Contact Full Name','table_name'=>NULL,'table_column'=>NULL,'field_group'=>'Contact Details','priority'=>1],['id'=>null,'field_name'=>'email','field_type'=>'String','display_text'=>'Email','field_options'=>NULL,'is_required'=>1,'is_multiple'=>0,'placeholder'=>'Enter Valid Email','table_name'=>NULL,'table_column'=>NULL,'field_group'=>'Contact Details','priority'=>2],['id'=>null,'field_name'=>'mobile','field_type'=>'String','display_text'=>'Mobile','field_options'=>NULL,'is_required'=>1,'is_multiple'=>0,'placeholder'=>'Enter Mobile','table_name'=>NULL,'table_column'=>NULL,'field_group'=>'Contact Details','priority'=>3]];

        $leadFormleadStages = \App\Models\CustomFields::select('id','field_name','field_type','display_text','field_options','is_required','is_multiple','placeholder','table_name','table_column','field_group','priority')->where('field_for','Leads')->get()->toArray();

        $allLeadFormFields = collect(array_merge($leadsFormFields,$leadFormleadStages));
        $groupedContactFormFields = $allLeadFormFields->groupBy('field_group');

        return response()->json(['message'=>'success','data'=>$groupedContactFormFields]);
    }

    public function saveLeadField (Request $request)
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

    public function updateLeadField (Request $request)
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

    public function updateLeadFieldPriority (Request $request)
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

    public function sampleLeadCSV (Request $request)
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

    public function importLeadCSV (Request $request)
    {

    }
    
public function leadActivityLog(Request $request)
{
    $activityLogs = \App\Models\LeadActivityLogs::select(
        DB::raw('lead_activity_logs.status,
        lead_activity_logs.lead_id,
        lead_activity_logs.user_id,
        lead_activity_logs.old_value,
        lead_activity_logs.new_value,
        lead_activity_logs.field_name,
        users.name as user_name,
        custom_fields.display_text,
        lead_activity_logs.created_at')
    )
    ->where('lead_activity_logs.lead_id',$request->id)
    ->join('users','users.id','=','lead_activity_logs.user_id')
    ->leftJoin('custom_fields', function ($join) {
        $join->on(
            DB::raw('custom_fields.field_name COLLATE utf8mb4_general_ci'),
            '=',
            DB::raw('lead_activity_logs.field_name COLLATE utf8mb4_general_ci')
        );
    })
    ->orderBy('lead_activity_logs.created_at')
    ->get();

    $leadActivityLogs = $activityLogs->map(function ($activityLog) {

        $activityLog->log_date = date('d M, Y', strtotime($activityLog->created_at));
        $activityLog->log_time = date('h:i A', strtotime($activityLog->created_at));

        return $activityLog;

    });

    return response()->json([
        'message'=>'success',
        'data'=>$leadActivityLogs
    ]);
}
}

