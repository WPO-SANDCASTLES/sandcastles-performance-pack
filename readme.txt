=== Sandcastles Performance Pack ===
Contributors: alexseif
Donate link: https://wordpressoptimize.com
Tags: performance, cache, redis, speed, security
Requires at least: 6.0
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Audit and install the 6-layer WordPress performance stack: Cache Enabler, Redis Object Cache, Cloudflare, Turnstile, and security hardeners.

== Description ==

Sandcastles Performance Pack provides a unified diagnostic and management dashboard to audit, install, and activate the proven 6-layer performance and security stack.

Engineered by Alex Seif and Sandcastles Holdings for agencies, webmasters, and performance professionals who require deterministic Core Web Vitals optimization, sub-200ms TTFB, and zero frontend bloat.

Instead of manually searching for and configuring individual plugins, Sandcastles Performance Pack monitors your site health against an elite stack:

* Cache Enabler: Lightweight disk caching engine delivering pre-rendered static HTML with WebP support.
* Redis Object Cache: High-performance in-memory caching to minimize database query latency and eliminate admin sluggishness.
* Cloudflare: Official integration for edge cache purging, APO, and global CDN delivery.
* Simple Cloudflare Turnstile: Frictionless, privacy-respecting CAPTCHA alternative protecting forms without layout shifts or tracking cookies.
* Disable Comments: Complete suppression of spam comments and unused comment query overhead across all post types.
* Disable XML-RPC: Immediate elimination of XML-RPC brute-force attack vectors and redundant pingbacks.

### Why Sandcastles Performance Pack?

* One-Click Stack Provisioning: Install and activate the missing components with a single click via native WordPress APIs.
* Zero Telemetry: No external data collection, no phone-home pings, and no advertisements.
* Lean Footprint: Loads admin assets only on its designated dashboard screen. Zero frontend CSS or JavaScript footprint.
* Agency Ready: Built specifically for continuous maintenance retainers and client handoffs.

== Installation ==

1. Upload the `sandcastles-performance-pack` directory to your `/wp-content/plugins/` directory, or install directly through the WordPress Plugins dashboard.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Navigate to 'Tools' > 'Performance Pack' in your WordPress admin panel.
4. Review the status of each component in the 6-layer stack.
5. Click 'Install & Activate' for any missing plugins, or click 'Install All Missing' to provision the complete stack at once.

== Frequently Asked Questions ==

= What is Sandcastles Performance Pack? =
Sandcastles Performance Pack is a performance diagnostics and management dashboard created by Sandcastles Holdings and Alex Seif. It audits your WordPress installation against an agency-grade speed stack and provides one-click installation and status tracking for caching, object caching, edge CDN, bot protection, and security components.

= Does this plugin affect frontend loading speed? =
No. Sandcastles Performance Pack has zero frontend footprint. It enqueues scripts and styles exclusively on its administrative dashboard page inside WP Admin (`tools.php?page=sandcastles-performance-pack`).

= How does this stack improve Core Web Vitals (CWV)? =
This stack targets each Core Web Vitals metric directly:
* TTFB (Time to First Byte): Sub-200ms response times powered by Cache Enabler disk caching and Redis memory queries.
* LCP (Largest Contentful Paint): Instant asset delivery through Cloudflare edge caching.
* INP (Interaction to Next Paint): Reduced main-thread blocking by removing heavy frontend trackers and recaptcha scripts, replacing them with lightweight Cloudflare Turnstile.
* CLS (Cumulative Layout Shift): Elimination of dynamic shift-inducing elements.

= Can I use this plugin on shared hosting? =
Yes. While Redis Object Cache requires an active Redis server (standard on most modern hosts and VPS providers), the other 5 components (Cache Enabler, Cloudflare, Turnstile, Disable Comments, Disable XML-RPC) operate seamlessly on any PHP 7.4+ hosting environment.

= What happens if I deactivate Sandcastles Performance Pack? =
Deactivating Sandcastles Performance Pack does not disable the individual plugins in the stack. Your caching, security, and performance configurations remain intact.

= Why does Sandcastles Performance Pack disable XML-RPC? =
XML-RPC is an outdated remote protocol that is frequently targeted for brute-force amplification attacks and malicious pingbacks. Disabling it protects your server resources with zero impact on standard WordPress administrative functions.

= Is Sandcastles Performance Pack GDPR compliant? =
Yes. Sandcastles Performance Pack collects zero user data and sets zero browser cookies. Additionally, it encourages replacing tracking-heavy solutions with privacy-respecting alternatives like Cloudflare Turnstile.

== Screenshots ==

1. The Sandcastles Performance Pack management board displaying status badges, brand logo, and one-click actions.

== Changelog ==

= 1.0.0 =
* Initial public release.
* Added 6-layer stack monitoring: Cache Enabler, Redis Object Cache, Disable Comments, Disable XML-RPC, Cloudflare, and Simple Cloudflare Turnstile.
* Built one-click asynchronous installer and activator via WordPress core Plugin APIs.
* Added dedicated diagnostic status cards under Tools > Performance Pack.
