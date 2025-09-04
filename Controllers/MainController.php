<?php 
namespace App\Controllers; 

class MainController extends \App\Core\Controller  { 

    public function home(): void {

       
        $genreModel = new \App\Models\GenreModel($this->getDatabaseConnection());
        $genres = $genreModel->getAll();


     
        $this->set("genres", $genres);
    }

}
