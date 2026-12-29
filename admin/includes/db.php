<?php
declare(strict_types=1);

/**
 * Admin uses the same centralized mysqli connection as the storefront.
 */
require_once dirname(__DIR__, 2) . '/includes/db.php';