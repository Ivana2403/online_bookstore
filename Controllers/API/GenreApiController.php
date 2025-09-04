<?php
namespace App\Controllers\API;

use App\Models\GenreModel;   

class GenreApiController extends BaseApiController {

    private $genreModel; 

    public function __construct(GenreModel $genreModel) {
        $this->genreModel = $genreModel;
    } 

    // GET /api/genres
    public function index() {
        $genres = $this->genreModel->getAll(); 
        return $this->success($genres);
    } 

    // GET /api/genres/{id}
    public function show($id) {
        $genre = $this->genreModel->getById($id); 
        return $genre 
            ? $this->success($genre) 
            : $this->error('Genre not found', 404);
    }
}





