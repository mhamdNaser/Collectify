<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Project extends Model {
 protected $fillable=['name','design'];
 protected function casts(): array {return ['design'=>'array'];}
}
