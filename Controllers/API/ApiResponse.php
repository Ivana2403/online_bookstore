<?php 
namespace App\Controllers\API;  

class ApiResponse {


    private $data; 
    private $code; 
    private $message;
    public function __construct(array $data, string $message = '', int $code = 200) {

        $this->data = $data; 
        $this->code = $code; 
        $this->message = $message;
    } 

    public function send() {

        http_response_code($this->code); 
        header('Content-Type: app/json'); 
        echo json_encode($this->data); 
        exit;
    }

}