<?php

namespace OxidSolutionCatalysts\ShopMetrics\Controller;

use OxidEsales\Eshop\Core\Controller\BaseController;
use OxidEsales\EshopCommunity\Core\DatabaseProvider;
use OxidSolutionCatalysts\ShopMetrics\Service\MetricsConfigService;

final class ShopMetricsController extends BaseController
{
    function render()
    {
        $this->metricsConfig = MetricsConfigService::getMetricsConfig();
        $this->getAll();
        exit();
    }

    function getAll()
    {
        foreach ($this->metricsConfig as $key => $data) {
            echo "# HELP {$data['help']} \n";
            echo "# TYPE {$key} {$data['type']}\n";
            $result = DatabaseProvider::getDb()->getOne($data['sql']);
            if ("{$result}" === "") {
                $result = '0';
            }
            echo "{$key} {$result} \n";
        }
    }
}
