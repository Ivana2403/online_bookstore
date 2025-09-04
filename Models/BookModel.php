<?php  
    namespace App\Models;

    use App\Core\Model; 
    use App\Core\Field; 
    use App\Validators\DateTimeValidator; 
    use App\Validators\NumberValidator; 
    use App\Validators\StringValidator; 

    use PDO;

    
    class BookModel extends Model { 
    
        protected function getFields() {
            return [
                'book_id'  => new Field(
                    (new NumberValidator())
                        ->setInteger() 
                        ->setUnsigned() 
                        ->setMaxIntegerDigits(11), 
                    false
                ), 
                'created_at' => new Field(new DateTimeValidator(), false), 
                'updated_at' => new Field(new DateTimeValidator(), false), 
                'customer_id'  => new Field(
                    (new NumberValidator())
                        ->setInteger()
                        ->setUnsigned()
                        ->setMaxIntegerDigits(11)
                ), 
                'genre_id'  => new Field(
                    (new NumberValidator())
                        ->setInteger()
                        ->setUnsigned()
                        ->setMaxIntegerDigits(11)
                ), 
                'title'   => new Field(
                    (new StringValidator())
                        ->setMinLength(1)
                        ->setMaxLength(255)
                ), 
                'description' => new Field(new StringValidator()), 
                'cover_image'  => new Field(
                    (new StringValidator())
                        ->setMaxLength(255)
                )
            ];
        } 
    
    
        public function getAllBooksByCustomerId(int $customerId): array {
            return $this->getAllByFieldName('customer_id', $customerId);
        } 
    
        public function getAllBooksByGenreID(int $genreId): array {
            $pdo = $this->getDatabaseConnection()->getConnection();  
    
            $sql = 'SELECT 
                        `book`.`book_id`, 
                        `book`.`title`,
                        `book`.`description`,
                        `book`.`created_at`, 
                        `customer`.`username` 
                    FROM book 
                        JOIN customer ON `book`.`customer_id` = `customer`.`customer_id` 
                    WHERE book.genre_id = ? 
                    ORDER BY `book`.`created_at` DESC'; 
    
            $prep = $pdo->prepare($sql);  
    
            $items = []; 
            if ($prep && $prep->execute([$genreId])) {
                $items = $prep->fetchAll(PDO::FETCH_OBJ);
            } 
    
            return $items;
        } 
    
        public function getBookByIdWithDetails(int $bookId) {
            $pdo = $this->getDatabaseConnection()->getConnection();   
    
            $sql = 'SELECT
                        `book`.*, 
                        `customer`.`username`, 
                        `customer`.`email`, 
                        `genre`.`name` as genre_name 
                    FROM book 
                        JOIN customer ON `book`.`customer_id` = `customer`.`customer_id` 
                        JOIN genre ON `book`.`genre_id` = `genre`.`genre_id`  
                    WHERE book.book_id = ?'; 
    
            $prep = $pdo->prepare($sql); 
            $item = null; 
    
            if ($prep && $prep->execute([$bookId])) {
                $item = $prep->fetch(PDO::FETCH_OBJ);
            } 
    
            return $item;
        } 
    
        public function getRecentBooks(int $limit = 10): array {
            $pdo = $this->getDatabaseConnection()->getConnection();   
    
            $sql = 'SELECT
                        `book`.`book_id`,
                        `book`.`title`,
                        `book`.`created_at`,
                        `customer`.`username`, 
                        `genre`.`name` as genre_name  
                    FROM book 
                        JOIN customer ON `book`.`customer_id` = `customer`.`customer_id`  
                        JOIN genre ON `book`.`genre_id` = `genre`.`genre_id` 
                    ORDER BY `book`.`created_at` DESC 
                    LIMIT ?';
    
            $prep = $pdo->prepare($sql);  
            $items = [];  
    
            if ($prep && $prep->execute([$limit])) {
                $items = $prep->fetchAll(PDO::FETCH_OBJ);
            } 
    
            return $items;
        } 
    }
    