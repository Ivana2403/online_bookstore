<?php
namespace App\Controllers\API;

use App\Models\BookModel;   
use App\Models\CustomerModel; 
use App\Models\ReviewModel;

class ReviewApiController extends BaseApiController {

    private $reviewModel; 
    private $bookModel; 
    private $customerModel; 

    public function __construct(ReviewModel $reviewModel, BookModel $bookModel, CustomerModel $customerModel) {
        $this->reviewModel = $reviewModel; 
        $this->bookModel = $bookModel; 
        $this->customerModel = $customerModel; 
    } 

    // GET /api/books/{bookId}/reviews
    public function index($bookId) {
        if (!$this->bookModel->getById($bookId)) {
            return $this->error('Book not found', 404);
        } 

        $reviews = $this->reviewModel->getAllByBookID($bookId); 
        return $this->success($reviews);
    } 

    // DELETE /api/reviews/{id}
    public function delete($id) {
        $deleted = $this->reviewModel->deleteById($id); 
        return $deleted 
            ? $this->success(null, "Review deleted") 
            : $this->error("Review not found", 404);
    } 
}
