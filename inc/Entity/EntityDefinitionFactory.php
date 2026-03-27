<?php

namespace Wolf\Core\Entity;

use Wolf\Core\Cache;

class EntityDefinitionFactory
{
    public static function create()
    {
        if (!file_exists(WOLF_CACHE_DIR . 'entities.php')) {
            $definitions = [];
            $plugins = get_option('active_plugins', []);
            foreach ($plugins as $plugin) {
                $folder = dirname($plugin);
                if (file_exists(WP_PLUGIN_DIR . '/' . $folder . '/config/entities.php')) {
                    $pluginDefinition = include_once WP_PLUGIN_DIR . '/' . $folder . '/config/entities.php';
                    if (is_array($pluginDefinition)) {
                        $definitions = array_merge($definitions, $pluginDefinition);
                    }
                }
            }
            file_put_contents(WOLF_CACHE_DIR . 'entities.php', '<?php return ' . var_export($definitions, true) . ';');
        }

        $definitions = include WOLF_CACHE_DIR . 'entities.php';
        $entityDefinition = new EntityDefinition();
        foreach ($definitions as $name => $definition) {
            $entityDefinition->register($name, $definition);
        }
        return $entityDefinition;
    }
}