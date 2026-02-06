<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class VerificationSMSController extends Controller
{
    public function send()
    {
        Http::post('https://api.smsprovider.com/send',[
            'messages' => [
                'from' => 'treinaweb',
            ]
         ] );
    }
}
