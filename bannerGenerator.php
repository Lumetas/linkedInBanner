<?php
/**
 * LinkedIn Banner Generator для PHP + Laravel специалиста
 * Размер баннера: 1584 x 396 пикселей (рекомендуемый LinkedIn)
 */

// Создаем изображение
$width = 1584;
$height = 396;
require_once 'config.php';
$img = imagecreatetruecolor($width, $height);

// Функция для конвертации HEX в RGB
function hex2rgb($hex) {
    $hex = str_replace('#', '', $hex);
    if(strlen($hex) == 3) {
        $r = hexdec(substr($hex,0,1).substr($hex,0,1));
        $g = hexdec(substr($hex,1,1).substr($hex,1,1));
        $b = hexdec(substr($hex,2,1).substr($hex,2,1));
    } else {
        $r = hexdec(substr($hex,0,2));
        $g = hexdec(substr($hex,2,2));
        $b = hexdec(substr($hex,4,2));
    }
    return [$r, $g, $b];
}

// Функция для добавления текста с обводкой
function addTextWithShadow($img, $font, $size, $angle, $x, $y, $color, $shadowColor, $text) {
    imagettftext($img, $size, $angle, $x + 2, $y + 2, $shadowColor, $font, $text);
    imagettftext($img, $size, $angle, $x, $y, $color, $font, $text);
}

// Инициализация цветов

// Заливка фона
$bgColor = imagecolorallocate($img, $bgPrimary[0], $bgPrimary[1], $bgPrimary[2]);
imagefilledrectangle($img, 0, 0, $width, $height, $bgColor);

// Декоративная полоса сверху
$accentColor = imagecolorallocate($img, $accent[0], $accent[1], $accent[2]);
imagefilledrectangle($img, 0, 0, $width, 5, $accentColor);

// Декоративный градиентный оверлей (имитация)
/* for($i = 0; $i < 200; $i++) { */
/*     $alpha = 5 - ($i / 40); */
/*     $gradColor = imagecolorallocatealpha($img, $accent[0], $accent[1], $accent[2], $alpha); */
/*     imagefilledrectangle($img, $width - 300 + ($i/2), $height - 150 + ($i/3), $width, $height, $gradColor); */
/* } */
/**/
// Геометрические узоры на фоне
$secColor = imagecolorallocatealpha($img, $bgSecondary[0], $bgSecondary[1], $bgSecondary[2], 50);
for($i = 0; $i < 15; $i++) {
    imagefilledellipse($img, rand(0, $width), rand(0, $height), rand(100, 300), rand(100, 300), $secColor);
}

// Путь к шрифту (замените на путь к вашему TTF файлу)
// Для работы нужен шрифт. Можно использовать системный или скачать Inter
$fontPath = __DIR__ . '/fonts/Inter-Medium.ttf'; // Скачайте с https://fonts.google.com/specimen/Inter
$fontBold = __DIR__ . '/fonts/Inter-Bold.ttf';
$fontCode = __DIR__ . '/fonts/JetBrainsMono-Regular.ttf'; // Моноширинный шрифт для кода

// Если шрифтов нет, используем встроенный (но он не поддерживает русский)
if(!file_exists($fontPath)) {
    $fontPath = 5; // Встроенный шрифт
    $fontBold = 5;
    $fontCode = 5;
}

// Текст баннера

// Блок с кодом

// Фон для блока с кодом
$codeBgColor = imagecolorallocatealpha($img, $codeBg[0], $codeBg[1], $codeBg[2], 80);

// Рисуем блок кода с закругленными углами
imagefilledrectangle($img, $codeBlockX, $codeBlockY, $codeBlockX + $codeBlockWidth, $codeBlockY + $codeBlockHeight, $codeBgColor);

// Рамка блока кода
$borderColor = imagecolorallocate($img, 58, 63, 64);
imagerectangle($img, $codeBlockX, $codeBlockY, $codeBlockX + $codeBlockWidth, $codeBlockY + $codeBlockHeight, $borderColor);

// Маленькие точки для имитации окна терминала
$dotColor = imagecolorallocate($img, 239, 91, 43);
imagefilledellipse($img, $codeBlockX + 20, $codeBlockY + 18, 10, 10, $dotColor);
$dotColor2 = imagecolorallocate($img, 246, 196, 146);
imagefilledellipse($img, $codeBlockX + 38, $codeBlockY + 18, 10, 10, $dotColor2);
$dotColor3 = imagecolorallocate($img, 112, 128, 112);
imagefilledellipse($img, $codeBlockX + 56, $codeBlockY + 18, 10, 10, $dotColor3);

// Вывод кода с подсветкой синтаксиса
if (file_exists($fontCode) && $fontCode != 5) {
    $lineHeight = 24;
    $startY = $codeBlockY + 45;
    $codeX = $codeBlockX + 20;
    $charWidth = 10; // Для JetBrainsMono при 13px ширина символа ~8px
    
    $colors = [
        'keyword' => imagecolorallocate($img, $codeKeyword[0], $codeKeyword[1], $codeKeyword[2]),
        'class'   => imagecolorallocate($img, $codeClass[0], $codeClass[1], $codeClass[2]),
        'string'  => imagecolorallocate($img, $codeString[0], $codeString[1], $codeString[2]),
        'var'     => imagecolorallocate($img, $codeVar[0], $codeVar[1], $codeVar[2]),
        'default' => imagecolorallocate($img, $codeText[0], $codeText[1], $codeText[2]),
    ];
    
    $lineNum = 1;
    foreach ($codeLines as $line) {
        $y = $startY + ($lineNum - 1) * $lineHeight;
        
        // Разбиваем строку на части с подсветкой
        $parts = [];
        
        // Находим все вхождения для подсветки
        $highlightMap = [];
        
        // Ключевые слова
        if (preg_match_all('/\b(Route::\w+|function|return|map|if|else|foreach|while|new|public|private|protected)\b/', $line, $matches, PREG_OFFSET_CAPTURE)) {
            foreach ($matches[0] as $match) {
                $highlightMap[$match[1]] = ['type' => 'keyword', 'len' => strlen($match[0])];
            }
        }
        
        // Классы (с большой буквы)
        if (preg_match_all('/\b[A-Z][a-zA-Z0-9]+\b/', $line, $matches, PREG_OFFSET_CAPTURE)) {
            foreach ($matches[0] as $match) {
                $highlightMap[$match[1]] = ['type' => 'class', 'len' => strlen($match[0])];
            }
        }
        
        // Строки
        if (preg_match_all('/\'[^\']*\'|"[^"]*"/', $line, $matches, PREG_OFFSET_CAPTURE)) {
            foreach ($matches[0] as $match) {
                $highlightMap[$match[1]] = ['type' => 'string', 'len' => strlen($match[0])];
            }
        }
        
        // Переменные
        if (preg_match_all('/\$[a-zA-Z_][a-zA-Z0-9_]*/', $line, $matches, PREG_OFFSET_CAPTURE)) {
            foreach ($matches[0] as $match) {
                $highlightMap[$match[1]] = ['type' => 'var', 'len' => strlen($match[0])];
            }
        }
        
        // Сортируем по позиции
        ksort($highlightMap);
        
        // Рисуем строку
        $pos = 0;
        $strLen = strlen($line);
        
        while ($pos < $strLen) {
            if (isset($highlightMap[$pos])) {
                $highlight = $highlightMap[$pos];
                $text = substr($line, $pos, $highlight['len']);
                $color = $colors[$highlight['type']];
                imagettftext($img, 13, 0, $codeX + $pos * $charWidth, $y, $color, $fontCode, $text);
                $pos += $highlight['len'];
            } else {
                imagettftext($img, 13, 0, $codeX + $pos * $charWidth, $y, $colors['default'], $fontCode, $line[$pos]);
                $pos++;
            }
        }
        
        $lineNum++;
    }
}

// Основной текст
$primaryColor = imagecolorallocate($img, $textPrimary[0], $textPrimary[1], $textPrimary[2]);
$secondaryColor = imagecolorallocate($img, $textSecondary[0], $textSecondary[1], $textSecondary[2]);
$accentColor = imagecolorallocate($img, $accent[0], $accent[1], $accent[2]);


$laravelText = "";
$textColor = imagecolorallocate($img, $accent[0], $accent[1], $accent[2]);
// Функция для получения высоты текста и смещения до baseline
function getTextHeight($fontSize, $font, $text) {
    if (!$font || $font == 5) return ['height' => $fontSize, 'ascent' => $fontSize * 0.75];
    
    $bbox = imagettfbbox($fontSize, 0, $font, $text);
    if ($bbox === false) return ['height' => $fontSize, 'ascent' => $fontSize * 0.75];
    
    $minY = min($bbox[1], $bbox[3], $bbox[5], $bbox[7]);
    $maxY = max($bbox[1], $bbox[3], $bbox[5], $bbox[7]);
    $height = $maxY - $minY;
    $ascent = -$minY; // от baseline до верхней границы
    
    return ['height' => $height, 'ascent' => $ascent];
}

// Настройки отступов (межстрочные интервалы между блоками)
$spacing = [
    'afterMainTitle' => 15,      // после основного заголовка
    'afterSubTitle' => 12,       // после подзаголовка
    'afterDescription' => 20,    // после описания (до линии)
    'afterLine' => 25,           // после линии
    'afterName' => 15,           // после имени
];

if(file_exists($fontBold) && $fontBold != 5) {
    // Получаем метрики для каждого текста
    $metricsMain = getTextHeight($fontSizeMain, $fontBold, $mainText);
    $metricsSub = getTextHeight($fontSizeSub, $fontPath, $subText);
    $metricsDesc = getTextHeight($fontSizeDescription, $fontPath, $description);
    $metricsName = getTextHeight($fontSizeName, $fontPath, $nameText);
    $metricsTech = getTextHeight($fontSizeTech, $fontPath, $techStack);
    
    // Расчёт Y-координат (базовых линий)
    $currentY = $infoTextTopOffset;
    
    // 1. Правый верхний текст (Laravel)
    $laravelY = 110 + getTextHeight(48, $fontBold, $laravelText)['ascent'];
    imagettftext($img, 48, 0, $width - 280, $laravelY, $accentColor, $fontBold, $laravelText);
    
    // 2. Основной заголовок
    $mainY = $currentY + $metricsMain['ascent'];
    imagettftext($img, $fontSizeMain, 0, $infoTextLeft, $mainY, $primaryColor, $fontBold, $mainText);
    $currentY += $metricsMain['height'] + $spacing['afterMainTitle'];
    
    // 3. Подзаголовок
    $subY = $currentY + $metricsSub['ascent'];
    imagettftext($img, $fontSizeSub, 0, $infoTextLeft, $subY, $secondaryColor, $fontPath, $subText);
    $currentY += $metricsSub['height'] + $spacing['afterSubTitle'];
    
    // 4. Описание
    $descY = $currentY + $metricsDesc['ascent'];
    imagettftext($img, $fontSizeDescription, 0, $infoTextLeft, $descY, $secondaryColor, $fontPath, $description);
    $currentY += $metricsDesc['height'] + $spacing['afterDescription'];
    
    // 5. Декоративная линия
    $lineY = $currentY;
    imagefilledrectangle($img, $infoTextLeft + $infoDecorateLineWidth, $lineY, $infoTextLeft - 5, $lineY + 3, $accentColor);

    $currentY += 3 + $spacing['afterLine'];
    
    // 6. Имя
    $nameY = $currentY + $metricsName['ascent'];
    imagettftext($img, $fontSizeName, 0, $infoTextLeft, $nameY, $primaryColor, $fontPath, $nameText);
    $currentY += $metricsName['height'] + $spacing['afterName'];
    
    // 7. Стек технологий
    $techY = $currentY + $metricsTech['ascent'];
    $techColor = imagecolorallocate($img, 112, 128, 112);
    imagettftext($img, $fontSizeTech, 0, $infoTextLeft, $techY, $techColor, $fontPath, $techStack);
    
} else {
    // Fallback для GD шрифтов (приблизительные отступы)
    imagestring($img, 5, $width - 300, 100, $laravelText, $accentColor);
    imagestring($img, 5, $infoTextLeft, $infoTextTopOffset, $mainText, $primaryColor);
    imagestring($img, 4, $infoTextLeft, $infoTextTopOffset + 35, $subText, $secondaryColor);
    imagestring($img, 3, $infoTextLeft, $infoTextTopOffset + 65, $description, $secondaryColor);
    
    // Линия для fallback
    $lineY = $infoTextTopOffset + 95;
    imagefilledrectangle($img, $infoTextLeft, $lineY, $infoDecorateLineWidth, $lineY + 2, $accentColor);
    
    imagestring($img, 3, $infoTextLeft, $infoTextTopOffset + 120, $nameText, $primaryColor);
    imagestring($img, 2, $infoTextLeft, $infoTextTopOffset + 145, $techStack, $secondaryColor);
}

// Декоративный элемент в правом нижнем углу
/* $glowColor = imagecolorallocatealpha($img, $accent[0], $accent[1], $accent[2], 40); */
/* imagefilledellipse($img, $width - 1000, $height - 80, 150, 150, $glowColor); */

// Добавляем маленькие декоративные точки PHP
/* $dotAccent = imagecolorallocate($img, $accent[0], $accent[1], $accent[2]); */
/* for($i = 0; $i < 8; $i++) { */
    /* imagefilledellipse($img, $width - 50 + ($i * 15), $height - 40, 4, 4, $dotAccent); */
/* } */

// Сохраняем изображение
$outputFile = 'linkedin_banner.png';
imagepng($img, $outputFile);
imagedestroy($img);

echo "✅ Banner created: {$outputFile}\n";
echo "📐 Size: {$width}x{$height} PX\n";
