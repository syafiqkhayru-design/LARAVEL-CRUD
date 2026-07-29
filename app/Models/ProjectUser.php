<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectUser extends Model
{
    protected $table = 'project_users';
    protected $primaryKey = 'id_pu';
    public $incrementing = false; // Karena ID berupa string (PU001)
    protected $keyType = 'string';

    protected $fillable = ['id_pu', 'id_project', 'id_user', 'status'];

    // Relasi kembali ke Project & User
    public function project()
    {
        return $this->belongsTo(Project::class, 'id_project', 'id_project');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }
}