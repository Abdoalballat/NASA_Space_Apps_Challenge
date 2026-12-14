<?php
$dsn  = 'mysql:host=gateway01.eu-central-1.prod.aws.tidbcloud.com;port=4000;dbname=nasa_project';
$user = 'USERNAME';
$pass = 'PASSWORD';
$ca   = __DIR__ . '/database/cacert.pem';

echo "CA exists: " . (file_exists($ca) ? 'yes, ' . filesize($ca) . ' bytes' : 'NO') . "\n";

try {
    new PDO($dsn, $user, $pass, [PDO::MYSQL_ATTR_SSL_CA => $ca]);
    echo "OK with verification\n";
} catch (Throwable $e) {
    echo "FAIL verify: " . $e->getMessage() . "\n";
    try {
        new PDO($dsn, $user, $pass, [
            PDO::MYSQL_ATTR_SSL_CA => $ca,
            PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => false,
        ]);
        echo "OK without verification => ملف الشهادة هو المشكلة\n";
    } catch (Throwable $e2) {
        echo "FAIL again: " . $e2->getMessage() . "\n";
    }
}