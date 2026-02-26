<?php   
namespace App\Services;
use App\Models\Service;

class ServiceService{

    public function getAllServices(){
        try {
            $services = Service::all();
            return $services;
        } catch (\Throwable $th) {
            throw $th;
        }
        
    }

}