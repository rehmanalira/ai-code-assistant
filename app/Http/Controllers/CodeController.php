<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CodeController extends Controller
{





    public function analyze(Request $request)
    {
        $code = $request->input('code');
        $action = $request->input('action'); // explain | refactor | optimize

        $prompt = "
You are a senior software engineer.

Analyze the code below and return:

1. Simple explanation (beginner friendly)
2. Refactored version (if needed)
3. Complexity (Big-O if possible)
4. Best practice improvements

Code:
$code
";

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('OPENROUTER_API_KEY'),
            'Content-Type' => 'application/json',
        ])->post('https://openrouter.ai/api/v1/chat/completions', [
            'model' => 'openai/gpt-3.5-turbo',
            'messages' => [
                [
                    'role' => 'user',
                    'content' => $prompt
                ]
            ]
        ]);

        return $response->json();
    }
}
