<?php

namespace App\Interfaces;

interface RepositoryInterface
{
    public function all(array $columns = ['*']);

    public function find($id);

    public function findBy($column, $value);

    public function create(array $data);

    public function update($id, array $data);

    public function delete($id);

    public function paginate($perPage = 15, array $columns = ['*']);

    public function search($keyword, array $columns = []);
}
