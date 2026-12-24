<?php

defined('_JEXEC') || exit();

use Joomla\CMS\Plugin\CMSPlugin;
use Joomla\Event\SubscriberInterface;
use YoolabPopups\Joomla\AdminPage;
use YOOtheme\Application;

// Based on the YOOtheme Starter Plugin entry file (MIT, see NOTICE).
class PlgSystemPopups extends CMSPlugin implements SubscriberInterface
{
    /** @return array<string, string> */
    public static function getSubscribedEvents(): array
    {
        return ['onAfterInitialise' => 'onAfterInitialise', 'onAjaxPopups' => 'onAjaxPopups'];
    }

    /**
     * Admin page: administrator/index.php?option=com_ajax&group=system&plugin=popups&format=html
     * A method of this class, not a YOOtheme event: com_ajax (Joomla 6.2+) reflects on the
     * [object, method] listener to refuse guests with "not authorised"; with a closure listener it
     * failed with "Cannot use object of type Closure as array" instead.
     *
     * @param \Joomla\CMS\Event\Plugin\AjaxEvent $event
     */
    public function onAjaxPopups($event): void
    {
        if (class_exists(Application::class, false) && function_exists('YOOtheme\\app') && class_exists(AdminPage::class)) {
            \YOOtheme\app(AdminPage::class)->handle($event);
        }
    }

    public function onAfterInitialise(): void
    {
        // YOOtheme Pro is not installed: stay inert.
        if (!class_exists(Application::class, false)) {
            return;
        }

        require __DIR__ . '/autoload.php';

        Application::getInstance()->load(__DIR__ . '/modules/*/bootstrap.php');
    }
}
