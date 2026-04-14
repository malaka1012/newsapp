<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class NewsController extends Controller
{
    public function getNews()
    {
        $response = Http::get('https://api.ucas.edu.ps/site/main/home');

        $data = $response->json();

        return response()->json($data['news']);
    }
}