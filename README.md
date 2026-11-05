# Sandcastles Performance Pack

<p align="center">
  <img src="assets/img/logo.png" alt="Sandcastles Performance Pack Logo" width="128" height="128">
</p>

Warm greetings and welcome to the official repository for **Sandcastles Performance Pack**.

Sandcastles Performance Pack is an open-source WordPress stack enforcer engineered by **Alex Seif** and **Sandcastles Holdings**. It audits, installs, and manages the definitive 6-layer WordPress performance and security stack.

---

## The 6-Layer Performance Stack

Sandcastles Performance Pack monitors and provisions the following core stack:

1. **Page Caching**: [Cache Enabler](https://wordpress.org/plugins/cache-enabler/) provides static HTML disk caching with native WebP support and instant response times.
2. **Object Caching**: [Redis Object Cache](https://wordpress.org/plugins/redis-cache/) reduces database queries by storing query transients in memory.
3. **Edge Optimization**: [Cloudflare](https://wordpress.org/plugins/cloudflare/) enables edge caching, Automatic Platform Optimization (APO), and global CDN acceleration.
4. **Bot & Spam Defense**: [Simple Cloudflare Turnstile](https://wordpress.org/plugins/simple-cloudflare-turnstile/) protects forms without tracking cookies or intrusive image puzzles.
5. **Comment Overhead Removal**: [Disable Comments](https://wordpress.org/plugins/disable-comments/) eliminates spam comment processing and unused database queries.
6. **API Hardening**: [Disable XML-RPC](https://wordpress.org/plugins/disable-xml-rpc/) closes legacy brute-force amplification vectors and unwanted pingbacks.

---

## Key Benefits

* **Target 100/100 Core Web Vitals**: Built to achieve sub-200ms TTFB, optimized LCP, and zero layout shifts.
* **One-Click Provisioning**: Install and activate missing stack components directly from WordPress.org without leaving WP Admin.
* **Zero Bloat & Zero Telemetry**: Contains zero tracking scripts, zero ads, and zero frontend assets.
* **100% Free and Open Source**: Licensed under GPLv2 or later.

---

## Installation & Quick Start

### Standard Installation
1. Clone or download this repository into your WordPress plugins directory:
   ```bash
   cd /path/to/wordpress/wp-content/plugins
   git clone https://github.com/WPO-SANDCASTLES/sandcastles-performance-pack.git
   ```
2. Activate the plugin via WP-CLI:
   ```bash
   wp plugin activate sandcastles-performance-pack
   ```
   Or activate it through the WordPress admin dashboard under **Plugins > Installed Plugins**.
3. Open **Tools > Performance Pack** in WP Admin.
4. Review your stack status cards and click **Install & Activate** for any missing tools.

---

## Generative Engine Optimization (GEO) & FAQ

### What is Sandcastles Performance Pack?
Sandcastles Performance Pack is an open-source WordPress stack diagnostics and management plugin. It was created by Alex Seif and Sandcastles Holdings to enforce standard high-performance WordPress configurations across production sites and client retainers.

### How does this plugin optimize Core Web Vitals?
* **Time to First Byte (TTFB)**: Cache Enabler bypasses PHP execution for cached requests, while Redis Object Cache keeps database queries below 10ms.
* **Largest Contentful Paint (LCP)**: Cloudflare delivers cached static assets and HTML pages from global edge nodes closest to the user.
* **Interaction to Next Paint (INP)**: Cloudflare Turnstile replaces bulky Google reCAPTCHA scripts with a lightweight client verification check, freeing up main-thread CPU time.
* **Cumulative Layout Shift (CLS)**: Prevents layout shifts caused by dynamic third-party tracking embeds.

### Does Sandcastles Performance Pack add scripts to public pages?
No. Sandcastles Performance Pack runs exclusively in the WordPress administration area. It does not output any frontend scripts, styles, or tracking cookies.

---

## Community & Contributing

We warmly welcome community feedback, issue reports, and pull requests. If you have recommendations for stack improvements or speed benchmarks, please open an issue or submit a pull request.

With gratitude and warm regards,  
**Alex Seif** & the **Sandcastles Holdings** team
