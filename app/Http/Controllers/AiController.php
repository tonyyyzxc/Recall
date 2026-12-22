<?php

namespace App\Http\Controllers;

use App\Exceptions\GroqException;
use App\Models\Subject;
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

        try {
            $result = $assistant->answerQuestion($request->user(), trim($validated['question']));
        } catch (GroqException $exception) {
            return $this->error($exception);
        }

        return response()->json($result);
    }

    public function askSubject(Request $request, Subject $subject, StudyAssistant $assistant): JsonResponse
    {
        abort_if($subject->user_id !== $request->user()->user_id, 404);

        $validated = $request->validate([
            'question' => ['required', 'string', 'max:2000'],
        ]);

        try {
            $result = $assistant->answerQuestion(
                $request->user(),
                trim($validated['question']),
                subject: $subject,
            );
        } catch (GroqException $exception) {
            return $this->error($exception);
        }

        return response()->json($result);
    }

    private function error(GroqException $exception): JsonResponse
    {
        return response()->json([
            'message' => $exception->getMessage(),
            'missing_key' => $exception->missingKey,
        ], 422);
    }
}
