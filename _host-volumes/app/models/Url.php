<?php

namespace app\models;

use Yii;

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

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['clicks'], 'default', 'value' => 0],
            [['original_url', 'short_code', 'created_at', 'updated_at'], 'required'],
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

}
