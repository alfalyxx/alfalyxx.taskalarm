<?php declare(strict_types=1);

namespace Alfalyxx\Taskalarm\Infrastructure\Page;

use Bitrix\Main\Context;

final class MessengerPageGuard
{
	private const ONLINE_URI_PATTERN = '#/online/#i';

	public static function shouldLoadAssets(): bool
	{
		$request = Context::getCurrent()->getRequest();
		$path = $request->getRequestedPage() . $request->getRequestUri();

		return preg_match(self::ONLINE_URI_PATTERN, $path) !== 1;
	}
}
