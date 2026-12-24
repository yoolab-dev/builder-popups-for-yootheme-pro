<?php

declare(strict_types=1);

namespace YoolabPopups;

use YOOtheme\Config;
use YOOtheme\Metadata;
use YOOtheme\Path;

/**
 * Loads the runtime on every customizer preview page, not only on pages that had a popup when
 * the preview loaded: the builder re-renders the preview without reloading it, so the "Preview"
 * button of a popup added afterwards would otherwise find no script. The site is unchanged:
 * pages without a popup still load nothing.
 */
final class CustomizerAssets
{
    public function __construct(private readonly Config $config, private readonly Metadata $metadata) {}

    public function handle(): void
    {
        if ($this->config->get('app.isCustomizer')) {
            Assets::register($this->metadata, Path::get('../assets', __DIR__));
        }
    }
}
