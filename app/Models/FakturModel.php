<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Model;

class FakturModel extends Model
{
   use SoftDeletes;
   
   use HasFactory;

   protected $guarded = [];

   protected $table = 'faktur';

   public function customer()
   {
      return $this->belongsTo(CustomerModel::class);
   }

   public function detail()
   {
      return $this->hasMany(DetailFakturModel::class, 'faktur_id');
   }
}
