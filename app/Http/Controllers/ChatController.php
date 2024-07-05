<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp\Client;
// use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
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

  
    
    public function chat(Request $request)
    {
        $input ='hi';
        
        try {
            $response = OpenAI::create()->completion([
                'model' => 'text-davinci-003',
                'prompt' => $input,
                'max_tokens' => 50,
            ]);
    
            return response()->json([
                'message' => $response['choices'][0]['text']
            ]);
        } catch (\Exception $e) {
            Log::error('Error generating response from OpenAI: ' . $e->getMessage());
            return response()->json(['error' => 'Unable to fetch response from OpenAI'], 500);
        }
    }
    
}