# Return field-level validation errors

Return validation errors as a structured map so the client can attach messages to the relevant inputs.

```php
$this->output
    ->set_status_header(422)
    ->set_content_type('application/json')
    ->set_output(json_encode(array(
        'success' => FALSE,
        'errors' => array(
            'material_code' => 'Material Code wajib diisi.',
            'qty' => 'QTY harus berupa angka.'
        )
    )));
```

Keep server-side validation authoritative. Escape messages when rendering them into the page.