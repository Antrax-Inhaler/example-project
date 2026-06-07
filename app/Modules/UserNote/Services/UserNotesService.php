<?php
// app/Modules/UserNote/Services/UserNotesService.php

namespace App\Modules\UserNote\Services;

use App\Modules\UserNote\Contracts\Models\IUserNote;
use App\Modules\UserNote\Contracts\Models\IUserNoteFactory;
use App\Modules\UserNote\Contracts\Repositories\IUserNoteRepository;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class UserNotesService
{
    private IUserNoteRepository $userNoteRepository;
    private IUserNoteFactory    $userNoteFactory;

    public function __construct(
        IUserNoteRepository $userNoteRepository,
        IUserNoteFactory    $userNoteFactory
    ) {
        $this->userNoteRepository = $userNoteRepository;
        $this->userNoteFactory    = $userNoteFactory;
    }

    /**
     * Return all notes for a user (paginated).
     */
    public function getNotesByUserId(int $userId, array $pagination = []): Collection
    {
        return $this->userNoteRepository->getByUserId($userId, $pagination);
    }

    /**
     * Validate, build, and persist a new note.
     *
     * Business rules enforced here (not in controller):
     *  - body must not be blank
     *  - body must not exceed 5 000 characters
     *
     * @throws ValidationException
     */
    public function createNote(int $userId, int $authorId, string $body): IUserNote
    {
        $body = trim($body);

        if ($body === '') {
            throw ValidationException::withMessages(['body' => 'Note body cannot be empty.']);
        }

        if (mb_strlen($body) > 5000) {
            throw ValidationException::withMessages(['body' => 'Note body may not exceed 5 000 characters.']);
        }

        $note = $this->userNoteFactory->createModel([
            'userId'   => $userId,
            'authorId' => $authorId,
            'body'     => $body,
        ]);

        return $this->userNoteRepository->store($note);
    }
}