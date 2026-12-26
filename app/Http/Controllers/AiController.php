<?php

namespace App\Http\Controllers;

use App\Exceptions\GroqException;
use App\Models\ChatTurn;
use App\Services\StudyAssistant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AiController extends Controller
{
    public function ask(Request $request, StudyAssistant $assistant): JsonResponse
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'max:2000'],
        ]);

        $question = trim($validated['question']);
        $user = $request->user();
        $history = ChatTurn::recentFor($user)
            ->map(fn (ChatTurn $turn) => [
                'question' => $turn->question,
                'response' => $turn->response,
            ])
            ->all();

        try {
            $result = $assistant->chat($user, $question, $history);
        } catch (GroqException $exception) {
            return $this->error($exception);
        }

        ChatTurn::record($user, $question, $result);

        return response()->json($result);
    }

    public function clearChat(Request $request): JsonResponse
    {
        $request->user()->chatTurns()->delete();

        return response()->json(['cleared' => true]);
    }

    private function error(GroqException $exception): JsonResponse
    {
        return response()->json([
            'message' => $exception->getMessage(),
            'missing_key' => $exception->missingKey,
        ], 422);
    }
}
