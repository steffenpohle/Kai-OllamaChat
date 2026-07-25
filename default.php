<?php

define('OLLAMA_URL', 'http://127.0.0.1:11434');
define('CONFIG_PATH', '/var/lib/KaI');
define('CONFIG_FILE', CONFIG_PATH . '/config.json');
define('CHAT_HISTORY_FILE', CONFIG_PATH . '/chat.history.data');
define('MAIL_FROM', getenv('MAIL_FROM') ?: 'noreply@kai.local');
define('MAIL_FROM_NAME', getenv('MAIL_FROM_NAME') ?: 'KaI');
define('APP_BASE_URL', getenv('APP_BASE_URL') ?: 'http://127.0.0.1/KaI-OllamaChat');

