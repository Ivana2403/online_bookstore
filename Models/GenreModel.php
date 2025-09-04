<?php  
    namespace App\Models;

    use App\Core\Model; 
    use App\Core\Field; 
    use App\Validators\DateTimeValidator; 
    use App\Validators\NumberValidator; 
    use App\Validators\EmailValidator; 
    use App\Validators\BitValidator; 
    use App\Validators\StringValidator;


class GenreModel extends Model { 

    protected function getFields() {

        return [

            'genre_id' => new Field( 
                (new NumberValidator()) 
                    ->setInteger() 
                    ->setUnsigned()
                    ->setMaxIntegerDigits(11), 
                false
            ), 

            'name'  => new Field(
                (new StringValidator()) 
                    ->setMinLength(1) 
                    ->setMaxLength(255)   // u bazi je VARCHAR(255)
            )

        ];
    }

}


       
        
    