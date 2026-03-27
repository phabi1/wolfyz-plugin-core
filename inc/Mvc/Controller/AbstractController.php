<?php

namespace Wolf\Core\Mvc\Controller;

use Wolf\Core\Di\ContainerAwareInterface;
use Wolf\Core\Di\ContainerAwareTrait;

abstract class AbstractController implements ContainerAwareInterface
{
    use ContainerAwareTrait;

    protected function getService($key)
    {
        return $this->container->get($key);
    }

    public function __call($method, $args)
    {
        $action = $method . 'Action';
        if (method_exists($this, $action)) {
            return call_user_func_array([$this, $action], $args);
        } else {
            throw new \BadMethodCallException("Method {$action} does not exist in " . get_class($this));
        }
    }
}   