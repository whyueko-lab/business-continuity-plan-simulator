<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        if(session()->get('server')==null){

            session()->set([

                'server'=>'Running',

                'database'=>'Connected',

                'internet'=>'Connected',

                'office'=>'Open',

                'incident'=>false

            ]);

        }

        return view('dashboard');
    }
}