<?php

namespace Modules\Messages\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Messages\Models\Message;

class MessageController extends Controller
{
    public function index()
    {
        $messages = Message::with('subject')->latest()->paginate(10);
        return view('messages::index', compact('messages'));
    }

    public function show($id)
    {
        $message = Message::with('subject')->findOrFail($id);
        if (!$message->is_read) {
            $message->update(['is_read' => true]);
        }
        return view('messages::show', compact('message'));
    }

    public function destroy($id)
    {
        $message = Message::findOrFail($id);
        $message->delete();
        return redirect()->route('messages.index')->with('success', 'Message deleted successfully.');
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject_id' => 'required|exists:subjects,id',
            'message' => 'required|string',
        ]);

        Message::create($request->all());

        return redirect()->back()->with('success', 'Thank you for your message. We will get back to you soon.');
    }
}
