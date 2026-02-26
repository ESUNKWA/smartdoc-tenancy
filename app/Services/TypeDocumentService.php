<?php   
namespace App\Services;

use App\Models\TypeDocument;

class TypeDocumentService{

    public function getAll(){
        try {
            $typedocd = TypeDocument::all();
            return $typedocd;
        } catch (\Throwable $th) {
            throw $th;
        }
        
    }

}