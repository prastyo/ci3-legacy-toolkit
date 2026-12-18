# Escape dynamic values in views

Escape data at the output boundary to prevent untrusted text from becoming executable HTML.

```php
<td><?php echo html_escape($row->buyer_name); ?></td>
<input type="text"
       name="material_code"
       value="<?php echo html_escape($materialCode); ?>">
```

Use context-appropriate encoding for JavaScript, URLs, and HTML attributes. Do not pre-escape values before storing them in the database.