<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%url_log}}`.
 */
class m260410_121738_create_url_log_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%url_log}}', [
            'id' => $this->primaryKey(),
            'url_id' => $this->integer()->notNull(),
            'ip_address' => $this->string(45)->notNull(),
            'user_agent' => $this->text()->null(),
            'referer' => $this->string(2048)->null(),
            'created_at' => $this->integer()->notNull(),
        ]);

        $this->createIndex(
            'idx-url_log-url_id',
            '{{%url_log}}',
            'url_id'
        );

        $this->createIndex(
            'idx-url_log-ip_address',
            '{{%url_log}}',
            'ip_address'
        );

        $this->addForeignKey(
            'fk-url_log-url_id',
            '{{%url_log}}',
            'url_id',
            '{{%url}}',
            'id',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropForeignKey('fk-url_log-url_id', '{{%url_log}}');
        $this->dropTable('{{%url_log}}');
    }
}
