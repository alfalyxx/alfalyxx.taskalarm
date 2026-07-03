<?php

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true)
{
	die();
}

$extensionPath = __DIR__ . '/install/js/header-badge';

if (!is_file($extensionPath . '/config.php'))
{
	return;
}

if (method_exists(\Bitrix\Main\UI\Extension::class, 'register'))
{
	\Bitrix\Main\UI\Extension::register('alfalyxx.taskalarm.header-badge', $extensionPath);
}
