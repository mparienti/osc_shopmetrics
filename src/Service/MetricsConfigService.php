<?php

namespace OxidSolutionCatalysts\ShopMetrics\Service;

class MetricsConfigService
{
    public static function getMetricsConfig(): array
    {
        return [
            'orders_total_brutto_revenue' => [
                'sql' => 'SELECT CAST(sum(oxtotalbrutsum) AS DECIMAL (14,2)) AS result FROM oxorder WHERE `OXTRANSSTATUS` = "OK"',
                'help' => 'Sum of brut total of all orders whose status is ok',
                'type' => 'counter',
            ],
            'orders_total_netto_revenue' => [
                'sql' => 'SELECT CAST( sum(oxtotalnetsum) AS DECIMAL (14,2)) AS result FROM oxorder WHERE `OXTRANSSTATUS` = "OK"',
                'help' => 'Sum of netto total of all orders whose status is ok',
                'type' => 'counter',
            ],
            'orders_count' => [
                'sql' => 'SELECT count(*) AS result FROM oxorder WHERE `OXTRANSSTATUS` = "OK"',
                'help' => 'Number of orders whose status is ok',
                'type' => 'counter',
            ],
            'orders_not_ok_count' => [
                'sql' => 'SELECT count(*) AS result FROM oxorder WHERE `OXTRANSSTATUS` != "OK"',
                'help' => 'Number of orders whose status is not ok',
                'type' => 'gauge',
            ],
            'users_count' => [
                'sql' => 'SELECT count(*) AS result FROM oxuser WHERE `oxactive` =1',
                'help' => 'Number of active users',
                'type' => 'gauge',
            ],
        ];
    }
}
