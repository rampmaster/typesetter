<?php

use Typesetterio\Typesetter\Config;
use Typesetterio\Typesetter\Typesetter;

require __DIR__ . '/../../vendor/autoload.php';

$theme = __DIR__ . '/../../assets/data/theme';
$content = __DIR__ . '/../../assets/data/content';
$config = new Config([
    'theme' => $theme,
    'content' => $content,
    'title' => 'A title',
    'author' => 'An author',
]);

$typesetter = new Typesetter();
$result = $typesetter->generate($config);
file_put_contents(__DIR__.'/01-basic.pdf',$result);