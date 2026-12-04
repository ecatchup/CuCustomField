<?php

namespace CuCustomField\Controller\Admin;

use BaserCore\Controller\Admin\BcAdminAppController;
use BaserCore\Utility\BcSiteConfig;
use BaserCore\Utility\BcUtil;
use BaserCore\Error\BcException;
use Cake\ORM\TableRegistry;
use Cake\ORM\Exception\PersistenceFailedException;
use Cake\Datasource\Exception\RecordNotFoundException;

/**
 * CuCustomField : baserCMS Custom Field
 * Copyright (c) Catchup, Inc. <https://catchup.co.jp>
 *
 * @copyright        Copyright (c) Catchup, Inc.
 * @link             https://catchup.co.jp
 * @package          CuCustomField.Controller
 * @license          MIT LICENSE
 */
/**
 * Class CuCustomFieldAppController
 */
class CuCustomFieldAppController extends \BaserCore\Controller\Admin\BcAdminAppController
{

    /**
     * メッセージ用機能名
     *
     * @var string
     */
    public $controlName;

    /**
     * initialize
     *
     * @return void
     */
    public function initialize(): void
    {
        parent::initialize();
        $this->controlName = __d('banner', 'カスタムフィールド');

        [, $this->modelName] = pluginSplit($this->defaultTable);
        if ($this->modelName === 'Banner') return;
        $this->{$this->defaultTable} = TableRegistry::getTableLocator()->get($this->defaultTable);
    }


    /**
     * [ADMIN] 編集
     *
     * @param int $id
     * @return void
     */
    public function edit($id = null)
    {
        if (!$id) {
            $this->BcMessage->setError(__d('baser_core', '無効な処理です。'));
            $this->redirect(['action' => 'index']);
        }
        $entity = $this->{$this->defaultTable}->get($id);
        if ($this->request->is(['post', 'put'])) {
            try {
                $entity = $this->{$this->defaultTable}->patchEntity($entity, $this->request->getData());
                $entity = $this->{$this->defaultTable}->saveOrFail($entity);
                if (!empty($entity->name)) {
                    $name = $entity->name;
                } elseif (!empty($this->blogContentDatas) && !empty($entity->content_id) && !empty($this->blogContentDatas[$entity->content_id])) {
                   $name = $this->blogContentDatas[$entity->content_id];
                } else {
                    $name = '';
                }

                $this->BcMessage->setSuccess(__d('カスタムフィールド設定', '{0}「{1}」を更新しました。', $this->controlName, $name));
                BcUtil::clearAllCache();
                return $this->redirect(['action' => 'index']);
            } catch (PersistenceFailedException $e) {
                $entity = $e->getEntity();
                $this->BcMessage->setError(__d('baser_core', '入力エラーです。内容を修正してください。'));
            } catch (BcException $e) {
                if ($e->getCode() === "23000") {
                    $this->BcMessage->setError(__d('baser_core', '同時更新エラーです。しばらく経ってから保存してください。'));
                } else {
                    $this->BcMessage->setError(__d('baser_core', 'データベース処理中にエラーが発生しました。'));
                }
            }
        }
        $this->set('blogContentDatas', ['0' => '指定しない'] + $this->blogContentDatas);
        $this->set('data', $entity);
    }

    /**
     * [ADMIN] 削除
     *
     * @param int $id
     * @return \Cake\Http\Response|null
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $table = $this->fetchTable();
        try {
            $entity = $table->get($id);
        } catch (RecordNotFoundException $e) {
            $this->BcMessage->setError(__d('baser_core', '無効な処理です。'));
            return $this->redirect(['action' => 'index']);
        }
        try {
            $table->deleteOrFail($entity);
            $this->BcMessage->setSuccess(__d('baser_core', '{0}「{1}」を削除しました。', $this->controlName, $this->getDisplayName($entity)));
            BcUtil::clearAllCache();
        } catch (\Throwable $e) {
            $this->BcMessage->setError(__d('baser_core', 'データベース処理中にエラーが発生しました。'));
        }
        return $this->redirect($this->getIndexUrl($entity));
    }

    /**
     * [ADMIN] 公開状態にする
     *
     * @param int $id
     * @return \Cake\Http\Response|null
     */
    public function publish($id = null)
    {
        return $this->changeStatus($id, true);
    }

    /**
     * [ADMIN] 非公開状態にする
     *
     * @param int $id
     * @return \Cake\Http\Response|null
     */
    public function unpublish($id = null)
    {
        return $this->changeStatus($id, false);
    }

    /**
     * 公開状態を変更して一覧に戻る
     *
     * @param int $id
     * @param bool $status
     * @return \Cake\Http\Response|null
     */
    protected function changeStatus($id, bool $status)
    {
        $this->request->allowMethod(['post', 'put']);
        $table = $this->fetchTable();
        try {
            $entity = $table->get($id);
        } catch (RecordNotFoundException $e) {
            $this->BcMessage->setError(__d('baser_core', '無効な処理です。'));
            return $this->redirect(['action' => 'index']);
        }
        try {
            $entity = $table->patchEntity($entity, ['status' => $status], ['validate' => false]);
            $table->saveOrFail($entity);
            $message = $status ? '{0}「{1}」を公開状態にしました。' : '{0}「{1}」を非公開状態にしました。';
            $this->BcMessage->setSuccess(__d('baser_core', $message, $this->controlName, $this->getDisplayName($entity)));
            BcUtil::clearAllCache();
        } catch (\Throwable $e) {
            $this->BcMessage->setError(__d('baser_core', 'データベース処理中にエラーが発生しました。'));
        }
        return $this->redirect($this->getIndexUrl($entity));
    }

    /**
     * メッセージに出す名前を取得する
     *
     * @param \Cake\Datasource\EntityInterface $entity
     * @return string
     */
    protected function getDisplayName($entity): string
    {
        if (!empty($entity->name)) {
            return (string)$entity->name;
        }
        if (!empty($entity->content_id) && !empty($this->blogContentDatas[$entity->content_id])) {
            return (string)$this->blogContentDatas[$entity->content_id];
        }
        return (string)$entity->id;
    }

    /**
     * 処理のあとに戻る一覧の URL を取得する
     *
     * @param \Cake\Datasource\EntityInterface $entity
     * @return array
     */
    protected function getIndexUrl($entity): array
    {
        return ['action' => 'index'];
    }
}
