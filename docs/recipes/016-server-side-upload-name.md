# Generate server-side upload names

Never use the submitted filename as the storage path. Generate a unique name and retain the validated extension.

```php
$extension = strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
$allowed = array('jpg', 'jpeg', 'png', 'pdf');
if (!in_array($extension, $allowed, TRUE)) {
    return FALSE;
}
$storedName = sha1(uniqid(mt_rand(), TRUE)) . '.' . $extension;
$target = FCPATH . 'uploads/private/' . $storedName;
```

Validate MIME type and size before moving the file. Store sensitive files outside the public document root and serve them through an authorized controller.