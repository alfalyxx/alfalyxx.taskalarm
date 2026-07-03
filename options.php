<?php

require_once $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_admin_before.php';

use Bitrix\Main\Config\Option;
use Bitrix\Main\Localization\Loc;

$moduleId = 'alfalyxx.taskalarm';

Loc::loadMessages(__FILE__);

if ($APPLICATION->GetGroupRight($moduleId) < 'W')
{
	$APPLICATION->AuthForm(Loc::getMessage('ACCESS_DENIED'));
}

$aTabs = [
	[
		'DIV' => 'edit1',
		'TAB' => Loc::getMessage('ALFALYXX_TASKALARM_OPTIONS_TAB'),
		'TITLE' => Loc::getMessage('ALFALYXX_TASKALARM_OPTIONS_TAB_TITLE'),
	],
];

$tabControl = new CAdminTabControl('tabControl', $aTabs);

if (
	$_SERVER['REQUEST_METHOD'] === 'POST'
	&& check_bitrix_sessid()
)
{
	Option::set($moduleId, 'header_anchor', trim((string)($_POST['header_anchor'] ?? '')));
	LocalRedirect($APPLICATION->GetCurPage() . '?mid=' . urlencode($moduleId) . '&lang=' . LANGUAGE_ID . '&' . $tabControl->ActiveTabParam());
}

$headerAnchor = Option::get($moduleId, 'header_anchor', '');

$APPLICATION->SetTitle(Loc::getMessage('ALFALYXX_TASKALARM_OPTIONS_TAB_TITLE'));

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/prolog_admin_after.php';

$tabControl->Begin();
?>
<form method="post" action="<?= $APPLICATION->GetCurPage(); ?>?mid=<?= urlencode($moduleId); ?>&lang=<?= LANGUAGE_ID; ?>">
	<?= bitrix_sessid_post(); ?>
	<?php $tabControl->BeginNextTab(); ?>
	<tr>
		<td width="40%"><?= Loc::getMessage('ALFALYXX_TASKALARM_OPTIONS_HEADER_ANCHOR'); ?>:</td>
		<td width="60%">
			<input type="text" name="header_anchor" value="<?= htmlspecialcharsbx($headerAnchor); ?>" size="50">
		</td>
	</tr>
	<tr>
		<td></td>
		<td><?= Loc::getMessage('ALFALYXX_TASKALARM_OPTIONS_HEADER_ANCHOR_HINT'); ?></td>
	</tr>
	<?php $tabControl->Buttons(); ?>
	<input type="submit" name="save" value="<?= Loc::getMessage('ALFALYXX_TASKALARM_OPTIONS_SAVE'); ?>" class="adm-btn-save">
	<?php $tabControl->End(); ?>
</form>
<?php
$tabControl->End();

require $_SERVER['DOCUMENT_ROOT'] . '/bitrix/modules/main/include/epilog_admin.php';
