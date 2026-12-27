<?php

namespace App\Http\Controllers;

use App\Services\BotService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function ask(Request $request, BotService $bot): JsonResponse
    {
        $data = $request->validate(['text' => 'required|string|max:200']);

        return response()->json($bot->handle($request->user(), $data['text']));
    }

    public function confirm(Request $request, BotService $bot): JsonResponse
    {
        $data = $request->validate(['id' => 'required|string|max:20']);

        return response()->json($bot->confirm($request->user(), $data['id']));
    }

    public function cancel(Request $request, BotService $bot): JsonResponse
    {
        $data = $request->validate(['id' => 'required|string|max:20']);

        return response()->json($bot->cancel($data['id']));
    }
}
