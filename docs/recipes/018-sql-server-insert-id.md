# Retrieve an inserted SQL Server identity

Use CodeIgniter's insert_id after a successful insert when the configured SQL Server driver supports identity retrieval.

```php
$this->db->insert('dbo.material_order', $data);
if ($this->db->affected_rows() !== 1) {
    return FALSE;
}
$newId = (int) $this->db->insert_id();
```

Check the driver behavior in the deployed environment, especially when using triggers. For complex insert workflows, use a parameterized `OUTPUT INSERTED.id` statement and fetch the returned row.