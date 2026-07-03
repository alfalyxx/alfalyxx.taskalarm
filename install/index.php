<?php

use Bitrix\Main\EventManager;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ModuleManager;
use Alfalyxx\Taskalarm\Infrastructure\Page\HeaderAssetLoader;

Loc::loadMessages(__FILE__);

final class alfalyxx_taskalarm extends CModule
{
	public $MODULE_ID = 'alfalyxx.taskalarm';
	public $MODULE_VERSION;
	public $MODULE_VERSION_DATE;
	public $MODULE_NAME;
	public $MODULE_DESCRIPTION;
	public $PARTNER_NAME;
	public $PARTNER_URI;

	public function __construct()
	{
		$arModuleVersion = [];
		include __DIR__ . '/version.php';

		$this->MODULE_VERSION = $arModuleVersion['VERSION'] ?? '';
		$this->MODULE_VERSION_DATE = $arModuleVersion['VERSION_DATE'] ?? '';
		$this->MODULE_NAME = (string)Loc::getMessage('ALFALYXX_TASKALARM_MODULE_NAME');
		$this->MODULE_DESCRIPTION = (string)Loc::getMessage('ALFALYXX_TASKALARM_MODULE_DESCRIPTION');
		$this->PARTNER_NAME = (string)Loc::getMessage('ALFALYXX_TASKALARM_PARTNER_NAME');
		$this->PARTNER_URI = (string)Loc::getMessage('ALFALYXX_TASKALARM_PARTNER_URI');
	}

	public function DoInstall(): void
	{
		ModuleManager::registerModule($this->MODULE_ID);
		$this->registerModuleEvents();
	}

	public function DoUninstall(): void
	{
		$this->unregisterModuleEvents();
		ModuleManager::unRegisterModule($this->MODULE_ID);
	}

	private function registerModuleEvents(): void
	{
		$eventManager = EventManager::getInstance();

		$eventManager->registerEventHandler(
			'main',
			'OnProlog',
			$this->MODULE_ID,
			HeaderAssetLoader::class,
			'onProlog',
		);

		$eventManager->registerEventHandler(
			'main',
			'OnEpilog',
			$this->MODULE_ID,
			HeaderAssetLoader::class,
			'onEpilog',
		);
	}

	private function unregisterModuleEvents(): void
	{
		$eventManager = EventManager::getInstance();

		$eventManager->unRegisterEventHandler(
			'main',
			'OnProlog',
			$this->MODULE_ID,
			HeaderAssetLoader::class,
			'onProlog',
		);

		$eventManager->unRegisterEventHandler(
			'main',
			'OnEpilog',
			$this->MODULE_ID,
			HeaderAssetLoader::class,
			'onEpilog',
		);
	}
}
