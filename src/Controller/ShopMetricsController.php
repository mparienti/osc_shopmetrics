<?php

namespace OxidSolutionCatalysts\ShopMetrics\Controller;

use OxidEsales\Eshop\Core\Controller\BaseController;
use OxidEsales\Eshop\Core\DatabaseProvider;
use OxidEsales\Eshop\Core\Registry;
use OxidSolutionCatalysts\ShopMetrics\Service\MetricsConfigService;

final class ShopMetricsController extends BaseController
{
    function render()
    {
        $this->checkAuth();

        $this->metricsConfig = MetricsConfigService::getMetricsConfig();
        $this->getAll();
        exit();
    }

    public function checkAuth()
    {
        $config = \OxidEsales\Eshop\Core\Registry::getConfig();

        $user =  $config->getConfigParam('OSCShopMetrics_userlogin');
        $pass =  $config->getConfigParam('OSCShopMetrics_passlogin');

        if ($pass === '') {
            return ;
        }

        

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
