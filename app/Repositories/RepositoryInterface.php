<?php

namespace App\Repositories;

interface RepositoryInterface
{
    public function all();

    public function findById(int $id);

    public function create(array $data);

    public function update(int $id, array $data);

    public function delete(int $id): bool;
}
