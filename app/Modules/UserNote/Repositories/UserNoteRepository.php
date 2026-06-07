<?php

namespace App\Modules\UserNote\Repositories;

use App\Modules\UserNote\Contracts\Models\IUserNote;
use App\Modules\UserNote\Contracts\Models\IUserNoteFactory;
use App\Modules\UserNote\Contracts\Repositories\IUserNoteRepository;
use Cyberma\LayerFrame\Contracts\DBMappers\IDBMapper;
use Cyberma\LayerFrame\Contracts\DBStorage\IDBStorage;
use Cyberma\LayerFrame\Contracts\Models\IModel;
use Cyberma\LayerFrame\Contracts\Repositories\IRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class UserNoteRepository implements IUserNoteRepository
{
    private IRepository     $repository;
    private IDBStorage      $dbStorage;
    private IDBMapper       $dbMapper;
    private IUserNoteFactory $userNoteFactory;

    public function __construct(
        IRepository      $repository,
        IDBStorage       $dbStorage,
        IDBMapper        $dbMapper,
        IUserNoteFactory $userNoteFactory
    ) {
        $this->repository      = $repository;
        $this->dbStorage       = $dbStorage;
        $this->dbMapper        = $dbMapper;
        $this->userNoteFactory = $userNoteFactory;
    }

    public function getByUserId(int $userId, array $pagination = []): Collection
    {
        return $this->repository->get(
            [],
            ['userId', $userId],
            $pagination,
            ['attribute' => 'createdAt', 'order' => 'desc']
        );
    }

    public function store(IModel $userNote): IUserNote
    {
        $id = DB::table('user_notes')->insertGetId([
            'user_id'    => $userNote->userId,
            'author_id'  => $userNote->authorId,
            'body'       => $userNote->body,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $row = DB::table('user_notes')->where('id', $id)->first();

        $note = $this->userNoteFactory->createModel();
        $note->fill([
            'id'        => $row->id,
            'userId'    => $row->user_id,
            'authorId'  => $row->author_id,
            'body'      => $row->body,
            'createdAt' => (string) $row->created_at,
            'updatedAt' => (string) $row->updated_at,
        ]);

        return $note;
    }
}