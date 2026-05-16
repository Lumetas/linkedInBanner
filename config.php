<?php

$bgPrimary = hex2rgb('#161a1b');
$bgSecondary = hex2rgb('#1e2324');
$textPrimary = hex2rgb('#f6c492');
$textSecondary = hex2rgb('#a89f94');
$accent = hex2rgb('#ef5b2b');
$accentGlow = hex2rgb('#ef5b2b');
$codeBg = hex2rgb('#0f1213');
$codeText = hex2rgb('#c8beb4');
$codeKeyword = hex2rgb('#e06c9f');
$codeClass = hex2rgb('#d19a3f');
$codeString = hex2rgb('#8abf6e');
$codeVar = hex2rgb('#5a8ac7');


$infoTextLeft = $width - 670;
$infoDecorateLineWidth = 450;
$infoTextTopOffset = 80;

$codeBlockX = 200;
$codeBlockWidth = 520;
$codeBlockHeight = 260;
$codeBlockY = ($height - $codeBlockHeight) / 2;


$fontSizeMain = 40;           // Основной заголовок (PHP + Laravel)
$fontSizeSub = 30;            // Подзаголовок (Developer)
$fontSizeDescription = 20;    // Описание (Building robust...)
$fontSizeName = 22;           // Имя/специализация (Full-Stack Developer)
$fontSizeTech = 16;           // Стек технологий (Laravel · PHP 8+ ...)

$mainText = "PHP";
$subText = "Developer";
$description = "Turning legacy into performance";
$nameText = "Full-Stack Developer";
$techStack = "Laravel · PHP 8+ · MySQL · REST API · Redis";


$codeLines = [
	'Route::get(\'/api/users\', function () {',
	'    return User::all()',
	'        ->map(fn($user) => [',
	'            \'id\' => $user->id,',
	'            \'name\' => $user->name,',
	'            \'email\' => $user->email,',
	'        ]);',
	'});'
];
