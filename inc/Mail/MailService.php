<?php

namespace Wolf\Core\Mail;

/**
 * Service "wolf.mail": emails built from templates.
 *
 *     $mail->sendMail('x@y.fr', 'wolf-membership:request-confirmation', ['editUrl' => $url]);
 *
 * Sent with wp_mail(), so through Brevo when the wolf-mail plugin is enabled.
 *
 * Template "<plugin>:<name>", first found of:
 *   - <theme>/wolf/mails/<plugin>/<name>.php (override by the theme)
 *   - wp-content/plugins/<plugin>/templates/mails/<name>.php
 * (filter "wolf_mail_template_file" to change it).
 *
 * The template echoes the HTML body; the context entries are its variables,
 * and it sets $subject. Escape the values it prints (esc_html, esc_url).
 */
class MailService
{
    /**
     * @param string|string[] $to      address(es), "Name <email>" accepted
     * @param array           $options subject (overrides the template's),
     *                                 reply_to, cc, bcc, attachments (file paths)
     */
    public function sendMail(string|array $to, string $template, array $context = [], array $options = []): bool
    {
        try {
            [$subject, $html] = $this->render($template, $context);
        } catch (\RuntimeException $e) {
            do_action('wp_mail_failed', new \WP_Error('wolf_mail_template', $e->getMessage(), [
                'to' => $to,
                'template' => $template,
            ]));
            return false;
        }

        $subject = (string) ($options['subject'] ?? $subject);
        if ($subject === '') {
            $subject = (string) get_bloginfo('name');
        }

        $headers = ['Content-Type: text/html; charset=UTF-8'];
        if (!empty($options['reply_to'])) {
            $headers[] = 'Reply-To: ' . $options['reply_to'];
        }
        foreach (['cc' => 'Cc', 'bcc' => 'Bcc'] as $key => $header) {
            foreach ((array) ($options[$key] ?? []) as $address) {
                $headers[] = $header . ': ' . $address;
            }
        }

        return wp_mail($to, $subject, $html, $headers, (array) ($options['attachments'] ?? []));
    }

    /**
     * @return array{0: string, 1: string} subject and HTML body
     * @throws \RuntimeException unknown template
     */
    public function render(string $template, array $context = []): array
    {
        $file = $this->locate($template);
        if ($file === null) {
            throw new \RuntimeException(sprintf('Mail template "%s" not found', $template));
        }

        $render = static function (string $__file, array $__context): array {
            extract($__context, EXTR_SKIP);
            $subject = '';
            ob_start();
            try {
                include $__file;
            } finally {
                $html = (string) ob_get_clean();
            }
            return [(string) $subject, $html];
        };

        return $render($file, $context);
    }

    private function locate(string $template): ?string
    {
        if (!preg_match('/^([a-z0-9_-]+):([a-z0-9_\/-]+)$/i', $template, $matches) || str_contains($matches[2], '..')) {
            return null;
        }
        [, $plugin, $name] = $matches;

        $candidates = [
            get_stylesheet_directory() . "/wolf/mails/{$plugin}/{$name}.php",
            get_template_directory() . "/wolf/mails/{$plugin}/{$name}.php",
            WP_PLUGIN_DIR . "/{$plugin}/templates/mails/{$name}.php",
        ];

        $file = null;
        foreach ($candidates as $candidate) {
            if (is_readable($candidate)) {
                $file = $candidate;
                break;
            }
        }

        $file = apply_filters('wolf_mail_template_file', $file, $template, $plugin, $name);
        return is_string($file) && is_readable($file) ? $file : null;
    }
}
