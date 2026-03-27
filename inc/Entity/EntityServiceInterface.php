<?php

namespace Wolf\Core\Entity;

interface EntityServiceInterface
{
    public function getDefinition();
    
    public function items(array $filters = [], $page = 1, $size = 10, $sort = null, $order = 'asc');

    public function item($id);

    public function create($data);

    public function update($id, $data);

    public function delete($id);
}