

# Installation

```
composer config repositories.osc_shopmetrics vcs git@github.com:mparienti/osc_shopmetrics.git
composer require oxid-solution-catalysts/shopmetrics -n
```

# Usage

All shops: `curl ${SHOP_URL}/index.php?cl=osc_shopmetrics`

Some shops only: `curl ${SHOP_URL}/index.php?cl=osc_shopmetrics&sshop_ids[]=2&shop_ids[]=3'`
