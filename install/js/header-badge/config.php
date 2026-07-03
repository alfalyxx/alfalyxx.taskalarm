<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true)
{
	die();
}

return [
	'js' => './dist/app.bundle.js',
	'css' => './dist/app.bundle.css',
	'rel' => [
		'main.core',
		'ui.counter',
		'ui.icon-set',
	],
	'skip_core' => false,
	'lang' => './lang/' . LANGUAGE_ID . '/config.php',
];
