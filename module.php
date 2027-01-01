<?php

/**
 * webtrees-contribution-request - ask a relative to fill in missing data, without an account.
 *
 * Installation: copy this folder to modules_v4/webtrees-contribution-request. The webtrees core stays untouched.
 * The module class sits next to this file, its parts live under src/ - see the top of
 * WebtreesShareModule.php.
 */

declare(strict_types=1);

namespace WebtreesShare;

use Fisharebest\Webtrees\Auth;
use Fisharebest\Webtrees\FlashMessages;
use Fisharebest\Webtrees\Session;
use Fisharebest\Webtrees\Webtrees;
use Throwable;

use function array_column;
use function in_array;
use function is_array;
use function is_file;
use function is_string;
use function spl_autoload_register;
use function str_replace;
use function str_starts_with;
use function strlen;
use function substr;
use function version_compare;

// This version is for webtrees 2.3. Its code would crash webtrees 2.2, so there it stays inactive
// and asks administrators to install the version for webtrees 2.2.
if (version_compare(Webtrees::VERSION, '2.3.0-dev', '<')) {
    try {
        if (Auth::isAdmin()) {
            // Modules load before webtrees sets up its translations, so take the language from the session.
            $language = Session::get('language');

            if (!is_string($language)) {
                $language = Auth::user()->getPreference('language');
            }

            $message = str_starts_with($language, 'de')
                ? 'Contribution Request 1.0.0 braucht webtrees 2.3 und ist deshalb ausgeschaltet. Für webtrees ' . Webtrees::VERSION . ' installiere bitte Version 0.5.'
                : 'Contribution Request 1.0.0 needs webtrees 2.3 and has been switched off. For webtrees ' . Webtrees::VERSION . ', please install version 0.5.';
            $pending = Session::get('flash_messages');

            if (!is_array($pending) || !in_array($message, array_column($pending, 'text'), true)) {
                FlashMessages::addMessage($message, 'warning');
            }
        }
    } catch (Throwable) {
        // No session, e.g. on the command line.
    }

    return null;
}

spl_autoload_register(static function (string $class): void {
    $prefix = __NAMESPACE__ . '\\';

    if (str_starts_with($class, $prefix)) {
        // Sub-namespaces (e.g. WebtreesShare\Migrations\Migration0) map to subdirectories -
        // the remaining "\" separators need converting to "/" for the filesystem path.
        $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
        $file     = __DIR__ . '/src/' . $relative . '.php';

        if (is_file($file)) {
            require $file;
        }
    }
});

require_once __DIR__ . '/WebtreesShareModule.php';

return new WebtreesShareModule();
