<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class MainController extends Controller
{
    public function home(): View
    {
        $data = [
            'value4' => 'Valor de varivael definida no controller'
        ];

        return view('home')->with($data);
    }

    public function showClients(): View
    {
        $clients = [
            ['id' => 1, 'name' => 'Client 1', 'phone' => '123-456-7890'],
            ['id' => 2, 'name' => 'Client 2', 'phone' => '987-654-3210'],
            ['id' => 3, 'name' => 'Client 3', 'phone' => '555-555-5555'],
            ['id' => 4, 'name' => 'Client 4', 'phone' => '111-222-3333'],
            ['id' => 5, 'name' => 'Client 5', 'phone' => '444-444-4444'],
        ];

        return view('clients', compact('clients'));
    }
}
