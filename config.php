<?php
// Database configuration.
// In production/cloud hosting, set PREPPANDA_DB_* environment variables
// instead of editing credentials in this file.
define('DB_HOST', getenv('PREPPANDA_DB_HOST') ?: '127.0.0.1');
define('DB_PORT', (int)(getenv('PREPPANDA_DB_PORT') ?: 3306));
define('DB_NAME', getenv('PREPPANDA_DB_NAME') ?: 'preppanda');
define('DB_USER', getenv('PREPPANDA_DB_USER') ?: 'root');
define('DB_PASS', getenv('PREPPANDA_DB_PASS') !== false ? getenv('PREPPANDA_DB_PASS') : 'Melston@5');
define('DB_SSL', filter_var(getenv('PREPPANDA_DB_SSL') ?: 'false', FILTER_VALIDATE_BOOLEAN));
