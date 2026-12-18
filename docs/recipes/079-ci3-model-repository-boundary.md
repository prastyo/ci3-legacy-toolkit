# Keep database access in models

Avoid embedding database queries in views or scattering the same query across controllers.

```php
class Material_model extends CI_Model
{
    public function find_active_by_code($code)
    {
        return $this->db
            ->where('material_code', $code)
            ->where('is_active', 1)
            ->get('dbo.master_material')
            ->row();
    }
}
```

Use query bindings for complex SQL and keep model methods narrow and named after the business operation they perform.