<?php

namespace Wolf\Core\Entity;

interface EntityRepositoryInterface
{
    public function getDefinition();

    public function findById($id);

    public function findByIds(array $ids);

    public function find($filters = []);

    public function count($filters = []);

    public function findOne($filters = []);

    public function insert($data);

    public function update($id, $data);

    public function delete($id);
}