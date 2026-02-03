<?php

namespace App\Services;

use App\Repositories\ArticleRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class ArticleService extends BaseService
{
    protected ArticleRepository $repository;

    public function __construct(ArticleRepository $repository)
    {
        $this->repository = $repository;
    }

    public function all(): Collection
    {
        return $this->repository->all();
    }

    public function find($id): ?Model
    {
        return $this->repository->find($id);
    }

    public function create(array $data): Model
    {
        return $this->transaction(function () use ($data) {
            return $this->repository->create($data);
        });
    }

    public function update($id, array $data): bool
    {
        return $this->transaction(function () use ($id, $data) {
            return $this->repository->update($id, $data);
        });
    }

    public function delete($id): bool
    {
        return $this->transaction(function () use ($id) {
            return $this->repository->delete($id);
        });
    }
}
