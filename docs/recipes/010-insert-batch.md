# Insert batches with CodeIgniter 3

Use insert_batch for groups of homogeneous rows instead of issuing one insert per row.

```php
$batch = array();
foreach ($sourceRows as $row) {
    $batch[] = array(
        'material_code' => trim($row['material_code']),
        'qty' => (float) $row['qty'],
        'created_at' => date('Y-m-d H:i:s')
    );
}
if (!empty($batch)) {
    $this->db->insert_batch('dbo.material_import', $batch, 500);
}
```

Validate and normalize each row before batching. For large imports, process bounded chunks to control memory and transaction duration.