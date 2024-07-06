<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp\Client;
// use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use GuzzleHttp\Exception\RequestException;

use OpenAI;
class ChatController extends Controller
{
    protected $openAIKey;
    protected $openAIEndpoint;

    // public function __construct()
    // {
    //     $this->openAIKey = env('OPENAI_API_KEY');
    //     $this->openAIEndpoint = 'https://api.openai.com/v1/completions';
    // }

  
    protected $httpClient;
   
    public function __construct()
    {
        $this->httpClient = new Client([
            'base_uri' => 'https://api.openai.com/v1/',
            'headers' => [
                'Authorization' => 'Bearer ' . env('CHATGPT_API_KEY'),
                'Content-Type' => 'application/json',
            ],
        ]);
    }
    public function chat($title)
    {
        // $message = request()->input('title');
        try {
            $response = $this->httpClient->post('chat/completions', [
                'json' => [
                    'model' => 'gpt-3.5-turbo',
                    'messages' => [
                        ['role' => 'system', 'content' => 'You are a helpful assistant.'],
                        ['role' => 'user', 'content' => 'Please summarize the book titled: ' . $title . ' in only Arabic and in no more than 2 pages.'],
                    ],
                ],
            ]);

            // $responseBody = json_decode($response->getBody(), true);
            // return $responseBody['choices'][0]['message']['content'] ?? 'No response from API';

            $responseBody = json_decode($response->getBody(), true);
            $summary = $responseBody['choices'][0]['message']['content'] ?? 'No response from API';
            
            return view('summary', compact('title', 'summary'));
        } catch (RequestException $e) {
            
                return 'Error: ' . $e->getMessage();
        }
    }
    
}