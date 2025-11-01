<?php
namespace App\Models;

use App\Models\CRUD;

class Formateur extends CRUD
{
    protected string $table = 'formateur';
    protected string $primaryKey = 'id';
    protected array $fillable = ['nom', 'email', 'specialite'];
}
?>