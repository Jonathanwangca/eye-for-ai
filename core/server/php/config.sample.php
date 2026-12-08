<?php
declare(strict_types=1);
/**
 * Eye for AI reference server — configuration. Copy to config.php (gitignored) and edit.
 * Every key is optional; the defaults are in index.php → efa_config().
 */
return [
    // Keep data outside the web root in production. The bundled data/.htaccess only protects Apache.
    'db_path'     => __DIR__ . '/data/eye-for-ai.sqlite',
    'storage_dir' => __DIR__ . '/data/screenshots',

    // The AI agent's key: `Authorization: Bearer <ai_token>`. Generate with
    //   php -r "echo bin2hex(random_bytes(24)), PHP_EOL;"
    // and read it from the environment rather than writing it here.
    'ai_token' => getenv('EFA_AI_TOKEN') ?: '',

    // Absolute URL of this script, e.g. 'https://example.com/eye-for-ai/server/php/index.php'.
    // Needed when the widget runs on another origin (a subdomain) than the server: screenshot links
    // are then built from it. Empty = relative to this server (same-origin widgets).
    'public_url' => '',

    // Who is reporting. Hook your app's session in; return ['id' => ..., 'name' => ...] or null.
    // With null and allow_anonymous = true, reporters get a random cookie id ("Guest ab12").
    'current_user' => function (): ?array {
        // session_start();
        // return isset($_SESSION['user']) ? ['id' => $_SESSION['user']['id'], 'name' => $_SESSION['user']['name']] : null;
        return null;
    },
    'allow_anonymous' => true,

    // The version now deployed for a scope — powers "fix is live / pending" next to a Fix Version.
    'current_version' => function (?string $scope): ?string {
        return null;   // e.g. return $scope === 'billing' ? '1.4.1' : null;
    },

    'max_screenshots'   => 6,
    'max_image_bytes'   => 8 * 1024 * 1024,
    'reports_per_10min' => 20,     // per reporter; 0 = no limit
    'auto_close_days'   => 14,     // Resolved and unverified for this long → Closed; 0 = never

    // Called after every recorded event, for notifications (mail, Slack, webhooks).
    //   $kind 'status' (with $from/$to; creation is $to = 'new') or 'comment' (with $body)
    //   $actor ['type' => 'user'|'ai'|'system', 'id' => ..., 'name' => ...]
    // Runs before the response is sent: defer slow work with register_shutdown_function()
    // (+ fastcgi_finish_request() where available). Exceptions are logged, not raised.
    'on_event' => null,
    // 'on_event' => function (int $id, string $kind, array $actor, ?string $from, ?string $to, ?string $body): void {
    //     if ($actor['type'] === 'ai' && $to === 'resolved') { /* tell the reporter to verify */ }
    //     if ($actor['type'] === 'user' && $from === 'resolved' && $to === 'triaged') { /* "still broken" */ }
    // },
];
