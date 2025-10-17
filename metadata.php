<?php

/**
 * Changelog:
 */

$sMetadataVersion = '2.1';
$aModule = [
    'id' => 'osc_shopmetrics',
    'title' => 'OSC :: Shopmetrics',
    'description' => 'Shopmetrics Embeded in Oxid Eshop.',
    'version' => '3.0',
    'extend' => [],
    'controllers' => [
        'osc_shopmetrics' => \OxidSolutionCatalysts\ShopMetrics\Controller\ShopMetricsController::class,
    ],
    'settings' => [],
];
