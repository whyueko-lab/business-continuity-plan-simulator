<?php

namespace App\Controllers;

class History extends BaseController
{
    public function index()
    {
        $db = db_connect();

        $history = $db->table('incident_history')
                      ->orderBy('id','DESC')
                      ->get()
                      ->getResult();

        return view('history/index',[
            'history'=>$history
        ]);
    }
}