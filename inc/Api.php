<?php

namespace Wolf\Core;

use Wolf\Core\Di\ContainerAwareInterface;
use Wolf\Core\Di\ContainerAwareTrait;

class Api implements ContainerAwareInterface
{
    use ContainerAwareTrait;

    public function setup()
    {
        add_action('rest_api_init', function () {
            register_rest_route('wolf/v1', '/cache/clear', [
                'methods' => 'POST',
                'callback' => [$this, 'handleCacheClear'],
                'permission_callback' => function () {
                    return current_user_can('manage_options');
                },
            ]);
        });
    }

    public function handleCacheClear()
    {
        $cache = $this->getContainer()->get('cache');
        $cache->clear();
        return new \WP_REST_Response(['message' => 'Cache cleared successfully.'], 200);

    }

    protected function getContainer()
    {
        if ($this->container === null) {
            $this->setContainer(Plugin::getContainer());
        }
        return $this->container;
    }
}