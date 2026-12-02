<?php
/**
 * Blocksy Child Theme — Lean Loader
 *
 * This file defines constants and loads the module loader.
 * All logic lives in inc/ — keep this file minimal.
 *
 * @package Blocksy_Child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Theme version — read from style.css `Version:` header (single source of truth).
 *
 * Why not a hardcoded constant: 2026-05-08 audit caught style.css `1.1.1`
 * drifting from a hardcoded `BLOCKSY_CHILD_VERSION = 1.1.4`. Two version
 * sources = inevitable drift. This pattern derives the constant from the
 * style.css header at boot, so bumping `Version:` in style.css alone is
 * enough — no manual two-place sync.
 *
 * `wp_get_theme()` is cached internally by WordPress (see
 * WP_Theme::__construct), so this is a one-time stat per request.
 *
 * Per-asset cache-busting still uses `filemtime()` in `inc/enqueue.php`
 * for surgical bust on individual file changes. `BLOCKSY_CHILD_VERSION`
 * is informational (CHANGELOG references, admin display, conditional
 * logic for forks).
 */
define( 'BLOCKSY_CHILD_VERSION', wp_get_theme( 'blocksy-child' )->get( 'Version' ) );

// Filesystem path to child theme root (with trailing slash).
define( 'BLOCKSY_CHILD_PATH', trailingslashit( get_stylesheet_directory() ) );

// URL to child theme root (with trailing slash).
define( 'BLOCKSY_CHILD_URL', trailingslashit( get_stylesheet_directory_uri() ) );

/**
 * Per-site feature switches (custom/features.php, deployed with custom/ by bc-site-customizations). Loaded BEFORE the
 * module loader so a `blocksy_child_feature_enabled` filter can keep an optional module from loading at all
 * (custom/custom.php loads after the modules, too late for that). Optional: most sites have no such file.
 */
if ( file_exists( BLOCKSY_CHILD_PATH . 'custom/features.php' ) ) {
	require_once BLOCKSY_CHILD_PATH . 'custom/features.php';
}

// Load the module loader — everything else is bootstrapped from there.
require_once BLOCKSY_CHILD_PATH . 'inc/loader.php';

/**
 * Per-site overrides deployed by the bc-site-customizations monorepo (PR reviewed,
 * SSH synced into this exact path). Optional: not every site has this directory.
 */
if ( file_exists( BLOCKSY_CHILD_PATH . 'custom/custom.php' ) ) {
	require_once BLOCKSY_CHILD_PATH . 'custom/custom.php';
}

/**
 * PageSpeed / performance modules — opt-in, per-client-gated (inc/perf/).
 *
 * Loaded AFTER custom/custom.php on purpose (plan Global Constraint 3): a
 * per-site override may define the BLOCKSY_CHILD_PERF_FEATURES constant or
 * hook the `blocksy_child_perf_features` filter, and the perf loader's
 * opt-in resolution (blocksy_child_perf_enabled_features() in
 * inc/perf/helpers.php) must see those before it decides which
 * inc/perf/<feature>.php modules to load. The perf loader itself still
 * runs here at theme-load time — not deferred onto a later hook — so its
 * own hook registrations are in place as early as any other module's.
 */
require_once BLOCKSY_CHILD_PATH . 'inc/perf/loader.php';
