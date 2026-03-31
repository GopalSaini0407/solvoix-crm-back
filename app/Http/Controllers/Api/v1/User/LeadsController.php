<?php

namespace App\Http\Controllers\Api\v1\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class LeadsController extends Controller
{
    private function getContactNameExpression(string $table = 'contacts'): string
    {
        return "COALESCE(NULLIF(TRIM({$table}.name), ''), NULLIF(TRIM(CONCAT_WS(' ', {$table}.first_name, {$table}.last_name)), ''))";
    }

    private function getLeadSourceLabelColumn(): ?string
    {
        if (!Schema::hasTable('lead_channels')) {
            return null;
        }

        foreach (['channel', 'source_name', 'name', 'title'] as $column) {
            if (Schema::hasColumn('lead_channels', $column)) {
                return $column;
            }
        }

        return null;
    }

    private function hasLeadSourcesTable(): bool
    {
        return Schema::hasTable('lead_channels');
    }

    private function formatLeadRecord($lead, array $customFields = [])
    {
        foreach ($customFields as $field) {
            if (!isset($lead->$field)) {
                $lead->$field = null;
            }
        }

        $lead->contact = [
            'id' => $lead->contact_id,
            'name' => $lead->name ?? null,
            'email' => $lead->email ?? null,
            'phone' => $lead->phone ?? null,
        ];

        $lead->lead_stage = [
            'id' => $lead->lead_stage_id,
            'stage_name' => $lead->lead_stage_name ?? null,
            'color_code' => $lead->lead_stage_color_code ?? null,
            'priority' => $lead->lead_stage_priority ?? null,
        ];

        $lead->lead_source = [
            'id' => $lead->lead_source_id,
            'name' => $lead->lead_source_name ?? null,
            'channel' => $lead->lead_source_name ?? null,
        ];

        return $lead;
    }

    private function getLeadWithRelations(int $leadId, array $customFields = [])
    {
        $hasLeadSourcesTable = $this->hasLeadSourcesTable();
        $leadSourceLabelColumn = $this->getLeadSourceLabelColumn();
        $tableColumns = Schema::getColumnListing('leads');

        $leadQuery = \App\Models\Leads::select([
                'leads.*',
                \DB::raw($this->getContactNameExpression().' as name'),
                'contacts.email as email',
                'contacts.mobile as phone',
                'lead_stages.stage_name as lead_stage_name',
                'lead_stages.color_code as lead_stage_color_code',
                'lead_stages.priority as lead_stage_priority',
            ])
            ->leftJoin('contacts', 'contacts.id', '=', 'leads.contact_id')
            ->leftJoin('lead_stages', 'lead_stages.id', '=', 'leads.lead_stage_id')
            ->where('leads.id', $leadId);

        if ($hasLeadSourcesTable) {
            $leadQuery->leftJoin('lead_channels', 'lead_channels.id', '=', 'leads.lead_source_id');
        }

        if ($leadSourceLabelColumn) {
            $leadQuery->addSelect('lead_channels.'.$leadSourceLabelColumn.' as lead_source_name');
        }

        foreach ($customFields as $field) {
            if (in_array($field, $tableColumns)) {
                $leadQuery->addSelect('leads.'.$field);
            }
        }

        return $this->formatLeadRecord($leadQuery->firstOrFail(), $customFields);
    }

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
    $validator = \Validator::make($request->all(), [
        'page' => 'required|numeric|min:1',
        'search' => 'nullable|string',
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
        $customFields = \App\Models\CustomFields::where('field_for', 'Leads')
                            ->pluck('field_name')
                            ->toArray();

        $hasLeadSourcesTable = $this->hasLeadSourcesTable();
        $leadSourceLabelColumn = $this->getLeadSourceLabelColumn();

        $selectFields = array_merge(
            [
                'leads.*',
                \DB::raw($this->getContactNameExpression().' as name'),
                'contacts.email as email',
                'contacts.mobile as phone',
                'lead_stages.stage_name as lead_stage_name',
                'lead_stages.color_code as lead_stage_color_code',
                'lead_stages.priority as lead_stage_priority',
            ],
            array_map(fn($f) => "leads.$f", $customFields)
        );

        if ($leadSourceLabelColumn) {
            $selectFields[] = 'lead_channels.'.$leadSourceLabelColumn.' as lead_source_name';
        }

        $leadsQuery = \App\Models\Leads::select($selectFields)
                        ->leftJoin('contacts', 'contacts.id', '=', 'leads.contact_id')
                        ->leftJoin('lead_stages', 'lead_stages.id', '=', 'leads.lead_stage_id')
                        ->orderBy('leads.created_at', 'desc');

        if ($hasLeadSourcesTable) {
            $leadsQuery->leftJoin('lead_channels', 'lead_channels.id', '=', 'leads.lead_source_id');
        }

        if ($request->filled('name')) {
            $leadsQuery->whereRaw($this->getContactNameExpression().' like ?', [$request->name.'%']);
        }

        if ($request->filled('email')) {
            $leadsQuery->where('contacts.email', 'like', '%'.$request->email.'%');
        }

        if ($request->filled('mobile')) {
            $leadsQuery->where('contacts.mobile', $request->mobile);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $leadsQuery->where(function ($query) use ($search) {
                $query->whereRaw($this->getContactNameExpression().' like ?', ['%'.$search.'%'])
                    ->orWhere('contacts.email', 'like', '%'.$search.'%')
                    ->orWhere('contacts.mobile', 'like', '%'.$search.'%')
                    ->orWhere('leads.message', 'like', '%'.$search.'%');
            });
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

        $paginatedLeads = $leadsQuery->paginate(10);

        $paginatedLeads->getCollection()->transform(fn ($lead) => $this->formatLeadRecord($lead, $customFields));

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
    $ruleArr = [
        'contact_id'    => 'required|exists:contacts,id',
        'lead_stage_id' => 'required|exists:lead_stages,id',
        'lead_source_id'=> $this->hasLeadSourcesTable() ? 'required|exists:lead_channels,id' : 'nullable|numeric',
        'currency'      => 'nullable|string|max:10',
        'lead_value'    => 'nullable|numeric',
        'message'       => 'nullable|string',
    ];

    $postFields = ['contact_id','lead_stage_id','lead_source_id','currency','lead_value','message'];

    $customFields = \App\Models\CustomFields::where('field_for','Leads')->get();
    $tableColumns = Schema::getColumnListing('leads');

    foreach($customFields as $field) {
        if(in_array($field->field_name, $tableColumns)) {
            if(!blank($field->validation_rule) && !array_key_exists($field->field_name, $ruleArr)) {
                $ruleArr[$field->field_name] = $field->validation_rule;
            }
            $postFields[] = $field->field_name;
        }
    }

    $validator = \Validator::make($request->all(), $ruleArr)->stopOnFirstFailure(true);
    if($validator->fails()) {
        return response()->json(['message' => $validator->errors()->first()], 422);
    }

    try {
        $lead = new \App\Models\Leads();
        foreach($postFields as $field) {
            if($field === 'lead_value') {
                $lead->$field = $request->filled($field) ? floatval($request->input($field)) : null;
            } else {
                $lead->$field = $request->input($field);
            }
        }
        $lead->save();

        $savedLead = $this->getLeadWithRelations($lead->id, $customFields->pluck('field_name')->toArray());

        return response()->json([
            'message' => 'Lead created successfully.',
            'data' => $savedLead
        ]);

    } catch (\Throwable $th) {
        \Log::error($th);
        return response()->json([
            'message' => 'Failed to process your request. Please try again later.'
        ], 500);
    }
}

public function addLeads(Request $request)
{
    return $this->saveLead($request);
}

    public function updateLead(Request $request)
    {
        $ruleArr = [
            'contact_id'   => 'required|exists:contacts,id',
            'lead_stage_id' => 'required|exists:lead_stages,id',
            'lead_source_id' => $this->hasLeadSourcesTable() ? 'required|exists:lead_channels,id' : 'nullable|numeric',
            'currency'     => 'nullable|string|max:10',
            'lead_value'   => 'nullable|numeric',
            'message'      => 'nullable|string',
        ];
    
        $postObj = [
            'contact_id',
            'lead_stage_id',
            'lead_source_id',
            'currency',
            'lead_value',
            'message',
        ];

        $customFields = \App\Models\CustomFields::where('field_for','Leads')->get();
        $tableColumns = Schema::getColumnListing('leads');

        foreach($customFields as $field) {
            if(in_array($field->field_name, $tableColumns)) {
                if(!blank($field->validation_rule) && !array_key_exists($field->field_name, $ruleArr)) {
                    $ruleArr[$field->field_name] = $field->validation_rule;
                }
                $postObj[] = $field->field_name;
            }
        }
    
        $validator = \Validator::make($request->all(), $ruleArr)
            ->stopOnFirstFailure(true);
    
        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }
    
        try {
            $leadData = \App\Models\Leads::findOrFail($request->id);
            $changes = [];
    
            foreach($postObj as $postData)
            {
                $newValue = $request->input($postData);
                if ($postData === 'lead_value') {
                    $newValue = $request->filled($postData) ? floatval($newValue) : null;
                }

                if($leadData->$postData != $newValue)
                {
                    $changes[] = [
                        'field_name' => $postData,
                        'old_value' => $leadData->$postData,
                        'new_value' => $newValue,
                    ];
                    $leadData->$postData = $newValue;
                }
            }
    
            $leadData->save();

            foreach ($changes as $change) {
                $leadActivityLog = new \App\Models\LeadActivityLogs();
                $leadActivityLog->status = "updated";
                $leadActivityLog->lead_id = $leadData->id;
                $leadActivityLog->field_name = $change['field_name'];
                $leadActivityLog->old_value = is_array($change['old_value']) ? json_encode($change['old_value']) : $change['old_value'];
                $leadActivityLog->new_value = is_array($change['new_value']) ? json_encode($change['new_value']) : $change['new_value'];
                $leadActivityLog->user_id = auth('api')->user()->id;
                $leadActivityLog->save();
            }

            $updatedLead = $this->getLeadWithRelations($leadData->id, $customFields->pluck('field_name')->toArray());
    
            return response()->json([
                'message' => 'Lead updated successfully.',
                'data'    => $updatedLead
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

    public function exportLeadCSV (Request $request)
    {
        $ruleArr = [
            'filters' => 'array',
            'columns' => 'nullable|array|min:1',
            'lead_ids' => 'nullable'
        ];

        $validator = \Validator::make($request->all(), $ruleArr)
            ->stopOnFirstFailure(true);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }

        try{
            $columns = $request->columns ?? ['id', 'name', 'email', 'phone', 'lead_stage', 'lead_source', 'currency', 'lead_value', 'created_at'];
            $filters = $request->filters ?? [];

            return response()->streamDownload(function () use ($columns, $filters, $request) {
                $handle = fopen('php://output', 'w');

                $allowedColumns = [
                    'id', 'name', 'email', 'phone', 'lead_stage', 'lead_source', 'currency', 'lead_value', 'created_at'
                ];

                $columns = array_values(
                    array_intersect($columns, $allowedColumns)
                );

                if(empty($columns)){
                    $columns = ['id', 'name', 'email', 'phone', 'lead_stage', 'lead_source', 'currency', 'lead_value', 'created_at'];
                }

                // CSV Header
                fputcsv($handle, $columns);

                $selectFields = [];
                foreach($columns as $col) {
                    if($col === 'name') {
                        $selectFields[] = \DB::raw($this->getContactNameExpression('contacts').' as name');
                    } elseif($col === 'email') {
                        $selectFields[] = 'contacts.email as email';
                    } elseif($col === 'phone') {
                        $selectFields[] = 'contacts.mobile as phone';
                    } elseif($col === 'lead_stage') {
                        $selectFields[] = 'lead_stages.stage_name as lead_stage';
                    } elseif($col === 'lead_source') {
                        $selectFields[] = 'lead_channels.channel as lead_source';
                    } else {
                        $selectFields[] = 'leads.'.$col;
                    }
                }

                \App\Models\Leads::query()
                    ->select($selectFields)
                    ->leftJoin('contacts', 'contacts.id', '=', 'leads.contact_id')
                    ->leftJoin('lead_stages', 'lead_stages.id', '=', 'leads.lead_stage_id')
                    ->leftJoin('lead_channels', 'lead_channels.id', '=', 'leads.lead_source_id')
                    ->when($filters['search'] ?? null, fn ($q, $v) =>
                        $q->where(function($qw) use($v) {
                            $qw->whereRaw($this->getContactNameExpression('contacts').' like ?', ["%$v%"])
                              ->orWhere('contacts.email', 'like', "%$v%");
                        })
                    )
                    ->when($filters['lead_stage'] ?? null, fn ($q, $v) =>
                        $q->where('lead_stages.stage_name', $v)
                    )
                    ->when($filters['date_from'] ?? null, fn ($q, $v) =>
                        $q->whereDate('leads.created_at', '>=', $v)
                    )
                    ->when($filters['date_to'] ?? null, fn ($q, $v) =>
                        $q->whereDate('leads.created_at', '<=', $v)
                    )
                    ->when($request->lead_ids ?? null, fn ($q, $ids) =>
                        $q->whereIn('leads.id', $ids)
                    )
                    ->chunk(100, function ($leads) use ($handle, $columns) {
                        foreach ($leads as $lead) {
                            $row = [];
                            foreach ($columns as $column) {
                                $row[] = $lead->$column ?? null;
                            }
                            fputcsv($handle, $row);
                        }
                    });

                fclose($handle);
            }, 'leads.csv');
        } catch(\Throwable $th){
            \Log::error($th);
            return response()->json(['message' => 'Failed to export leads.'], 422);
        }
    }
    
public function leadActivityLog(Request $request)
{
    $activityLogs = \App\Models\LeadActivityLogs::select(
        \DB::raw('lead_activity_logs.status,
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
            \DB::raw('custom_fields.field_name COLLATE utf8mb4_general_ci'),
            '=',
            \DB::raw('lead_activity_logs.field_name COLLATE utf8mb4_general_ci')
        )
        ->where('custom_fields.field_for', 'Leads');
    })
    ->orderBy('lead_activity_logs.created_at')
    ->get();

    $contactIds = $activityLogs
        ->filter(fn ($log) => $log->field_name === 'contact_id')
        ->flatMap(function ($log) {
            return array_filter([$log->old_value, $log->new_value], fn ($value) => !blank($value));
        })
        ->unique()
        ->values();

    $leadStageIds = $activityLogs
        ->filter(fn ($log) => $log->field_name === 'lead_stage_id')
        ->flatMap(function ($log) {
            return array_filter([$log->old_value, $log->new_value], fn ($value) => !blank($value));
        })
        ->unique()
        ->values();

    $leadSourceIds = $activityLogs
        ->filter(fn ($log) => $log->field_name === 'lead_source_id')
        ->flatMap(function ($log) {
            return array_filter([$log->old_value, $log->new_value], fn ($value) => !blank($value));
        })
        ->unique()
        ->values();

    $contactMap = $contactIds->isNotEmpty()
        ? \App\Models\Contacts::whereIn('id', $contactIds)->pluck('name', 'id')->toArray()
        : [];

    $leadStageMap = $leadStageIds->isNotEmpty()
        ? \App\Models\LeadStages::whereIn('id', $leadStageIds)->pluck('stage_name', 'id')->toArray()
        : [];

    $leadSourceMap = [];
    if ($this->hasLeadSourcesTable() && $leadSourceIds->isNotEmpty()) {
        $leadSourceLabelColumn = $this->getLeadSourceLabelColumn() ?? 'channel';
        $leadSourceMap = \App\Models\LeadChannels::whereIn('id', $leadSourceIds)->pluck($leadSourceLabelColumn, 'id')->toArray();
    }

    $fieldLabels = [
        'contact_id' => 'Contact',
        'lead_stage_id' => 'Lead Stage',
        'lead_source_id' => 'Lead Source',
        'currency' => 'Currency',
        'lead_value' => 'Lead Value',
        '_lead_value' => 'Lead Value',
        'message' => 'Message',
    ];

    $leadActivityLogs = $activityLogs->map(function ($activityLog) {
        return $activityLog;
    });

    $leadActivityLogs = $leadActivityLogs->map(function ($activityLog) use ($contactMap, $leadStageMap, $leadSourceMap, $fieldLabels) {
        if (blank($activityLog->display_text) && isset($fieldLabels[$activityLog->field_name])) {
            $activityLog->display_text = $fieldLabels[$activityLog->field_name];
        }

        if ($activityLog->field_name === 'contact_id') {
            $activityLog->old_value = $contactMap[$activityLog->old_value] ?? $activityLog->old_value;
            $activityLog->new_value = $contactMap[$activityLog->new_value] ?? $activityLog->new_value;
        }

        if ($activityLog->field_name === 'lead_stage_id') {
            $activityLog->old_value = $leadStageMap[$activityLog->old_value] ?? $activityLog->old_value;
            $activityLog->new_value = $leadStageMap[$activityLog->new_value] ?? $activityLog->new_value;
        }

        if ($activityLog->field_name === 'lead_source_id') {
            $activityLog->old_value = $leadSourceMap[$activityLog->old_value] ?? $activityLog->old_value;
            $activityLog->new_value = $leadSourceMap[$activityLog->new_value] ?? $activityLog->new_value;
        }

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
