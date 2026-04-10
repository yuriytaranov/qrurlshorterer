<?php

return [
    'class' => 'yii\db\Connection',
    'dsn' => getenv('DSN'),
    'username' => getenv('MARIADB_USER'),
    'password' => getenv('MARIADB_PASSWORD'),
    'charset' => 'utf8',

    // Schema cache options (for production environment)
    'enableSchemaCache' => YII_ENV_PROD,
    'schemaCacheDuration' => 60,
    'schemaCache' => 'cache',
];
