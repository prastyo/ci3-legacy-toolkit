# Make import batches restartable

Give each import a stable batch ID and record its state. A retry should resume or safely reprocess the same batch rather than duplicate committed rows.

```php
$batchId = $this->input->post('batch_id', TRUE);
$batch = $this->import_model->get_batch($batchId);

if (!$batch || $batch->status === 'COMPLETED') {
    return FALSE;
}

$this->import_model->mark_processing($batchId);
$this->process_pending_rows($batchId);
$this->import_model->mark_completed($batchId);
```

Use unique constraints on batch ID plus source row key to make duplicate writes detectable. Record failure details and allow explicit retry.