<?php
/**
 * Plugin Name: Dynamic Header Spacer System
 * Description: Adds a dynamic spacer to prevent overlap between sticky headers, transparent headers, and top bars.
 * Version: 1.0.0
 * Author: Kris Owens
 * License: GPL2
 */

/*--------------------------------------------------------------
# Admin Menu
--------------------------------------------------------------*/

add_action('admin_menu', 'dhss_create_settings_menu');

function dhss_create_settings_menu() {
    add_options_page(
        'Spacer System Settings',
        'Header & Top Bar Spacer System',
        'manage_options',
        'dhss-settings',
        'dhss_render_settings_page'
    );
}


/*--------------------------------------------------------------
# Register Settings
--------------------------------------------------------------*/

add_action('admin_init', 'dhss_register_settings');

function dhss_register_settings() {

    register_setting('dhss_settings_group', 'dhss_enabled');
    register_setting('dhss_settings_group', 'dhss_header_type');
    register_setting('dhss_settings_group', 'dhss_top_bar_present');

    register_setting('dhss_settings_group', 'dhss_spacer_bg_color');

    // Removing spacer below a custom breakpoint
    register_setting('dhss_settings_group', 'dhss_remove_on_mobile_breakpoint', [
        'type' => 'string',
        'sanitize_callback' => function($val) {
            return $val === '' ? '' : intval($val);
        },
        'default' => '',
    ]);

    register_setting('dhss_settings_group', 'dhss_override_height');

    register_setting('dhss_settings_group', 'dhss_transparency_breakpoint', [
        'type' => 'integer',
        'sanitize_callback' => 'intval',
        'default' => 1200,
    ]);

    register_setting('dhss_settings_group', 'dhss_remove_padding_top');
    register_setting('dhss_settings_group', 'dhss_remove_margin_top');

    register_setting('dhss_settings_group', 'dhss_custom_css');
    
    register_setting('dhss_settings_group', 'dhss_content_selector', [
        'type' => 'string',
        'sanitize_callback' => 'sanitize_text_field',
        'default' => '#site-content',
    ]);
    
    register_setting('dhss_settings_group', 'dhss_top_bar_selector', [
        'type' => 'string',
        'sanitize_callback' => 'sanitize_text_field',
        'default' => '#top-bar-wrapper',
    ]);
    
    register_setting('dhss_settings_group', 'dhss_has_mobile_top_bar');

    register_setting('dhss_settings_group', 'dhss_mobile_top_bar_selector', [
        'type' => 'string',
        'sanitize_callback' => 'sanitize_text_field',
        'default' => '#top-bar-mobile',
    ]);
    
    register_setting('dhss_settings_group', 'dhss_push_header_down');
}


/*--------------------------------------------------------------
# Admin Styles
--------------------------------------------------------------*/

add_action('admin_enqueue_scripts', 'dhss_enqueue_admin_styles');

function dhss_enqueue_admin_styles($hook) {
    if ($hook !== 'settings_page_dhss-settings') return;

    wp_enqueue_style(
        'dhss-admin-style',
        plugin_dir_url(__FILE__) . 'css/settings-page.css',
        [],
        '1.0.0'
    );
}


/*--------------------------------------------------------------
# Add Settings link in Plugins List
--------------------------------------------------------------*/

add_filter('plugin_action_links_' . plugin_basename(__FILE__), 'dhss_add_settings_link');

function dhss_add_settings_link($links) {
    $settings_url = admin_url('options-general.php?page=dhss-settings');
    $settings_link = '<a href="' . esc_url($settings_url) . '">Settings</a>';
    array_unshift($links, $settings_link);
    return $links;
}


/*--------------------------------------------------------------
# Settings Page HTML
--------------------------------------------------------------*/

function dhss_render_settings_page() {
    ?>
    <div class="wrap">
        <h1>Dynamic Header Spacer System</h1>
        <div style="background: #f9f9f9; border-left: 4px solid #0073aa; padding: 15px 20px; margin: 20px 0; max-width: 100%;">
            <p style="margin: 0; font-size: 14px; color: #333;">
                This plugin inserts a dynamic spacer between the sticky header (and optional top bar) and the site content, helping prevent overlap and layout issues across different screen sizes.
            </p>
            <p style="margin: 12px 0 0; font-size: 14px; color: #333;">
                If the theme you're working on doesn't already include a widget area above the header, one will need to be added before enabling the top bar option. Note where it should be injected (above or inside the header), since that can affect layout and styling.
            </p>
            </p>
            <p style="margin: 12px 0 0; font-size: 14px; color: #333;">
                This plugin does <strong>not</strong> adjust the header’s design. For example, if the logo is dark and the home page hero uses a dark overlay, you’ll need to manually change the header to opaque via CSS. Always review pages after enabling the spacer to ensure consistency.
            </p>
        </div>

        <h2>Spacer Behavior Settings</h2>
        <form method="post" action="options.php">
            <?php settings_fields('dhss_settings_group'); ?>
            <?php do_settings_sections('dhss_settings_group'); ?>

            <table class="form-table">

                <tr>
                    <th>Enable Spacer System</th>
                    <td>
                        <input type="checkbox" name="dhss_enabled" value="1"
                            <?php checked(1, get_option('dhss_enabled')); ?> />
                    </td>
                </tr>

                <tr>
                    <th>Header Type</th>
                    <td>
                        <select name="dhss_header_type">
                            <?php
                            $options = [
                                'sticky_opaque'      => 'Sticky (Opaque)',
                                'sticky_transparent' => 'Sticky (Transparent)',
                                'semi_transparent'   => 'Sticky (Semi Transparent)',
                                'non_sticky'         => 'Static (Does Not Stick)',
                                'unknown'            => 'Not Sure / Unknown'
                            ];
                            $current = get_option('dhss_header_type');

                            foreach ($options as $value => $label) {
                                echo '<option value="' . esc_attr($value) . '" '
                                    . selected($current, $value, false) . '>'
                                    . esc_html($label) . '</option>';
                            }
                            ?>
                        </select>
                    </td>
                </tr>

                <tr>
                    <th>Is There a Top Bar?</th>
                    <td>
                        <input type="checkbox" name="dhss_top_bar_present" value="1"
                            <?php checked(1, get_option('dhss_top_bar_present')); ?> />
                        <p class="description">
                            If you’re using a Sticky Transparent or Semi-Transparent header, the spacer will always use the top bar height on desktop. This applies even if the checkbox above is unchecked, since transparent headers rely on the top bar for spacing.
                        </p>
                    </td>
                </tr>

                <tr>
                    <th>Header Transparency Breakpoint (px)</th>
                    <td>
                        <input type="number" name="dhss_transparency_breakpoint"
                               value="<?php echo esc_attr(get_option('dhss_transparency_breakpoint', 1200)); ?>"
                               min="0" step="1" style="width:100px;">
                        <p class="description">
                            This is the screen width where the header stops being transparent and becomes opaque.
                            Above this width, the spacer only accounts for the top bar. Below it, the spacer accounts
                            for both the header and the top bar.
                        </p>
                    </td>
                </tr>
                
                <tr>
                    <th>Content Container Selector</th>
                    <td>
                        <input type="text" name="dhss_content_selector"
                               value="<?php echo esc_attr(get_option('dhss_content_selector', '#site-content')); ?>"
                               class="regular-text" />
                        <p class="description">
                            CSS selector for the main content container where the spacer will be inserted. 
                            Default is <code>#site-content</code>. Newer themes may use different selectors like <code>#content</code> or <code>.site-content</code>.
                        </p>
                    </td>
                </tr>

                <tr>
                    <th>Top Bar Selector</th>
                    <td>
                        <input type="text" name="dhss_top_bar_selector"
                               value="<?php echo esc_attr(get_option('dhss_top_bar_selector', '#top-bar-wrapper')); ?>"
                               class="regular-text" />
                        <p class="description">
                            CSS selector for the top bar element. Default is <code>#top-bar-wrapper</code>. 
                            Some themes may use <code>#top-bar</code> or other selectors.
                        </p>
                    </td>
                </tr>
                
                <tr>
                    <th>Does top bar use a different selector on mobile?</th>
                    <td>
                        <input type="checkbox" name="dhss_has_mobile_top_bar" value="1"
                            <?php checked(1, get_option('dhss_has_mobile_top_bar')); ?> />
                        <p class="description">
                            Enable this if your theme uses separate page templates for mobile with a different top bar ID (e.g., <code>#top-bar-mobile</code>).
                        </p>
                    </td>
                </tr>

                <tr>
                    <th>Mobile Top Bar Selector</th>
                    <td>
                        <input type="text" name="dhss_mobile_top_bar_selector"
                               value="<?php echo esc_attr(get_option('dhss_mobile_top_bar_selector', '#top-bar-mobile')); ?>"
                               class="regular-text" />
                        <p class="description">
                            CSS selector for the mobile top bar element. Default is <code>#top-bar-mobile</code>. 
                            Only used when "Has mobile top bar" is enabled and the element exists on the page.
                        </p>
                    </td>
                </tr>
                
                <tr>
                    <th>Push Header Down by Top Bar Height?</th>
                    <td>
                        <input type="checkbox" name="dhss_push_header_down" value="1"
                            <?php checked(1, get_option('dhss_push_header_down')); ?> />
                        <p class="description">
                            Enable this when both the top bar and header use <code>position: fixed</code>. 
                            The plugin will dynamically position the header below the top bar to prevent overlap. 
                            <strong>Only use this for themes where the top bar is outside #wrapper.</strong>
                        </p>
                    </td>
                </tr>

            </table>


            <h2>Spacer Appearance Settings</h2>
            <table class="form-table">

                <tr>
                    <th>Spacer Background Color (Optional)</th>
                    <td>
                        <input type="text" name="dhss_spacer_bg_color"
                               value="<?php echo esc_attr(get_option('dhss_spacer_bg_color', '')); ?>"
                               class="regular-text" />
                        <p class="description">Optional background color for the spacer (HEX or RGBA). Default is transparent. </p>
                    </td>
                </tr>

                <tr>
                    <th>Remove Spacer Below This Width (px)</th>
                    <td>
                        <input type="number" name="dhss_remove_on_mobile_breakpoint"
                               value="<?php echo esc_attr(get_option('dhss_remove_on_mobile_breakpoint', '')); ?>"
                               min="0" step="1" style="width:100px;">
                        <p class="description">
                            Optional. If set, the spacer will be hidden below this screen width.
                            Leave blank to disable.
                        </p>
                    </td>
                </tr>

                <tr>
                    <th>Manual Height Override (px)</th>
                    <td>
                        <input type="number" name="dhss_override_height"
                               value="<?php echo esc_attr(get_option('dhss_override_height', '')); ?>"
                               min="0" />
                        <p class="description">Optional fixed spacer height in pixels. Leave blank to use automatic height.</p>
                    </td>
                </tr>

                <tr>
                    <th>Remove padding-top from content container?</th>
                    <td>
                        <input type="checkbox" name="dhss_remove_padding_top" value="1"
                            <?php checked(1, get_option('dhss_remove_padding_top')); ?> />
                        <p class="description">Removes any theme-applied padding-top from the content container specified above.</p>
                    </td>
                </tr>

                <tr>
                    <th>Remove margin-top from content container?</th>
                    <td>
                        <input type="checkbox" name="dhss_remove_margin_top" value="1"
                            <?php checked(1, get_option('dhss_remove_margin_top')); ?> />
                        <p class="description">Removes any theme-applied margin-top from the content container specified above.</p>
                    </td>
                </tr>

                <tr>
                    <th>Custom CSS</th>
                    <td>
                        <textarea name="dhss_custom_css" rows="10" cols="50"
                            class="large-text code"><?php echo esc_textarea(get_option('dhss_custom_css')); ?></textarea>
                    <p class="description">Use this to inject additional CSS (e.g. styling the top bar wrapper). This will be loaded on the front end if the spacer system is enabled.</p>
                    </td>
                </tr>

            </table>

            <?php submit_button(); ?>
        </form>
            <h2 style="margin-top: 40px;">FAQ</h2>

            <div class="dhss-faq-wrapper">
                <details class="dhss-faq">
                    <summary>What header type should I choose?</summary>
                    <div>
                        <p>Use <strong>Sticky (Opaque)</strong> if the header always has a solid background. Choose <strong>Sticky (Transparent)</strong> if it overlaps content and you need the spacer to help push it down.</p>
                        <p><strong>Semi-Transparent</strong> is for headers that fade in opacity on scroll. Only use <strong>Non-Sticky</strong> if the header doesn’t stick to the top at all.</p>
                    </div>
                </details>

                <details class="dhss-faq">
                    <summary>What if my theme doesn’t have a top bar widget area?</summary>
                    <div>
                        <p>A designated top bar widget area will need to be added to the theme before this option can be used. Note whether the bar should be injected <strong>above</strong> or <strong>inside</strong> the header, as this affects layout and styling.</p>
                    </div>
                </details>

                <details class="dhss-faq">
                    <summary>Does this plugin change header styles?</summary>
                    <div>
                        <p>No. It only inserts a spacer. You’ll still need to update header background colors or transparency using CSS if needed.</p>
                    </div>
                </details>
                
                <details class="dhss-faq">
                    <summary>How do I create the top bar as a block pattern?</summary>
                    <div>
                        <p>Go to <strong>Appearance > Block Patterns > Add New Pattern</strong>. Name it <em>Top Bar</em> and add a <strong>Kadence Row Layout or Kadence Section</strong>.</p>
                        <ul>
                            <li>Use 1–4 columns based on layout needs</li>
                            <li>Keep fonts at 18px or smaller</li>
                            <li>Use exact theme colors</li>
                            <li>Add <code>top-bar-inner-kadence</code> class to the Row Layout block</li>
                            <li>Add any custom classes needed for styling</li>
                        </ul>
                        <p>Once styled, save the pattern for reuse.</p>
                    </div>
                </details>

                <details class="dhss-faq">
                    <summary>How do I add it to the top bar widget?</summary>
                    <div>
                        <p>Go to <strong>Appearance > Widgets</strong> and find the <strong>Top Bar</strong> widget area. Then:</p>
                        <ul>
                            <li>Add a <strong>Reusable Block</strong> widget</li>
                            <li>Select the Top Bar pattern you created</li>
                            <li>Use <code>!Top Bar</code> as the widget title (for backend clarity)</li>
                            <li>Give the widget the ID of #top-bar-wrapper</li>
                        </ul>
                    </div>
                </details>

                <details class="dhss-faq">
                    <summary>How do I use the plugin after setup?</summary>
                    <div>
                        <ol>
                            <li>Enable the spacer system on this page</li>
                            <li>Select the correct header type</li>
                            <li>Toggle if a top bar is present</li>
                            <li>(Optional) Add a spacer background, mobile rule, or height override, etc</li>
                        </ol>
                        <p>Make sure to visually review pages after setup to confirm layout and readability.</p>
                    </div>
                </details>
                
                <details class="dhss-faq">
                    <summary>Can I hide the spacer on mobile?</summary>
                    <div>
                        <p>Yes. Use the <strong>Remove Spacer Below This Width (px)</strong> field. Leave it blank to keep the spacer active everywhere.</p>
                    </div>
                </details>
                
                <details class="dhss-faq">
                    <summary>How does the transparency breakpoint work?</summary>
                    <div>
                        <p>If your header is transparent on desktop and becomes opaque on tablet or mobile, enter that breakpoint width. Above that width, the spacer only accounts for the top bar. Below it, the spacer accounts for the full header + top bar.</p>
                    </div>
                </details>
                
                <details class="dhss-faq">
                    <summary>When should I use "Push Header Down by Top Bar Height"?</summary>
                    <div>
                        <p>Use this feature when your theme has <strong>both the top bar and header set to <code>position: fixed</code></strong>, which causes them to overlap at the top of the viewport.</p>
                        <p>This is most common in newer themes where the top bar is placed <strong>outside</strong> the <code>#wrapper</code> container. The plugin will dynamically calculate the top bar height and position the header below it using inline <code>top</code> styles.</p>
                        <p><strong>Do not enable this</strong> if your header and top bar already stack correctly, or if the top bar is inside the header.</p>
                    </div>
                </details>
                
                <details class="dhss-faq">
                    <summary>My theme uses separate mobile page templates with a different top bar ID. How do I handle this?</summary>
                    <div>
                        <p>Some themes use separate page templates for mobile versions (e.g., <code>/home-page-m</code>) that load a different top bar element like <code>#top-bar-mobile</code>.</p>
                        <p>Enable the <strong>"Does top bar use a different selector on mobile?"</strong> checkbox and specify the mobile top bar selector. The plugin will automatically detect which top bar exists on the current page and use that for height calculations.</p>
                        <p>If the mobile top bar selector doesn't exist on a page, the plugin will fall back to the desktop top bar selector.</p>
                    </div>
                </details>
                
                <details class="dhss-faq">
                    <summary>What happens if I enter a manual spacer height?</summary>
                    <div>
                        <p>It will override the auto-calculated height. Only use this if you're troubleshooting a layout issue or need consistent spacing.</p>
                    </div>
                </details>

                <details class="dhss-faq">
                    <summary>Do I need to adjust CSS after setup?</summary>
                    <div>
                        <p>Usually just minor tweaks. If the top bar was injected <strong>inside</strong> the header, you may see extra spacing. Use DevTools to inspect and SiteOrigin CSS to adjust padding or alignments. If you prefer, you can also add your custom styles directly in the Custom CSS field on this settings page. This is useful for styling the spacer or top bar wrapper (like changing background colors, font sizes, or alignment).</p>
                    </div>
                </details>
            </div>
    </div>
    <?php
}


/*--------------------------------------------------------------
# Custom CSS Output (user-provided)
--------------------------------------------------------------*/

add_action('wp_head', 'dhss_output_custom_css');

function dhss_output_custom_css() {
    if (!get_option('dhss_enabled')) return;

    $custom_css = trim(get_option('dhss_custom_css', ''));

    if ($custom_css !== '') {
        echo '<style id="dhss-custom-css">' . wp_strip_all_tags($custom_css) . '</style>';
    }
}


/*--------------------------------------------------------------
# Top Bar CSS Output
--------------------------------------------------------------*/

function dhss_output_top_bar_css() {
    if (!get_option('dhss_top_bar_present')) return;

    echo '<style>
        .top-bar-inner,
        .top-bar-inner-kadence .kt-row-column-wrap {
            max-width: clamp(320px,90vw,1140px);
            margin: 0 auto;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: center;
        }
    </style>';
}


/*--------------------------------------------------------------
# Inject Front-End Script
--------------------------------------------------------------*/

add_action('wp_footer', 'dhss_inject_spacer_script');

function dhss_inject_spacer_script() {
    if (!get_option('dhss_enabled')) return;

    ob_start();
    dhss_output_script_v12(
        get_option('dhss_spacer_bg_color'),
        get_option('dhss_remove_on_mobile_breakpoint'),
        get_option('dhss_override_height')
    );
    echo ob_get_clean();
}


/*--------------------------------------------------------------
# Main Spacer Logic (JS Output)
--------------------------------------------------------------*/

function dhss_output_script_v12($spacer_bg_color, $remove_on_mobile_breakpoint, $override_height) {

    dhss_output_top_bar_css();

    // Remove padding/margin if toggled
    $remove_padding = get_option('dhss_remove_padding_top');
    $remove_margin  = get_option('dhss_remove_margin_top');
    $content_selector = get_option('dhss_content_selector', '#site-content');

    if ($remove_padding || $remove_margin) {
        echo '<style id="dhss-sitecontent-cleanup">' . esc_html($content_selector) . ' {'; // UPDATED
        if ($remove_padding) echo 'padding-top:0!important;';
        if ($remove_margin) echo 'margin-top:0!important;';
        echo '}</style>';
    }
    ?>

<script>
(function () {

    const dhssSettings = {
        bgColor: <?php echo json_encode($spacer_bg_color); ?>,
        removeOnMobileBreakpoint: <?php echo json_encode($remove_on_mobile_breakpoint); ?>,
        overrideHeight: <?php echo json_encode($override_height); ?>,
        transparencyBreakpoint: <?php echo intval(get_option('dhss_transparency_breakpoint', 1200)); ?>,
        headerType: <?php echo json_encode(get_option('dhss_header_type')); ?>,
        topBarPresent: <?php echo json_encode(get_option('dhss_top_bar_present')); ?>,
        contentSelector: <?php echo json_encode(get_option('dhss_content_selector', '#site-content')); ?>,
        topBarSelector: <?php echo json_encode(get_option('dhss_top_bar_selector', '#top-bar-wrapper')); ?>,
        hasMobileTopBar: <?php echo json_encode(get_option('dhss_has_mobile_top_bar')); ?>, // NEW
        mobileTopBarSelector: <?php echo json_encode(get_option('dhss_mobile_top_bar_selector', '#top-bar-mobile')); ?>,
        pushHeaderDown: <?php echo json_encode(get_option('dhss_push_header_down')); ?>
    };

    let recalcTimer = null;

    function detectTopBar() {
        // First, if mobile top bar is enabled, check if that element exists
        if (dhssSettings.hasMobileTopBar) {
            const mobileTopBar = document.querySelector(dhssSettings.mobileTopBarSelector);
            if (mobileTopBar) return mobileTopBar;
        }

        // Then try the desktop custom selector from settings
        const customTopBar = document.querySelector(dhssSettings.topBarSelector);
        if (customTopBar) return customTopBar;

        // Fall back to class-based detection
        const selectors = [
            '.top-bar-inner-kadence .kt-row-column-wrap',
            '.top-bar-inner-kadence',
            '.top-bar-inner',
            '.top-bar',
            '.site-header-topbar',
            '.kv-top-bar'
        ];

        for (const s of selectors) {
            const found = document.querySelector(s);
            if (found) return found;
        }

        return null;
    }

    function calculateSpacerHeight() {
        const header = document.getElementById("header-wrap");
        const topBar = detectTopBar();

        const headerHeight = header ? header.getBoundingClientRect().height : 0;
        const topBarHeight = topBar ? topBar.getBoundingClientRect().height : 0;

        const topBarInside = header && topBar ? header.contains(topBar) : false;

        // Manual override always wins
        if (dhssSettings.overrideHeight) {
            return parseInt(dhssSettings.overrideHeight, 10);
        }

        // No top bar declared > header only
        if (!dhssSettings.topBarPresent) {
            return headerHeight - 1;
        }

        // Normal calculation
        let total = headerHeight;
        if (!topBarInside) {
            total += topBarHeight;
        }

        return total - 1;
    }
    
    function measureWithoutTransition(element, callback) {
        if (!element) return callback();

        const previousTransition = element.style.transition;
        element.style.transition = "none";

        // Force reflow
        element.offsetHeight;

        const result = callback();

        // Restore transition
        element.style.transition = previousTransition;

        return result;
    }

    // Push header down by top bar height
    function updateHeaderPosition() {
        if (!dhssSettings.pushHeaderDown) return;

        const topBar = detectTopBar();
        const header = document.getElementById("header-wrap");
        
        if (!topBar || !header) return;

        const topBarHeight = topBar.getBoundingClientRect().height;
        header.style.top = topBarHeight + "px";
    }

    function updateSpacer() {
        const content = document.querySelector(dhssSettings.contentSelector);
        if (!content) return;

        let spacer = document.getElementById("header-spacer");
        if (!spacer) {
            spacer = document.createElement("div");
            spacer.id = "header-spacer";
            spacer.style.width = "100%";
            spacer.style.display = "block";
            spacer.style.transition = "height 0.15s ease-out";
            content.parentNode.insertBefore(spacer, content);
        }

        // Optional mobile removal
        const removeBp = parseInt(dhssSettings.removeOnMobileBreakpoint, 10);
        if (removeBp && window.innerWidth < removeBp) {
            spacer.style.display = "none";
            spacer.style.height = "0px";
            return;
        }

        // Transparent desktop + NO top bar > no spacer at all
        const transparentDesktop =
            (dhssSettings.headerType === "sticky_transparent" ||
             dhssSettings.headerType === "semi_transparent") &&
            window.innerWidth >= dhssSettings.transparencyBreakpoint;

        if (transparentDesktop && !dhssSettings.topBarPresent) {
            spacer.style.display = "none";
            spacer.style.height = "0px";
            return;
        }

        // Spacer active
        spacer.style.display = "block";
        const header = document.getElementById("header-wrap");

        const height = measureWithoutTransition(header, () => {
            return calculateSpacerHeight();
        });

        spacer.style.height = height + "px";

        if (dhssSettings.bgColor) {
            spacer.style.backgroundColor = dhssSettings.bgColor;
        }
    }

    function handleResize() {
        clearTimeout(recalcTimer);

        recalcTimer = setTimeout(() => {
            // Update header position first
            updateHeaderPosition();

            // Then update spacer
            updateSpacer();

            // Second pass: after layout + paint settles
            requestAnimationFrame(() => {
                updateHeaderPosition();
                updateSpacer();
            });
        }, 80);
    }

    function observeHeader() {
        const header = document.getElementById("header-wrap");
        if (header && typeof ResizeObserver !== "undefined") {
            const obs = new ResizeObserver(() => {
                updateHeaderPosition();
                updateSpacer();
            });
            obs.observe(header);
        }
    }

    // Run header positioning on load
    window.addEventListener("load", () => {
        updateHeaderPosition();
        updateSpacer();
    });
    
    window.addEventListener("resize", handleResize);
    window.addEventListener("scroll", () => {
        updateHeaderPosition();
        updateSpacer();
    });
    window.addEventListener("orientationchange", handleResize);
    document.addEventListener("click", () => {
        updateHeaderPosition();
        updateSpacer();
    });

    observeHeader();

})();
</script>
    <?php
}