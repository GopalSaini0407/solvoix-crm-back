<?php

namespace App\Http\Controllers\Api\v1\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class LeadChannelsController extends Controller
{
    public function getLeadChannels (Request $request)
    {
        try{
                return response()->json(['message' => 'Your request processed successfully.','data'=>\App\Models\LeadChannels::orderBy('channel')->get()]);

        } catch (\Throwable $th) {
                \Log::error($th);
                return response()->json(['message' => 'Failed to process your request. Please try again later.'], 422);
            }
    }

    public function postAddLeadChannel (Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'channel' => 'required|string|unique:lead_channels',
        ])
            ->stopOnFirstFailure(true);
        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }

        try{

            $dataObj = \MyHelper::objFromPost(['channel']);

            $leadChannel = new \App\Models\LeadChannels();
            $leadChannel->channel = $dataObj->channel;
            $leadChannel->save();

            return response()->json(['message' => 'Success']);


        } catch (\Throwable $th) {
                \Log::error($th);
                return response()->json(['message' => 'Failed to process your request. Please try again later.'], 422);
        }
    }
    
    public function postUpdateLeadChannel (Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'channel' => 'required|string|unique:lead_channels,id,'.$request->id,
        ])
            ->stopOnFirstFailure(true);
        if ($validator->fails()) {
            return response()->json(['message' => $validator->errors()->first()], 422);
        }

        try{

            $dataObj = \MyHelper::objFromPost(['channel']);
            $leadChannel = \App\Models\LeadChannels::findOrFail($request->id);
            $leadChannel->channel = $dataObj->channel;
            $leadChannel->save();

            return response()->json(['message' => 'Success']);


        } catch (\Throwable $th) {
                \Log::error($th);
                return response()->json(['message' => 'Failed to process your request. Please try again later.'], 422);
        }
    }

}

