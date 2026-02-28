<?php   
namespace App\Services;

use App\Models\TypeDocument;

class TypeDocumentService{

    public function getAll(){
        try {
            $type_documents = TypeDocument::all();
            return $type_documents;
        } catch (\Throwable $th) {
            throw $th;
        }
        
    }

    public function findOne($idTypeDocument)
    {
        try {

            $type_document = TypeDocument::find($idTypeDocument);
            return $type_document;

        } catch (\Throwable $th) {
            throw $th;
        }
    }

}