<?php

declare(strict_types=1);

namespace Tald\Directory\Core;

use Tald\Directory\PostTypes\AttorneyPostType;
use Tald\Directory\PostTypes\LeadPostType;

final class Activator
{
    public static function activate(): void
    {
        (new AttorneyPostType())->register();
        (new LeadPostType())->register();

        if (get_option(Settings::OPTION_NAME) === false) {
            add_option(Settings::OPTION_NAME, Settings::defaults(), '', false);
        }

        flush_rewrite_rules();
    }

    public static function deactivate(): void
    {
        flush_rewrite_rules();
    }
}
