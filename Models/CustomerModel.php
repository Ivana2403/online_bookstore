<?php  
namespace App\Models;

use App\Core\Model; 
use App\Core\Field; 
use App\Validators\DateTimeValidator; 
use App\Validators\NumberValidator; 
use App\Validators\EmailValidator; 
use App\Validators\StringValidator;

class CustomerModel extends Model {

    protected function getFields() {
        return [
            'customer_id' => new Field(
                (new NumberValidator())
                    ->setInteger() 
                    ->setUnsigned() 
                    ->setMaxIntegerDigits(11), 
                false
            ),
            'created_at' => new Field(new DateTimeValidator(), false), 

            'username' => new Field(
                (new StringValidator())
                    ->setMinLength(1) 
                    ->setMaxLength(64)
            ), 
            
            'password' => new Field(
                (new StringValidator())
                    ->setMinLength(1) 
                    ->setMaxLength(128)
            ), 

            'email' => new Field(new EmailValidator()), 

            'forename' => new Field(
                (new StringValidator()) 
                    ->setMinLength(1)
                    ->setMaxLength(255)   // u bazi VARCHAR(255)
            ), 

            'surname' => new Field(
                (new StringValidator())
                    ->setMinLength(1)
                    ->setMaxLength(255)   // u bazi VARCHAR(255)
                    )
                ];
            }
        }