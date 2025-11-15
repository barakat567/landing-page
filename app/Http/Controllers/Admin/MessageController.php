<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;

class MessageController extends Controller
{
    public function index()
    {
        $messages = Message::latest()->get();
        return view('admin.message.index', compact('messages'));
    }

    public function destroy($id)
    {
        $msg = Message::findOrFail($id);
        $msg->delete();
        return redirect()->back()->with('success', 'Message deleted successfully.');
    }
}
