<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;
    protected $fillable = [];
    protected $guarded = [];
    public $timestamps = false;
    public function plans()
    {
        return $this->belongsTo(MembershipPlan::class, 'plan_id', 'id');
    }
    public function userActivity()
    {
        return $this->hasOne(UserActivity::class,'user_id'); // Or belongsTo if the relationship is reversed
    }

    public function membershipPlan()
    {
        return $this->belongsTo(MembershipPlan::class,'plan_id'); // Or hasOne if the relationship is reversed
    }
    
    public function profileViews()
    {
        return $this->hasMany(ProfileViewed::class, 'member_id');
    }
    
    public function viewedContacts()
    {
        return $this->hasMany(ViewedContact::class, 'member_id');
    }
}
