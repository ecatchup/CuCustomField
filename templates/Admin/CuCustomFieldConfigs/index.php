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
 */
if ($this->BcBaser->isAdminUser()) {
	$this->BcAdmin->addAdminMainBodyHeaderLinks([
		'url' => ['action' => 'add'],
		'title' => __d('baser', '新規設定追加'),
	]);
}
?>
<div id="DataList"><?php $this->BcBaser->element('cu_custom_field_configs/index_list') ?></div>
