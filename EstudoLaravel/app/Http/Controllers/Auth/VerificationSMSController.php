<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class VerificationSMSController extends Controller
{
    public function send()
    {
       $response = Http::withHeaders([
            'Authorization' => 'App VPbkQVOw8IKD9I40AF2iZd7yktuO74gFyRkX9YMFy7aUv15Y4tAroH6mlOGlbQo1'
        ])->post('https://api.smsprovider.com/send',[
            'messages' => [
                'from' => 'treinaweb',
                'destinations' => [
                    'to' => '5511999999999'
                ],
                'text' => 'Seu código de verificação é: 123456'
            ]
         ] );

         dd($response->successful());
    }
}
