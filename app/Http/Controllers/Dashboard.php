<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Dashboard extends Controller
{
    public function dash(){

        try {

            $data = DB::select("select json_build_object(
                'pending', (select count(id) from t_documents where r_status = 'pending'),
                'archive', (select count(id) from t_documents where r_status = 'archive'),
                'deleted', (select count(id) from t_documents where r_status = 'deleted'),
                'daly', (select count(id) from t_documents where r_status = 'daly'),
                'active_user', (select count(id) from t_documents where r_status = 'active'),
                'inactive_user', (select count(id) from t_documents where r_status <> 'active')
            )");

            $result = $data[0]->json_build_object;

            return view('pages.dash', ['dash' => json_decode($result)]);


        } catch (\Throwable $e) {
            return $e->getMessage();
        }


    }
}
