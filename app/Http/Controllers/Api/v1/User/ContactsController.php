<?php

namespace App\Http\Controllers\Api\v1\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class ContactsController extends Controller
{
    public function getContacts (Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'page' => 'required|numeric|min:1',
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
        $contactFormFields = [['id'=>null,'field_name'=>'name','field_type'=>'String','display_text'=>'Full Name','field_options'=>NULL,'is_required'=>1,'is_multiple'=>0,'placeholder'=>'Enter Contact Full Name','table_name'=>NULL,'table_column'=>NULL,'field_group'=>'Contact Details','priority'=>1],['id'=>null,'field_name'=>'email','field_type'=>'String','display_text'=>'Email','field_options'=>NULL,'is_required'=>1,'is_multiple'=>0,'placeholder'=>'Enter Valid Email','table_name'=>NULL,'table_column'=>NULL,'field_group'=>'Contact Details','priority'=>2],['id'=>null,'field_name'=>'mobile','field_type'=>'String','display_text'=>'Mobile','field_options'=>NULL,'is_required'=>1,'is_multiple'=>0,'placeholder'=>'Enter Mobile','table_name'=>NULL,'table_column'=>NULL,'field_group'=>'Contact Details','priority'=>3]];

        $contactFormCustomFields = \App\Models\CustomFields::select('id','field_name','field_type','display_text','field_options','is_required','is_multiple','placeholder','table_name','table_column','field_group','priority')->where('field_for','Contacts')->get()->toArray();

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

        $contactFields = \App\Models\CustomFields::select(['field_name', 'validation_rule'])->where('field_for','Contacts')->get();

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

