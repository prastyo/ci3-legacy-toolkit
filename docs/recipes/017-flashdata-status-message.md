# Show one-request status messages with flashdata

Flashdata is suitable for status messages that should be displayed on the next page load only.

```php
$this->session->set_flashdata('success', 'Data berhasil disimpan.');
redirect('material_order');
```

In the view, escape the message before rendering:

```php
<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success">
        <?php echo html_escape($this->session->flashdata('success')); ?>
    </div>
<?php endif; ?>
```

Do not store trusted HTML in flashdata. Keep message text separate from markup.