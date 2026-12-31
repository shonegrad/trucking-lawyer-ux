<?php

declare(strict_types=1);

namespace Tald\Directory\Core;

use Tald\Directory\Assets\Manager as AssetManager;
use Tald\Directory\Blocks\BlockRegistry;
use Tald\Directory\PostTypes\AttorneyPostType;
use Tald\Directory\PostTypes\LeadPostType;
use Tald\Directory\Rest\IntakeController;
use Tald\Directory\SEO\SchemaManager;
use Tald\Directory\SEO\SeoManager;
use Tald\Directory\Templates\TemplateLoader;

final class Plugin
{
    private static ?self $instance = null;

    public static function instance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function init(): void
    {
        (new Settings())->register();
        (new AttorneyPostType())->init();
        (new LeadPostType())->init();
        (new IntakeController())->init();
        (new AssetManager())->init();
        (new BlockRegistry())->init();
        (new TemplateLoader())->init();
        (new SeoManager())->init();
        (new SchemaManager())->init();
    }
}
