<?php

namespace App\Contracts\Repositories;

interface OrderRepositoryInterface
{

    public function paginate();
    public function paginateForUser(\App\Models\User $user);
    public function getAllByTypeForUser(\App\Models\User $user, string $type);

    public function getAllByType($type);

    public function find($id);

    public function create(array $data);

    public function update($id,array $data);

    public function delete($id);

}
