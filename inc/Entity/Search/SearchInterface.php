<?php
namespace Wolf\Core\Entity\Search;

use Wolf\Core\Entity\EntityServiceInterface;

interface SearchInterface
{
    public function setEntityService(EntityServiceInterface $entityServiceInterface);
    public function build($query, string $search, array &$joins);
}