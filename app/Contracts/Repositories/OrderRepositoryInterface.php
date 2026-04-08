<?php

namespace App\Contracts\Repositories;

interface OrderRepositoryInterface
{

    public function paginate();

    public function getAllByType($type);

    public function find($id);

    public function create(array $data);

    public function update($id,array $data);

    public function delete($id);

}
