<?php

namespace Wolf\Core\Entity;

use Wolf\Core\Cache;

class EntityDefinitionFactory
{
    public static function create()
    {
        if (!file_exists(WOLF_CACHE_DIR . '/entities.php')) {

            $definitions = [];
            $plugins = get_option('active_plugins', []);
            foreach ($plugins as $plugin) {
                $folder = dirname($plugin);
                $file = WP_PLUGIN_DIR . '/' . $folder . '/config/entities.php';
                if (file_exists($file)) {
                    // A broken definition file (e.g. a class missing from a
                    // plugin not fully deployed) only loses its entities,
                    // instead of failing every page that uses entities
                    try {
                        $pluginDefinition = include_once $file;
                    } catch (\Throwable $e) {
                        error_log(sprintf('[wolf] Entities of %s ignored: %s', $folder, $e->getMessage()));
                        continue;
                    }
                    if (is_array($pluginDefinition)) {
                        $definitions = array_merge($definitions, $pluginDefinition);
                    }
                }
            }
            if (file_put_contents(WOLF_CACHE_DIR . '/entities.php', '<?php return ' . var_export($definitions, true) . ';') === false) {
                throw new \RuntimeException('Failed to write entity definitions to cache.');
            }
        }

        $definitions = include WOLF_CACHE_DIR . '/entities.php';
        $entityDefinition = new EntityDefinition();
        foreach ($definitions as $name => $definition) {
            $entityDefinition->register($name, $definition);
        }
        return $entityDefinition;
    }
}