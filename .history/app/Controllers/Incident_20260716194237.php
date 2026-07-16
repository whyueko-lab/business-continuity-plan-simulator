<?php

namespace App\Controllers;

class Incident extends BaseController
{

    public function internet()
    {
        helper('bcp');

        session()->set([
            'internet'=>'Offline',
            'incident'=>true
        ]);

        saveIncident(
            'Internet Down',
            'Mengaktifkan koneksi ISP cadangan',
            'Active'
        );

        return redirect()->to('/');
    }

    public function server()
    {
        helper('bcp');

        session()->set([
            'server'=>'Down',
            'database'=>'Offline',
            'incident'=>true
        ]);

        saveIncident(
            'Server Down',
            'Mengaktifkan server cadangan',
            'Active'
        );

        return redirect()->to('/');
    }

    public function power()
    {
        helper('bcp');

        session()->set([
            'office'=>'Power Failure',
            'incident'=>true
        ]);

        saveIncident(
            'Power Failure',
            'UPS dan Generator diaktifkan',
            'Active'
        );

        return redirect()->to('/');
    }

    public function recover()
    {
        helper('bcp');

        session()->set([
            'server'=>'Running',
            'database'=>'Connected',
            'internet'=>'Connected',
            'office'=>'Open',
            'incident'=>false
        ]);

        saveIncident(
            'Recovery',
            'Sistem kembali normal',
            'Recovered'
        );

        return redirect()->to('/');
    }

}