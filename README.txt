=== Dynamic Header Spacer System ===
Contributors: kriso
Tags: header, spacer, sticky header, top bar, layout fix, accessibility
Requires at least: 6.0
Tested up to: 6.5
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Automatically inserts a dynamic spacer div to prevent sticky headers and optional top bars from overlapping site content.

== Description ==

Some WordPress themes or custom site builds use sticky headers, transparent headers, or injected top bars that overlap page content, especially when transparency or stacking is involved. This plugin solves that.

The Dynamic Header Spacer System inserts a flexible <div> spacer between your header (and optional top bar) and the rest of the page. It calculates height on page load, on resize, at custom header breakpoints, and when the header height changes.

**Key Features:**

- Automatically detects header and top bar height and inserts a matching spacer
- Detects whether the top bar is inside or outside the header to prevent double spacing
- Supports transparent, semi-transparent, opaque, static, and unknown header types
- Transparency Breakpoint field lets the spacer switch its behavior at the theme's hamburger/opacity breakpoint
- Custom selector support for different theme structures (content containers and top bars)
- Mobile top bar support for themes using separate mobile page templates with different selectors
- "Push Header Down" feature to automatically position fixed headers below fixed top bars
- Optionally hide the spacer below a custom width (mobile control)
- Manual height override for special layout cases
- Options to remove theme-applied padding-top or margin-top on content containers
- Custom CSS field for injecting front-end styles without editing theme files
- Prevents layout issues across devices
- Includes FAQ in admin settings panel

== Installation ==

1. Upload the plugin folder to /wp-content/plugins/
2. Activate the plugin through the Plugins screen
3. Navigate to Settings > Dynamic Header Spacer System to configure options
4. Review the FAQ on the settings page before enabling

== Frequently Asked Questions ==

= Does this plugin change header styles? =
No. It only inserts a spacer. You'll still need to update header background colors or transparency using CSS if needed.

= What if my theme doesn't have a top bar widget area? =
You'll need your dev team to add one. This plugin does not inject new widget zones; it only supports layouts where a top bar already exists.

= What class should I use inside my top bar pattern? =
Add the class top-bar-inner-kadence to the Kadence Row Layout block inside your block pattern. This ensures it displays correctly and matches spacer logic.

= Can I hide the spacer on mobile? =
Yes. Use the Remove Spacer Below This Width (px) field. Leave it blank to keep the spacer active everywhere.

= How does the transparency breakpoint work? =
If your header is transparent on desktop and becomes opaque on tablet or mobile, enter that breakpoint width. Above that width, the spacer only accounts for the top bar. Below it, the spacer accounts for the full header + top bar.

= What happens if I enter a manual spacer height? =
It will override the auto-calculated height. Only use this if you're troubleshooting a layout issue or need consistent spacing.

= My theme doesn't use #site-content. What do I do? =
Use the Content Container Selector field to specify your theme's content container. Common alternatives include #content, #content-column, .site-content, or #primary.

= My theme uses #top-bar instead of #top-bar-wrapper. How do I fix this? =
Use the Top Bar Selector field to specify the correct selector for your theme's top bar element.

= My theme uses separate mobile page templates with a different top bar ID. How do I handle this? =
Enable the "Does top bar use a different selector on mobile?" checkbox and specify the mobile top bar selector. The plugin will automatically detect which top bar exists on the current page and use that for height calculations.

= When should I use "Push Header Down by Top Bar Height"? =
Enable this when your theme has both the top bar and header set to position: fixed, which causes them to overlap. This is common in newer themes where the top bar is outside the #wrapper container. Do not enable this if your header and top bar already stack correctly.

= Do I need to add any CSS manually? =
If a top bar is present, the plugin automatically injects required .top-bar-inner layout styles. For themes with both fixed top bars and fixed headers, you may need to add position: fixed styles to your theme CSS or use the "Push Header Down" feature.

== Usage Notes ==

= Transparent and semi-transparent headers require top bar spacing on desktop.
Even if the "Top Bar Present?" checkbox is off, the spacer will still account for top bar height when using transparent header modes.

= Always visually confirm spacing on desktop, tablet, and mobile after adjusting settings.

= This plugin does not change header styling or color.
If your transparent header becomes unreadable over dark hero images, modify the header background via CSS.

= For newer theme structures with fixed positioning conflicts, use the "Push Header Down" feature to prevent overlap.

= For themes using separate mobile page templates, enable mobile top bar support and specify the mobile selector.

== License ==

This plugin is licensed under the GPLv2 or later.
