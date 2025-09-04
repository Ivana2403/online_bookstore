<?php  
namespace App\Models;

use App\Core\Model; 
use App\Core\Field; 
use App\Validators\DateTimeValidator; 
use App\Validators\NumberValidator; 
use App\Validators\StringValidator;
use PDO;

class ReviewModel extends Model { 

    protected function getFields() {
        return [
            'review_id' => new Field(
                (new NumberValidator())
                    ->setInteger()
                    ->setUnsigned() 
                    ->setMaxIntegerDigits(11), 
                false
            ), 
            'created_at' => new Field(new DateTimeValidator(), false), 
            'customer_id'  => new Field(
                (new NumberValidator()) 
                    ->setInteger()
                    ->setUnsigned()
                    ->setMaxIntegerDigits(11)
            ), 
            'book_id'  => new Field(
                (new NumberValidator()) 
                    ->setInteger()
                    ->setUnsigned()
                    ->setMaxIntegerDigits(11)
            ), 
            'content'   => new Field(new StringValidator())
        ];
    } 

    public function getAllByBookID(int $bookId): array {
        $pdo = $this->getDatabaseConnection()->getConnection();  

        $sql = 'SELECT 
                    `review`.`review_id`, 
                    `review`.`content`,
                    `review`.`created_at`,
                    `customer`.`customer_id`,
                    `customer`.`username`,  
                    `customer`.`email`
                FROM review
                    JOIN customer ON `review`.`customer_id` =  `customer`.`customer_id` 
                WHERE review.book_id = ? 
                ORDER BY `review`.`created_at` DESC'; 

        $prep = $pdo->prepare($sql);  

        $items = []; 

        if ($prep && $prep->execute([$bookId])) {
            $items = $prep->fetchAll(PDO::FETCH_OBJ);
        } 

        return $items;
    }
}
