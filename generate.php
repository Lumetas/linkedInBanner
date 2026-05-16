<?php
echo "\n";
echo "═══════════════════════════════════════════════════════\n";
echo "   LinkedIn Banner Generator - PHP + Laravel Edition   \n";
echo "═══════════════════════════════════════════════════════\n\n";

if(!extension_loaded('gd')) {
    die("❌ Ошибка: GD library not loaded. Please install it and try again.\n");
}

// Запускаем генерацию
require_once 'bannerGenerator.php';

