<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Common\APIController;
use App\Modules\UserNote\Services\UserNotesService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Throwable;

class UserNotesController extends APIController
{
    private UserNotesService $userNotesService;

    public function __construct(UserNotesService $userNotesService)
    {
        parent::__construct();
        $this->userNotesService = $userNotesService;
    }

    public function getNotes(int $userId): JsonResponse
    {
        try {
            $notes = $this->userNotesService->getNotesByUserId($userId);
            $data  = $notes->map(fn ($note) => [
                'id'        => $note->id,
                'userId'    => $note->userId,
                'authorId'  => $note->authorId,
                'body'      => $note->body,
                'createdAt' => $note->createdAt,
            ])->values();

            return $this->returnSuccess('Notes retrieved.', $data);
        } catch (Throwable $e) {
            return $this->returnError(500, $e->getMessage());
        }
    }

    public function createNote(Request $request, int $userId): JsonResponse
    {
        try {
            $body     = (string) $request->input('body.body', '');
            $authorId = auth()->id();

            if (!$authorId) {
                return $this->returnError(401, 'Unauthenticated.');
            }

            $note = $this->userNotesService->createNote($userId, $authorId, $body);

            $data = [
                'id'        => $note->id,
                'userId'    => $note->userId,
                'authorId'  => $note->authorId,
                'body'      => $note->body,
                'createdAt' => $note->createdAt,
            ];

            return $this->returnSuccess('Note created.', $data);
        } catch (ValidationException $e) {
            return $this->returnError(422, 'Validation failed.');
        } catch (Throwable $e) {
            return $this->returnError(500, $e->getMessage());
        }
    }
}