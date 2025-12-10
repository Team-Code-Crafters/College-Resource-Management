<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resource extends Model
{
    protected $primaryKey='resourceid';
    protected $fillable=['name','categoryid','image1','image2'];
    use HasFactory;
    public function category()
    {
        return $this->belongsTo(Category::class,'categoryid','categoryid');
    }
}
