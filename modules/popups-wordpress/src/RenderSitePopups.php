<?php

declare(strict_types=1);

namespace YoolabPopups\WordPress;

use YoolabPopups\SiteLayout;
use YOOtheme\Builder;
use YOOtheme\Config;

/**
 * Prints the site-wide popups before the footer scripts (wp_footer, priority 5; YOOtheme prints
 * its footer scripts at 10, so the popup assets registered while rendering still get printed).
 *
 * Each popup's render transform applies its URL rules, so non-matching pages get zero bytes.
 */
final class RenderSitePopups
{
    public function __construct(
        private readonly SitePage $page,
        private readonly Builder $builder,
        private readonly Config $config,
    ) {}

    public function handle(): void
    {
        if (is_admin() || is_feed() || $this->config->get('app.isCustomizer')) {
            return;
        }

        $page = $this->page->find();

        // The Site-wide popups page already renders its popups inline.
        if ($page === null || $page->post_status === 'trash' || get_queried_object_id() === $page->ID) {
            return;
        }

        $json = SiteLayout::jsonFromContent($page->post_content);
        $params = ['context' => 'render', 'prefix' => 'popups-site'];

        // Builder::render() runs the transforms only for JSON strings; an already-loaded node goes
        // straight to its template. Load with the render context so every popup's render transform
        // (URL rules, end date, nesting guard, assets) runs, then render the survivors.
        $layout = $json !== null ? $this->builder->load($json, $params) : null;

        if ($layout === null) {
            return;
        }

        foreach (SiteLayout::popups($layout) as $popup) {
            echo $this->builder->render($popup, $params); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- HTML of YOOtheme's builder; our template escapes its own fields
        }
    }
}
