<?php
namespace App\Models;

use App\Models\CRUD;

class Inscription extends CRUD
{
    protected string $table = 'inscription';
    protected string $primaryKey = 'id';
    protected array $fillable = ['etudiant_id', 'cours_id', 'date_inscription'];
}
?>