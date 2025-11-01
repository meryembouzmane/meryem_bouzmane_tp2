<?php 
namespace App\Controllers;

use App\Models\Formateur;
use App\Providers\View;
class FormateurController {
public function index(): void {
    $model = new Formateur();
    $formateurs = $model->select();

    View::render('formateur/index', ['formateurs' => $formateurs]);
    }
}
?>