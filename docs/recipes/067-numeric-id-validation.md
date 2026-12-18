# Validate numeric identifiers at controller boundaries

Reject malformed identifiers before passing them to model methods.

```php
$id = $this->input->post('id', TRUE);
if (!is_string($id) || !ctype_digit($id) || (int) $id < 1) {
    show_error('ID tidak valid.', 400);
}
$record = $this->order_model->find_by_id((int) $id);
```

A valid numeric ID does not prove the record exists or that the current user may access it. Keep both checks in the server-side workflow.