<?php
namespace App\Controllers\API;

use App\Models\CustomerModel;

class CustomerApiController extends BaseApiController {

    private $customerModel; 

    public function __construct(CustomerModel $customerModel) {
        $this->customerModel = $customerModel;
    } 

    // GET /api/customers
    public function index() {
        $customers = $this->customerModel->getAll(); 
        return $this->success($customers);
    } 

    // GET /api/customers/{id}
    public function show($id) {
        $customer = $this->customerModel->getById($id); 
        return $customer ? $this->success($customer) : $this->error("Customer not found", 404);
    } 

    // DELETE /api/customers/{id}
    public function delete($id) {
        $deleted = $this->customerModel->deleteById($id); 
        return $deleted ? $this->success(null, 'Customer deleted') : $this->error("Customer not found", 404);
    }
}

