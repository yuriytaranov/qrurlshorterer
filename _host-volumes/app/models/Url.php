<?php

namespace app\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\db\BaseActiveRecord;
use yii\db\Expression;

/**
 * This is the model class for table "url".
 *
 * @property int $id
 * @property string $original_url
 * @property string $short_code
 * @property int $clicks
 * @property int $created_at
 * @property int $updated_at
 *
 * @property UrlLog[] $urlLogs
 */
class Url extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%url}}';
    }

    public function behaviors()
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
                'value' => new Expression('UNIX_TIMESTAMP()'),
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['clicks'], 'default', 'value' => 0],
            [['original_url', 'short_code'], 'required'],
            [['original_url'], 'url'],
            [['clicks', 'created_at', 'updated_at'], 'integer'],
            [['original_url'], 'string', 'max' => 2048],
            [['short_code'], 'string', 'max' => 10],
            [['short_code'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'original_url' => 'Original Url',
            'short_code' => 'Short Code',
            'clicks' => 'Clicks',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[UrlLogs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUrlLogs()
    {
        return $this->hasMany(UrlLog::class, ['url_id' => 'id']);
    }

    public static function generateShortCode($length = 6)
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $code = '';
        while (strlen($code) < $length) {
            $code .= $characters[rand(0, strlen($characters) - 1)];
        }

        if (self::findOne(['short_code' => $code])) {
            return self::generateShortCode($length);
        }
        return $code;
    }
}
