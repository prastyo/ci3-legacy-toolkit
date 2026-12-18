# Transaction boundaries in CodeIgniter 3

Group related writes into one transaction and check the transaction status before returning success.

```php
$this->db->trans_begin();

$this->db->insert('order_header', $header);
$this->db->insert_batch('order_detail', $details);

if ($this->db->trans_status() === FALSE) {
    $this->db->trans_rollback();
    return FALSE;
}

$this->db->trans_commit();
return TRUE;
```

Validate the payload before starting the transaction. Keep external API calls and slow file operations outside the transaction to avoid holding database locks unnecessarily.