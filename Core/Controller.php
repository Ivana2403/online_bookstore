<?php 
    namespace App\Core; 

    use App\Core\Session\Session;
    class Controller {

        private $dbc; 
        private $data = [];  

        private $localSession;
        final public function __construct(\App\Core\DatabaseConnection &$dbc) { 
            $this->dbc = $dbc;  
        } 

        final public function getDatabaseConnection () : \App\Core\DatabaseConnection { 

            return $this->dbc;
        }   

        public function setSession(Session &$session) {

            $this->localSession = $session;
        } 

        public function &getSession() :Session {
            return $this->localSession;

        }



        final protected function set(string $name, $value):bool { 
            
            $result = false; 
            if (preg_match('/^[a-z][a-z0-9]+(?:[A-Z][a-z0-9]+)*$/', $name)) {

                $this->data[$name] = $value;
            } 
            return $result;


        } 

        final public function getData() :array { 

            return $this->data; 
        }

    }