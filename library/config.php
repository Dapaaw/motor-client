<?php
define('API_URL', 'http://192.168.56.2/motor-api/server.php');

function getClient() {
    require_once __DIR__ . '/rpcClient.php';
    return new RpcClient(API_URL);
}
