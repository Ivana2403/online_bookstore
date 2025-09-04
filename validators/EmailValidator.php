<?php 
    namespace App\Validators; 

    class EmailValidator extends StringValidator {

        public function __construct() {


            parent::__construct(); 
            $this->setMinLength(5); //a@b.c 
            $this->setMaxLength(255);
        } 

        public function isValid(string $value):bool {


            if(!parent::isValid($value)){

                return false;
            } 

            if(!filter_var($value, FILTER_VALIDATE_EMAIL)){

                return false;
            } 

            $parts = explode('@', $value); 
            if(count($parts) !== 2){

                return false;
            } 

            $domain = $parts[1]; 

            if(strpos($domain, '.') === false){

                return false;
            } 
            return true;
        }


    } 


