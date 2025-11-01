<?php
namespace App\Models;

use App\Models\CRUD;

class Cours extends CRUD
{
    protected string $table = 'cours';
    protected string $primaryKey = 'id';
    protected array $fillable = ['titre', 'description', 'duree', 'formateur_id'];
}
?>