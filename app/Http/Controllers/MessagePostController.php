<?php

namespace App\Http\Controllers;

use App\Events\PostedMessage;
use Illuminate\Http\Request;

class MessagePostController extends Controller
{
    function postMessage(Request $request){
        event(new PostedMessage($request->id));
    }
}
