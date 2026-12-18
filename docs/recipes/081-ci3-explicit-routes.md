# Define explicit routes for important workflows

Use explicit routes for sensitive or business-critical actions so the public URL surface is easy to audit.

```php
$route['material-order'] = 'material_order/index';
$route['material-order/grid'] = 'material_order/grid_ajax';
$route['material-order/approve/(:num)'] = 'material_order/approve/$1';
```

Keep state-changing actions POST-only and enforce authorization inside the controller or service. A route definition does not replace permission checks.