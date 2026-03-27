<?php
namespace Wolf\Core\UseCase;

interface UseCaseInterface
{
    public function execute(array $params = []);
}