=== Yoolab Builder Popups for YOOtheme Pro ===
Contributors: lucascouts
Tags: popup, modal, yootheme, exit intent, accessibility
Requires at least: 6.4
Tested up to: 7.2
Requires PHP: 8.3
Stable tag: {{VERSION}}
License: MIT
License URI: https://opensource.org/license/mit

Popups you design in the YOOtheme Pro builder, like any other section: triggers, display rules and frequency caps, in a native, accessible dialog.

== Description ==

**This plugin requires the YOOtheme Pro theme** (a commercial theme by YOOtheme GmbH, sold separately). Without YOOtheme Pro as the active theme it does nothing, and a notice on the Plugins screen says so.

Popup plugins usually bring their own editor, templates and styles. This one has none: it adds a **Popup** element to the YOOtheme Pro builder. What you put inside is a normal builder layout, so your popups use your own elements, dynamic content and theme style, and you edit them where you edit the page.

* **Two places.** Add the Popup element to any page, or open *Appearance → Site-wide popups* and design popups for the whole site.
* **Layouts:** modal, fullscreen, bar and slide-in.
* **Triggers:** a click or a link to `#popup-key`, time on page, scroll depth, exit intent, inactivity, or a chained popup.
* **Rules:** pages, URLs, content types, categories and tags, languages, devices, new or returning visitors, traffic source, countries, dates, weekdays and hours. Pages and terms are picked from a searchable list.
* **Frequency caps** per popup, and only one modal at a time: the others wait their turn.
* **Accessible:** a native `<dialog>` with focus handling, Escape and screen reader names. Reduced motion is respected.
* **Friendly to phones and search engines:** an optional mode shows automatic popups on phones as a small bottom bar.
* **Consent-aware:** automatic popups wait for the consent banner of YOOtheme Pro, Complianz or CookieYes, or one your site registers.
* **External link warning:** an optional popup before a visitor leaves for another site.
* **A/B tests** and events for the analytics tool your site already loads.
* **For developers:** a JavaScript API (`window.BuilderPopups`), browser events and the PHP filter `builder_popups_show`.
* Works with page caches: rules about the visitor are decided in the browser.

Requires YOOtheme Pro 5.0.60 or newer (older versions have known security flaws). The plugin's texts are available in English, Brazilian Portuguese, German, Spanish and French. Also available for Joomla.

YOOtheme and YOOtheme Pro are trademarks of YOOtheme GmbH. This plugin is not affiliated with or endorsed by YOOtheme GmbH; it only uses YOOtheme Pro's extension points and ships no YOOtheme code.

Source code, issue tracker and Joomla package: https://github.com/yoolab-dev/yoolab-builder-popups-for-yootheme-pro

= Privacy =

The plugin sets no cookies and connects to no external service.

* **Browser storage.** To respect frequency caps, the visitor's browser remembers which popups were shown (`localStorage` or `sessionStorage`, names starting with `popups`). With a supported consent banner, it is kept beyond the visit only with consent.
* **Analytics (off by default, per popup).** When you turn it on, the open, close and convert events of that popup are handed to the analytics tool your site already loads (Google Tag Manager / gtag, Matomo, Plausible or Umami). The plugin loads no analytics script itself.
* **Country rules (off by default).** Only for popups with a country rule, the browser asks your own site's address `/cdn-cgi/trace`, which answers when the site is behind Cloudflare. No other site is contacted.

== Installation ==

1. Make sure YOOtheme Pro 5.0.60 or newer is the active theme.
2. Install and activate the plugin.
3. Open a page in the YOOtheme Pro builder and add the **Popup** element (group *Yoolab*), or go to *Appearance → Site-wide popups*.
4. Put any elements inside, then choose how it opens and where it shows.

== Frequently Asked Questions ==

= Does it work without YOOtheme Pro? =

No. The popups are YOOtheme Pro builder layouts.

= How do I open a popup from a button or a menu item? =

Link it to `#` followed by the popup key. The popup's card in the builder shows the link, with a copy button.

= What happens to my popups if I delete the plugin? =

The Site-wide popups page goes to the trash, where you can restore it. Popup elements on other pages stay in their layouts, but are not shown.

= I installed an earlier version from GitHub. =

Versions up to 0.9.1 installed into `wp-content/plugins/popups`. This one uses the folder `yoolab-builder-popups-for-yootheme-pro`, so WordPress lists both. Activate the new copy first (it waits, and says so, while the older one is active), then deactivate the older copy and delete it: your popups and settings are kept.

Delete the older copy only while the new one is active. Otherwise the Site-wide popups page goes to the trash; restore it from there.

== Changelog ==

= 0.10.1 =
* Changed: Joomla package only (extension name). No change for WordPress.

= 0.10.0 =
* Changed: the plugin is now called Yoolab Builder Popups for YOOtheme Pro, with folder and text domain `yoolab-builder-popups-for-yootheme-pro`. Copies installed from GitHub are detected and their popups kept.
* Added: a notice on the Plugins and Themes screens when YOOtheme Pro is not the active theme.
* Fixed: the help text of the Analytics field names every supported consent banner.

= 0.9.1 =
* Changed: requires YOOtheme Pro 5.0.60 or newer.
* Fixed: two modals could show on top of each other when site code opened a popup from `popups:beforeopen`, or closed and reopened one at the same moment.

The full history is in CHANGELOG.md: https://github.com/yoolab-dev/yoolab-builder-popups-for-yootheme-pro/blob/main/CHANGELOG.md

== Upgrade Notice ==

= {{VERSION}} =
The plugin folder is now yoolab-builder-popups-for-yootheme-pro. If you installed an earlier version from GitHub: activate this copy first, then deactivate and delete the older one; your popups are kept.
