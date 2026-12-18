# Validate required fields before writes

Use CodeIgniter Form Validation to reject incomplete input before reaching the model.

```php
$this->form_validation->set_rules('material_code', 'Material Code', 'required|trim|max_length[50]');
$this->form_validation->set_rules('qty', 'QTY', 'required|numeric');

if ($this->form_validation->run() === FALSE) {
    $this->output->set_status_header(422);
    return $this->json_response(FALSE, validation_errors(), array());
}
```

Repeat critical business-rule validation in the service or model layer when multiple controllers can call the same operation.