<?php

namespace App\Http\Controllers;

use App\Models\ChatLog;

class AdminChatLogController extends Controller
{
    public function index()
    {
        $logs = ChatLog::latest('id')->limit(200)->get();

        return view('admin.chat-logs', compact('logs'));
    }
}
