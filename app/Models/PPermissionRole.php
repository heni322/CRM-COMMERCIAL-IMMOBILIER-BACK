<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PPermissionRole extends Model
{
    use HasFactory;
    protected $fillable=[
        'p_permission_id',
        'p_role_id',
        'spatie_permission_id'
    ];
    public function permission(){
      return  $this->belongsTo(PPermission::class,'p_permission_id');
    }
}
