# Soft delete records

Use a nullable deleted timestamp rather than physically removing operational records that must remain auditable.

```php
$this->db->where('id', (int) $id);
$this->db->where('deleted_at IS NULL', NULL, FALSE);
$this->db->update('dbo.material_order', array(
    'deleted_at' => date('Y-m-d H:i:s'),
    'deleted_by' => (int) $this->session->userdata('id_user')
));
```

Normal list queries should include `deleted_at IS NULL`. Restrict restore and permanent purge operations to authorized workflows.