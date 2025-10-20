<?php

namespace OxidSolutionCatalysts\ShopMetrics\Controller;

use OxidEsales\Eshop\Core\Controller\BaseController;
use OxidEsales\Eshop\Core\DatabaseProvider;
use OxidEsales\Eshop\Core\Registry;
use OxidSolutionCatalysts\ShopMetrics\Service\MetricsConfigService;

final class ShopMetricsController extends BaseController
{
    static public string $METRICS_HEADER_CONTENT_TYPE  = 'text/plain; version=0.0.4; charset=utf-8; ';

    function render()
    {
        $this->checkAuth();

        $this->metricsConfig = MetricsConfigService::getMetricsConfig();

        $shopIds = $this->getShopIds();
        if (count($shopIds) == 0) {
            $shopIds = ['all'];
        }
        $this->getAll($shopIds);
        exit();
    }

    public function getShopIds(): array
    {
        $config = Registry::getConfig();

        $candidate = $config->getRequestParameter('shop_ids', []);

        return  (gettype($candidate) == 'array') ? $candidate : [];
    }

    public function checkAuth()
    {
        $config = Registry::getConfig();

        $user =  $config->getConfigParam('OSCShopMetrics_userlogin');
        $pass =  $config->getConfigParam('OSCShopMetrics_userpass');

        if ($user === '') {
            return ;
        }

        if (Registry::getUtilsServer()->getServerVar('PHP_AUTH_USER') !== $user ||
            Registry::getUtilsServer()->getServerVar('PHP_AUTH_PW') !== $pass) {
                header('HTTP/1.1 401 Unauthorized');
                header('WWW-Authenticate: Basic realm="Shop metrics"');
                exit('Unauthorized');
        }
    }

    function getAll(array $shopIds)
    {
        header(self::$METRICS_HEADER_CONTENT_TYPE);

        foreach ($shopIds as $shop_id) {
            if ($shop_id !== 'all')  {
                $shop_id = (int) $shop_id;
                if ($shop_id <= -1) {
                    echo "## Wrong shop id ${shop_id} \n";
                    continue;
                }
            }
            foreach ($this->metricsConfig as $key => $data) {
                if ($shop_id === 'all') {
                    $result = DatabaseProvider::getDb()->getOne($data['sql']);
                } else {
                    $result = DatabaseProvider::getDb()->getOne($data['sql'] . ' GROUP BY :shop_id', ['shop_id' => $shop_id]);
                    $key = "${key}_${shop_id}";
                }
                echo "# HELP {$data['help']} \n";
                echo "# TYPE {$key} {$data['type']}\n";
                if ("{$result}" === "") {
                    $result = '0';
                }
                echo "{$key} {$result} \n";
            }
        }
    }
}
