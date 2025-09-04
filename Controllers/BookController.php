<?php 
namespace App\Controllers;  

class BookController extends \App\Core\Controller { 

    public function show($id) {
        // Prethodno: PostModel -> sada: BookModel
        $bookModel = new \App\Models\BookModel($this->getDatabaseConnection()); 
        $book = $bookModel->getByID($id); 

        if (!$book) { 
            header('Location: /');
            exit;           
        }

        $this->set("book", $book); 

        // Prethodno: CommentModel -> sada: ReviewModel
        $reviewModel = new \App\Models\ReviewModel($this->getDatabaseConnection()); 
        $reviews = $reviewModel->getAllByBookID($id); 

        $this->set("reviews", $reviews);
    }

}
