<?php 
namespace App\Controllers;  

class GenreController extends \App\Core\Controller { 

    public function show($id) {

        // 1. Uzimamo žanr po ID-u
        $genreModel = new \App\Models\GenreModel($this->getDatabaseConnection());  
        $genre = $genreModel->getById($id); 

        if (!$genre) { 
            header('Location: /');
            exit;           
        }

        $this->set("genre", $genre);

        // 2. Uzimamo sve knjige koje pripadaju tom žanru
        $bookModel = new \App\Models\BookModel($this->getDatabaseConnection()); 
        $booksInGenre = $bookModel->getAllByGenreID($id); 

        $this->set("booksInGenre", $booksInGenre);
    }

}
