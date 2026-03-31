<?php

namespace App\Http\Controllers\Api\v1\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ContactsController extends Controller
{
    private function getContactNameExpression(string $table = 'contacts'): string
    {
        return "COALESCE(NULLIF(TRIM({$table}.name), ''), NULLIF(TRIM(CONCAT_WS(' ', {$table}.first_name, {$table}.last_name)), ''))";
    }

    public function getContacts (Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'page' => 'required|numeric|min:1',
            'search' => 'nullable|string',
            'name' => 'nullable',
            'email' => 'nullable',
            'mobile' => 'nullable',
            'start_date' => 'nullable|date|date_format:Y-m-d',
            'end_date' => 'nullable|date|date_format:Y-m-d',
        ])
            ->stopOnFirstFailure(true);
        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }
        
        try {
                $fields = \App\Models\CustomFields::select('field_name')->where('field_for','Contacts')->get()->pluck('field_name')->toArray();

                $fields = array_values(array_unique(array_merge(['id','email','mobile','first_name','last_name'],$fields)));

                $contacts = \App\Models\Contacts::select(array_merge(
                    ['id', \DB::raw($this->getContactNameExpression().' as name'), 'email', 'mobile'],
                    array_filter($fields, fn ($field) => !in_array($field, ['id', 'name', 'email', 'mobile']))
                ))->orderByRaw($this->getContactNameExpression().' asc');

                if(!blank($request->name))
                    $contacts->whereRaw($this->getContactNameExpression().' like ?', [$request->name.'%']);

                if(!blank($request->email))
                    $contacts->whereLike('email','%'.$request->email.'%');

                if(!blank($request->mobile))
                    $contacts->where('mobile',$request->mobile);

                if(!blank($request->search)) {
                    $contacts->where(function ($query) use ($request) {
                        $query->whereRaw($this->getContactNameExpression().' like ?', ['%'.$request->search.'%'])
                              ->orWhere('email', 'like', '%'.$request->search.'%')
                              ->orWhere('mobile', 'like', '%'.$request->search.'%');
                    });
                }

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
        $contactFormFields = [['id'=>null,'field_name'=>'name','field_type'=>'String','display_text'=>'Full Name','field_options'=>NULL,'is_required'=>1,'is_multiple'=>0,'placeholder'=>'Enter Contact Full Name','table_name'=>NULL,'table_column'=>NULL,'field_group'=>'Contact Details','priority'=>1],['id'=>null,'field_name'=>'email','field_type'=>'String','display_text'=>'Email','field_options'=>NULL,'is_required'=>1,'is_multiple'=>0,'placeholder'=>'Enter Valid Email','table_name'=>NULL,'table_column'=>NULL,'field_group'=>'Contact Details','priority'=>2],['id'=>null,'field_name'=>'mobile','field_type'=>'String','display_text'=>'Mobile','field_options'=>NULL,'is_required'=>1,'is_multiple'=>0,'placeholder'=>'Enter Mobile','table_name'=>NULL,'table_column'=>NULL,'field_group'=>'Contact Details','priority'=>3]];

        $contactFormCustomFields = \App\Models\CustomFields::select('id','field_name','field_type','display_text','field_options','is_required','is_email','is_multiple','placeholder','table_name','table_column','field_group','priority','allowed_extensions','file_size','dimensions','file_width','file_height','is_active')->where('field_for','Contacts')->get()->toArray();

        $allContactFormFields = collect(array_merge($contactFormFields,$contactFormCustomFields));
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

        $contactFields = \App\Models\CustomFields::select(['field_name', 'validation_rule'])->where('field_for','Contacts')->get();

        $tableColumns = Schema::getColumnListing('contacts');

        if($contactFields->isNotEmpty())
        {
            foreach($contactFields as $contactField)
            {
                if(in_array($contactField->field_name,$tableColumns))
                {
                    if(!blank($contactField->validation_rule))
                        $ruleArr[$contactField->field_name] = $contactField->validation_rule;
                    
                    $postObj[] = $contactField->field_name;
                }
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

        $contactFields = \App\Models\CustomFields::select(['field_name', 'validation_rule'])->where('field_for','Contacts')->get();
        
        $tableColumns = Schema::getColumnListing('contacts');

        if($contactFields->isNotEmpty())
        {
            foreach($contactFields as $contactField)
            {
                if(in_array($contactField->field_name,$tableColumns))
                {
                    if(!blank($contactField->validation_rule))
                        $ruleArr[$contactField->field_name] = $contactField->validation_rule;
                    
                    $postObj[] = $contactField->field_name;
                }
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

    public function deleteContact (Request $request, $id = null)
    {
        $contactId = $id ?? $request->id;

        $validator = \Validator::make(['id' => $contactId], [
            'id' => 'required|integer|exists:contacts,id'
        ])->stopOnFirstFailure(true);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }

        try {
            $contact = \App\Models\Contacts::findOrFail($contactId);

            $contactActivityLog = new \App\Models\ContactActivityLogs();
            $contactActivityLog->status = 'deleted';
            $contactActivityLog->contact_id = $contact->id;
            $contactActivityLog->field_name = null;

            // `old_value` column is varchar(255) so we store limited info to avoid overflow.
            $oldPayload = json_encode([
                'id' => $contact->id,
                'name' => $contact->name,
                'email' => $contact->email,
                'mobile' => $contact->mobile,
            ]);
            $contactActivityLog->old_value = substr($oldPayload, 0, 255);

            $contactActivityLog->new_value = null;
            $contactActivityLog->user_id = auth('api')->user()->id ?? null;
            $contactActivityLog->save();

            $contact->delete();

            return response()->json(['message' => 'Contact details has been deleted.']);

        } catch (\Throwable $th) {
            \Log::error($th);
            return response()->json(['message' => 'Failed to delete contact. Please try again later.', 'error' => $th->getMessage()], 500);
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

        $contactFields = \App\Models\CustomFields::select(['field_name', 'validation_rule'])->get();

    }

    public function importContactCSV (Request $request)
    {

    }

    public function exportContactCSV (Request $request)
    {
        $ruleArr = [
            'filters' => 'array',
            'columns' => 'nullable|array|min:1',
            'contact_ids' => 'nullable'
        ];

        $validator = \Validator::make($request->all(), $ruleArr)
            ->stopOnFirstFailure(true);

        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }

        try{
	                $columns = $request->columns??Schema::getColumnListing('contacts');
	                $filters = $request->filters ?? [];
                ini_set('auto_detect_line_endings', true);
                // header('Content-Type: text/csv');
                // header('Content-Disposition: attachment; filename="contacts.csv"');

                return response()->streamDownload(function () use ($columns, $filters) {
                    $handle = fopen('php://output', 'w');

                    $allowedColumns = [
                        'name', 'email', 'phone','status', 'created_at'
                    ];

                    $columns = array_values(
                        array_intersect($columns, $allowedColumns)
                    );


                    // CSV Header
                    fputcsv($handle, $columns);

	                    \App\Models\Contacts::query()
                            ->select(array_merge(
                                [\DB::raw($this->getContactNameExpression().' as name')],
                                array_diff($columns, ['name'])
                            ))
	                        ->when($filters['search'] ?? null, fn ($q, $v) =>
	                            $q->whereRaw($this->getContactNameExpression().' like ?', ["%$v%"])
	                              ->orWhere('email', 'like', "%$v%")
	                        )
                        ->when($filters['status'] ?? null, fn ($q, $v) =>
                            $q->where('status', $v)
                        )
                        ->when($filters['date_from'] ?? null, fn ($q, $v) =>
                            $q->whereDate('created_at', '>=', $v)
                        )
                        ->when($filters['date_to'] ?? null, fn ($q, $v) =>
                            $q->whereDate('created_at', '<=', $v)
                        )
                        ->when($request->contact_ids ?? null, fn ($q, $ids) =>
                            $q->whereIn('id', $ids)
                        )
	                        ->chunk(100, function ($contacts) use ($handle, $columns) {
                            foreach ($contacts as $contact) {
                                fputcsv($handle, $contact->only($columns));
                            }
                        });

                    fclose($handle);
                }, 'contacts.csv');
        } catch(\Throwable $th){

        }
    }

    
    public function contactActivityLog (Request $request)
    {
        $activityLogs = \App\Models\ContactActivityLogs::select(\DB::raw('contact_activity_logs.status, contact_activity_logs.contact_id,contact_activity_logs.user_id,contact_activity_logs.old_value,contact_activity_logs.new_value,contact_activity_logs.field_name,users.name as user_name,custom_fields.display_text,contact_activity_logs.created_at'))->where('contact_activity_logs.contact_id',$request->id)
                        ->join('users','users.id','=','contact_activity_logs.user_id')
                        ->leftJoin('custom_fields','custom_fields.field_name','=','contact_activity_logs.field_name')
                        ->orderBy('contact_activity_logs.created_at')
                        ->get();

        $contactActivityLogs = $activityLogs->map(function ($activityLog) {
                                    $activityLog->log_date = date('d M, Y',strtotime($activityLog->created_at));
                                    $activityLog->log_time = date('h:i A',strtotime($activityLog->created_at));
                                    return $activityLog;
                                });
                        
        return response()->json(['message'=>'success','data'=>$contactActivityLogs]);

    }
}
