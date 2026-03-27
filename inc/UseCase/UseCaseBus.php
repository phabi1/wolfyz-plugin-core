<?php
namespace Wolf\Core\UseCase;

use Wolf\Core\Di\ContainerAwareInterface;
use Wolf\Core\Di\ContainerAwareTrait;
use Wolf\Core\Di\Locator;

class UseCaseBus implements ContainerAwareInterface
{
    use ContainerAwareTrait;

    private $locator;

    public function execute($useCaseClass, $request)
    {
        if (!$this->locator) {
            $this->locator = new Locator('use_case');
            $this->locator->setContainer($this->container);
        }
        
        $useCase = $this->locator->get($useCaseClass);
        if (!$useCase) {
            throw new \Exception("Use case $useCaseClass not found");
        }
        return $useCase->execute($request);
    }

}