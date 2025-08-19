<?php

namespace App\Http\Controllers\Api\v1\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class LeadsController extends Controller
{
    public function getLeads (Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'stages' => 'nullable|array',
            'source' => 'nullable|array',
            'assigned_to' => 'nullable|array',
            'value_range' => 'nullable|in:Low,Medium,High',
            'date_range' => 'nullable',
        ])
            ->stopOnFirstFailure(true);
        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }
        
        try {

                $leads = \App\Models\Leads::whereIn('user_id',$teamMembers)->orderBy('created_at','desc');

                if(!blank($request->stages))
                    $leads->whereIn('lead_stage',$request->stages);

                if(!blank($request->source))
                    $leads->whereIn('lead_source',$request->source);

                if(!blank($request->value_range))
                {
                    $valueRange = ['Low'=>[0,50000],'Medium'=>[50001,100000],'High'=>[100001,100000000]];
                    $leads->whereBetween('lead_value',$valueRange[$request->value_range]);
                }



                return response()->json(['message' => 'Your request processed successfully.']);

            } catch (\Throwable $th) {
                \Log::error($th);
                return response()->json(['message' => 'Failed to process your request. Please try again later.'], 422);
            }
    }

}

