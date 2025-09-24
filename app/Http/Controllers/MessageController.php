<?php
namespace App\Http\Controllers;

    use App\Models\Message; 
    use Illuminate\Http\Request;

    class MessageController extends Controller
    {
        public function index()
        {
            $messages = Message::all(); // Retrieve all records from the 'posts' table
            return view('messages.index', compact('messages')); // Pass the data to the view
        }

    public function store(Request $request)
    {
       $validated = $request->validate([
          'name' => 'required|string|max:255',
          'email' => 'required|email|max:255',
         'message' => 'required|string',
      ]);
        try {
        Message::create($validated);
        return redirect()->back()->with('success', 'Message saved successfully!');
        } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }
    }
 