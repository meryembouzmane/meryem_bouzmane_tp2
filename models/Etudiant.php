<?php
namespace App\Models;

use App\Models\CRUD;

class Etudiant extends CRUD{
    protected string $table = 'etudiant';
    protected string $primaryKey = 'id';
    protected array $fillable = ['nom', 'email', 'niveau'];

}
?>