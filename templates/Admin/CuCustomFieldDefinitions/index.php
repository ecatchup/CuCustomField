<?php
/**
 * CuCustomField : baserCMS Custom Field
 * Copyright (c) Catchup, Inc. <https://catchup.co.jp>
 *
 * @copyright        Copyright (c) Catchup, Inc.
 * @link             https://catchup.co.jp
 * @package          CuCustomField.View
 * @license          MIT LICENSE
 */

/**
 * @var BcAppView $this
 * @var int $configId 設定ID
 */

if ($this->BcBaser->isAdminUser()) {
	$this->BcAdmin->addAdminMainBodyHeaderLinks([
		'url' => ['controller' => 'cu_custom_field_definitions', 'action' => 'add', $configId],
		'title' => __d('baser', '新規フィールド定義追加'),
	]);
}
?>
<div id="DataList"><?php $this->BcBaser->element('cu_custom_field_definitions/index_list') ?></div>
