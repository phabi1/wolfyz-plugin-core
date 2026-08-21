<?php

namespace Wolf\Core;

class Plugin
{
    private static $_container;

    public function run()
    {
        add_action('plugins_loaded', [$this, 'boot'], 0);

        add_action('init', [$this, 'init']);

        add_action('phpmailer_init', [$this, 'configureMailer']);
        add_action('wp_mail_failed', [$this, 'handleMailFailure']);
    }

    public function init()
    {
        $admin = new Admin();
        $admin->setup();

        $api = new Api();
        $api->setup();
    }

    public function boot()
    {
        if (!file_exists(__DIR__ . '/../cache/services.php')) {
            $plugins = get_option('active_plugins', []);
            $definitions = [];
            foreach ($plugins as $plugin) {
                $folder = dirname($plugin);
                if (file_exists(WP_PLUGIN_DIR . '/' . $folder . '/config/services.php')) {
                    $pluginDefinition = include_once WP_PLUGIN_DIR . '/' . $folder . '/config/services.php';
                    if (is_array($pluginDefinition)) {
                        $definitions = array_merge($definitions, $pluginDefinition);
                    }
                }
            }

            file_put_contents(__DIR__ . '/../cache/services.php', '<?php return ' . var_export($definitions, true) . ';');
        }

        $definitions = require __DIR__ . '/../cache/services.php';

        $container = new Di\Container($definitions);
        self::$_container = $container;
    }

    public function configureMailer($phpmailer)
    {
        $host = getenv('MAIL_HOST') ?: 'smtp.example.com';
        $port = (int)(getenv('MAIL_PORT') ?: 587);
        $username = getenv('MAIL_USERNAME') ?: '';
        $password = getenv('MAIL_PASSWORD') ?: '';
        $secure = getenv('MAIL_ENCRYPTION') ?: '';

        $auth = $username && $password;

        $phpmailer->isSMTP();
        $phpmailer->Host = $host;
        $phpmailer->SMTPAuth = $auth;
        if ($auth) {
            $phpmailer->Username = $username;
            $phpmailer->Password = $password;
        }
        $phpmailer->SMTPSecure = $secure ?: false;
        $phpmailer->SMTPAutoTLS = $secure ? true : false;
        $phpmailer->Port = $port;
    }

    public function handleMailFailure($wp_error)
    {
        var_dump('Mail failed: ' . $wp_error->get_error_message());
    }

    public static function getContainer()
    {
        return self::$_container;
    }
}