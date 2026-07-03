<?php declare(strict_types=1);

namespace Alfalyxx\Taskalarm\Infrastructure\Page;

use Bitrix\Main\Config\Option;
use Bitrix\Main\Context;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Page\Asset;
use Bitrix\Main\Page\AssetLocation;
use Bitrix\Main\UI\Extension;
use Bitrix\Main\Web\Json;

final class HeaderAssetLoader
{
	public const TASKS_COUNTER_CODE = 'tasksTask';

	private const DEFAULT_ANCHOR = '.bx-im-compact-navigation__icon:has(.--o-notification)';

	private static bool $assetsLoaded = false;

	public static function onProlog(): void
	{
		self::loadAssets();
	}

	public static function onEpilog(): void
	{
		self::loadAssets();
	}

	private static function loadAssets(): void
	{
		if (self::$assetsLoaded)
		{
			return;
		}

		global $USER;

		if (!is_object($USER) || !$USER->IsAuthorized())
		{
			return;
		}

		if (defined('ADMIN_SECTION') && ADMIN_SECTION === true)
		{
			return;
		}

		if (Context::getCurrent()->getRequest()->isAjaxRequest())
		{
			return;
		}

		if (!MessengerPageGuard::shouldLoadAssets())
		{
			return;
		}

		if (
			!Loader::includeModule('alfalyxx.taskalarm')
			|| !Loader::includeModule('im')
			|| !Loader::includeModule('tasks')
		)
		{
			return;
		}

		self::$assetsLoaded = true;

		Loc::loadMessages(__DIR__ . '/HeaderAssetLoader.php');

		self::registerAndLoadExtension();

		$anchor = trim(Option::get('alfalyxx.taskalarm', 'header_anchor', ''));
		if ($anchor === '')
		{
			$anchor = self::DEFAULT_ANCHOR;
		}

		$userId = (int)$USER->GetID();
		$options = [
			'initialTotal' => self::readTasksTaskCounter($userId),
			'anchorSelector' => $anchor,
			'siteId' => SITE_ID,
			'messages' => [
				'hint' => (string)Loc::getMessage('ALFALYXX_TASKALARM_BUTTON_HINT'),
			],
		];

		$json = Json::encode($options);

		Asset::getInstance()->addString(
			'<script>(function(opts){function boot(){if(window.BX&&BX.Alfalyxx&&BX.Alfalyxx.Taskalarm&&BX.Alfalyxx.Taskalarm.HeaderBadge){BX.Alfalyxx.Taskalarm.HeaderBadge.init(opts);return true;}return false;}function start(){if(boot()){return;}if(window.BX&&BX.Runtime){BX.Runtime.loadExtension("alfalyxx.taskalarm.header-badge").then(function(){boot();}).catch(function(e){console.warn("[alfalyxx.taskalarm] extension load failed",e);});}var attempts=0;var timer=setInterval(function(){attempts+=1;if(boot()||attempts>=30){clearInterval(timer);}},500);}if(window.BX&&BX.ready){BX.ready(start);}else{document.addEventListener("DOMContentLoaded",start);}})('
			. $json
			. ');</script>',
			true,
			AssetLocation::BODY_END,
		);
	}

	private static function readTasksTaskCounter(int $userId): int
	{
		if ($userId <= 0 || !class_exists(\CUserCounter::class))
		{
			return 0;
		}

		if (!method_exists(\CUserCounter::class, 'GetValue'))
		{
			return 0;
		}

		return (int)\CUserCounter::GetValue($userId, self::TASKS_COUNTER_CODE, SITE_ID);
	}

	private static function registerAndLoadExtension(): void
	{
		$extensionPath = Loader::getDocumentRoot() . '/local/modules/alfalyxx.taskalarm/install/js/header-badge';
		if (!is_file($extensionPath . '/config.php'))
		{
			$extensionPath = Loader::getDocumentRoot() . getLocalPath('modules/alfalyxx.taskalarm/install/js/header-badge');
		}

		if (method_exists(Extension::class, 'register') && is_dir($extensionPath))
		{
			Extension::register('alfalyxx.taskalarm.header-badge', $extensionPath);
		}

		Extension::load(['ui.counter', 'ui.icon-set']);

		$jsPath = getLocalPath('modules/alfalyxx.taskalarm/install/js/header-badge/dist/app.bundle.js');
		$cssPath = getLocalPath('modules/alfalyxx.taskalarm/install/js/header-badge/dist/app.bundle.css');

		if (is_string($jsPath) && $jsPath !== '')
		{
			Asset::getInstance()->addJs($jsPath);
		}

		if (is_string($cssPath) && $cssPath !== '')
		{
			Asset::getInstance()->addCss($cssPath);
		}

		if (is_string($jsPath) && $jsPath !== '')
		{
			return;
		}

		Extension::load('alfalyxx.taskalarm.header-badge');
	}
}
