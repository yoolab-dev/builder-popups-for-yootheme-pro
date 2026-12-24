<?php

declare(strict_types=1);

namespace YoolabPopups\Joomla;

use Joomla\CMS\Application\CMSApplication;
use Joomla\CMS\Document\HtmlDocument;
use Joomla\CMS\Factory;
use YoolabPopups\BodyEnd;
use YoolabPopups\SiteLayout;
use YOOtheme\Builder;
use YOOtheme\Config;

/**
 * Renders the site-wide popups on the Joomla site.
 *
 * onBeforeRender: render the popups (before the document head is compiled, so the assets each
 * popup registers through Metadata still reach the head). onAfterRender: add the markup right
 * before `</body>`. Each popup's render transform applies its URL rules, so non-matching pages
 * get zero bytes.
 */
final class RenderSitePopups
{
    private string $markup = '';

    public function __construct(
        private readonly SiteArticle $article,
        private readonly Builder $builder,
        private readonly Config $config,
    ) {}

    public function render(): void
    {
        $app = Factory::getApplication();

        if (!$app instanceof CMSApplication || !$app->isClient('site') || $this->config->get('app.isCustomizer') || !$app->getDocument() instanceof HtmlDocument) {
            return;
        }

        $article = $this->article->find();

        if ($article === null || $this->isViewing($app, $article->id)) {
            return;
        }

        $json = SiteLayout::jsonFromContent($article->fulltext);
        $params = ['context' => 'render', 'prefix' => 'popups-site'];

        // Load with the render context so every popup's render transform runs (see the WordPress
        // RenderSitePopups: Builder::render() skips transforms for already-loaded nodes).
        $layout = $json !== null ? $this->builder->load($json, $params) : null;

        if ($layout === null) {
            return;
        }

        foreach (SiteLayout::popups($layout) as $popup) {
            $this->markup .= $this->builder->render($popup, $params);
        }
    }

    public function inject(): void
    {
        if ($this->markup === '') {
            return;
        }

        $app = Factory::getApplication();

        if (!$app instanceof CMSApplication) {
            return;
        }

        $app->setBody(BodyEnd::insert($app->getBody(), $this->markup));
        $this->markup = '';
    }

    /** The Site-wide popups article itself already renders its popups inline (for its editors). */
    private function isViewing(CMSApplication $app, int $id): bool
    {
        $input = $app->getInput();

        return $input->getCmd('option') === 'com_content'
            && $input->getCmd('view') === 'article'
            && $input->getInt('id') === $id;
    }
}
