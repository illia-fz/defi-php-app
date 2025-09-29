<?php
require 'vendor/autoload.php';
use Web3\Web3;

$web3 = new Web3('https://mainnet.infura.io/v3/YOUR-INFURA-PROJECT-ID');
$web3->clientVersion(function ($err, $version) {
    if ($err !== null) {
        echo 'Error: ' . $err->getMessage();
        return;
    }
    echo 'Connected to Ethereum network' . PHP_EOL;
    echo 'Client version: ' . $version . PHP_EOL;
});
?>
