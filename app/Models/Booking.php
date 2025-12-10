<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $primaryKey = "bookingid";
    protected $fillable = ['resourceid','customerid','bookingdate','session','requireddate','purpose','brochure','departmentid','description','status','remark'];
    use HasFactory;
    public function resource()
    {
        return $this->belongsTo( Resource::class,'resourceid','resourceid');
    }
    public function customer()
    {
        return $this->belongsTo( Customer::class,'customerid','customerid');
    }
    
    
}
