<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable = [
        'lead_uid',
        'created_by',
        'assigned_to',
        'assigned_by',
        'business_name',
        'contact_person',
        'mobile_number',
        'whatsapp_number',
        'email',
        'city',
        'service_required',
        'lead_source',
        'budget',
        'current_status',
        'next_follow_up_date',
        'deal_value',
        'commission',
        'remarks',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function assigner()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function timelines()
    {
        return $this->hasMany(LeadTimeline::class)->latest();
    }

    public function notes()
    {
        return $this->hasMany(LeadNote::class)->latest();
    }
    
    
    
    
}