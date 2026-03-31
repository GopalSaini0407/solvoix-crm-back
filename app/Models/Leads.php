<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Leads extends Model
{
    protected $fillable = ['contact_id','lead_stage_id','lead_source_id','currency','lead_value','message'];

    public function contact() {
        return $this->belongsTo(\App\Models\Contacts::class,'contact_id');
    }

    public function leadStage() {
        return $this->belongsTo(\App\Models\LeadStages::class,'lead_stage_id');
    }

    public function leadSource() {
        return $this->belongsTo(\App\Models\LeadChannels::class,'lead_source_id');
    }

    public function customFields() {
        return $this->hasMany(\App\Models\LeadCustomFieldValue::class,'lead_id');
    }
}
