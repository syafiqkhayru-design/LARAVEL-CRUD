<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $table = 'projects';
    protected $primaryKey = 'id_project';
    public $incrementing = false; // Karena ID berupa string (PJ001)
    protected $keyType = 'string';

    protected $fillable = ['id_project', 'nama_project', 'deadline'];

    // Relasi ke ProjectUser
    public function projectUsers()
    {
        return $this->hasMany(ProjectUser::class, 'id_project', 'id_project');
    }
}