# Put business rules in service classes

Keep controllers focused on HTTP input/output and move multi-step business rules into a service class.

```php
class MaterialOrderService
{
    private $CI;

    public function __construct()
    {
        $this->CI =& get_instance();
        $this->CI->load->model('material_order_model');
    }

    public function approve($orderId, $userId)
    {
        // Validate state and permission before changing the record.
        return $this->CI->material_order_model->approve($orderId, $userId);
    }
}
```

Keep transaction boundaries explicit and make the service independently testable where practical.