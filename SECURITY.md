# Security policy

Please report vulnerabilities **privately**, never in a public issue.

- Use the repository's private vulnerability reporting ("Security" tab → "Report a
  vulnerability").
- Include the affected version, the CMS (WordPress / Joomla) and YOOtheme Pro version, and steps
  to reproduce.

You will get an acknowledgement within 7 days. Fixes are released as patch versions and credited
unless you ask otherwise.

## Scope notes

- **Cookies and storage:** the plugin sets no cookies. Frequency caps use Web Storage, and only
  persistent storage when the site's consent tool (YOOtheme, Complianz, CookieYes or the site's own)
  allows the "functional" category.
- **Requests:** the plugin calls no third party. Two browser-side exceptions, both opt-in per popup:
  - a country rule fetches the site's own `/cdn-cgi/trace` (same origin, Cloudflare), once per
    session, unless an edge-injected `<meta name="popups-country">` is present;
  - the "Analytics" option forwards open/close/convert (popup key and trigger only, no visitor
    data) to analytics tools the site already loads, and only after the "statistics" consent when
    a consent tool is active.
- **Server-side rules** (URLs, audience, roles, Joomla menu items) read only the request path and
  the CMS's own session; they never echo request input.
- **Site-wide popups admin:** WordPress requires `edit_theme_options` and a nonce; Joomla runs in
  the administrator through `com_ajax` and requires `core.edit` on `com_content` and
  `com_templates` plus Joomla's form token.
- Popup settings are rendered as JSON escaped against `</script>` break-out (`JSON_HEX_*`).
