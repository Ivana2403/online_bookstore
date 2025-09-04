<?php
namespace App\Controllers\API;

use App\Models\BookModel; 
use App\Models\GenreModel;  

class BookApiController extends BaseApiController {
 
    private $bookModel; 
    private $genreModel; 
   
    public function __construct(BookModel $bookModel, GenreModel $genreModel) {
        $this->bookModel = $bookModel; 
        $this->genreModel = $genreModel; 
    } 

    // GET /api/books
    public function index() {
        $books = $this->bookModel->getAll(); 
        return $this->success($books);
    } 

    // GET /api/books/{id}
    public function show($id) {
        $book = $this->bookModel->getById($id); 
        return $book 
            ? $this->success($book) 
            : $this->error("Book not found", 404);
    } 

    // DELETE /api/books/{id}
    public function delete($id) {
        $deleted = $this->bookModel->deleteById($id); 
        return $deleted 
            ? $this->success(null, "Book deleted") 
            : $this->error("Book not found", 404);
    } 
}
