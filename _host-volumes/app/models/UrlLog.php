<?php

namespace app\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\Expression;

/**
 * This is the model class for table "url_log".
 *
 * @property int $id
 * @property int $url_id
 * @property string $ip_address
 * @property string|null $user_agent
 * @property string|null $referer
 * @property int $created_at
 *
 * @property Url $url
 */
class UrlLog extends \yii\db\ActiveRecord
{
    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => false,
                'value' => new Expression('UNIX_TIMESTAMP()'),
            ],
        ];
    }
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%url_log}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['user_agent', 'referer'], 'default', 'value' => null],
            [['url_id', 'ip_address'], 'required'],
            [['url_id', 'created_at'], 'integer'],
            [['user_agent'], 'string'],
            [['ip_address'], 'string', 'max' => 45],
            [['referer'], 'string', 'max' => 2048],
            [['url_id'], 'exist', 'skipOnError' => true, 'targetClass' => Url::class, 'targetAttribute' => ['url_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'url_id' => 'Url ID',
            'ip_address' => 'Ip Address',
            'user_agent' => 'User Agent',
            'referer' => 'Referer',
            'created_at' => 'Created At',
        ];
    }

    /**
     * Gets query for [[Url]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUrl()
    {
        return $this->hasOne(Url::class, ['id' => 'url_id']);
    }

}
