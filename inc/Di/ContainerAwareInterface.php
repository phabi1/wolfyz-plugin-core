<?php

namespace Wolf\Core\Di;

interface ContainerAwareInterface
{
    public function setContainer(Container $container);
}