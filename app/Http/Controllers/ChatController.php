<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Chat;
use App\Models\Message;

class ChatController extends Controller
{

    public function index()
    {
        return view('ai.index');
    }


    // Send Message + AI Reply
    public function chat(Request $request)
    {

        $request->validate([
            'message' => 'required|string'
        ]);


        // Current chat check karo
       if ($request->chat_id) {

    $chat = Chat::find($request->chat_id);

    if (!$chat) {
        $chat = Chat::create([
            'user_id' => auth()->id(),
            'title' => substr($request->message, 0, 30),
        ]);
    }

    // Agar title "New Chat" hai to pehle message se update kar do
    if ($chat->title === 'New Chat') {
        $chat->update([
            'title' => substr($request->message, 0, 30),
        ]);
    }

} else {

    $chat = Chat::create([
        'user_id' => auth()->id(),
        'title' => substr($request->message, 0, 30),
    ]);

}



        // User message save
        Message::create([

            'chat_id' => $chat->id,

            'message' => $request->message,

            'role' => 'user'

        ]);




        // Groq API
        $response = Http::withHeaders([

            'Authorization' => 'Bearer '.env('GROQ_API_KEY'),

            'Content-Type' => 'application/json'

        ])->post(

            'https://api.groq.com/openai/v1/chat/completions',

            [

                'model' => 'llama-3.3-70b-versatile',

                'messages' => [

                    [

                        'role'=>'user',

                        'content'=>$request->message

                    ]

                ]

            ]

        );




        if(!$response->successful()){

            return response()->json([

                'error'=>$response->body()

            ],500);

        }




        $reply = $response->json()
        ['choices'][0]['message']['content']
        ?? 'No response';





        // AI message save
        Message::create([

            'chat_id'=>$chat->id,

            'message'=>$reply,

            'role'=>'assistant'

        ]);




        return response()->json([

            'reply'=>$reply,

            'chat_id'=>$chat->id

        ]);

    }





    // Sidebar History
    public function history()
    {

        return response()->json(

            Chat::latest()->get()

        );

    }





    // Create New Chat
    public function newChat()
    {

       $chat = Chat::create([
    'user_id' => auth()->id(),
    'title' => 'New Chat',
]);

        return response()->json([

            'id'=>$chat->id

        ]);

    }





    // Open Old Chat
    public function loadChat($id)
    {

        $chat = Chat::with('messages')
        ->findOrFail($id);


        return response()->json($chat);

    }
public function deleteChat($id)
{
    $chat = Chat::findOrFail($id);

    $chat->delete();

    return response()->json([
        'success' => true
    ]);
}

}