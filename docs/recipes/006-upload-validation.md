# Validate uploaded files

Do not trust the client-provided filename or MIME header. Restrict extensions and verify the detected MIME type before moving the file.

```php
$allowed = array(
    'jpg' => array('image/jpeg'),
    'png' => array('image/png'),
    'pdf' => array('application/pdf')
);

$tmp = $_FILES['document']['tmp_name'];
$name = $_FILES['document']['name'];
$ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

if (!isset($allowed[$ext]) || !is_uploaded_file($tmp)) {
    return FALSE;
}

$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $tmp);
finfo_close($finfo);

if (!in_array($mime, $allowed[$ext], TRUE)) {
    return FALSE;
}
```

Also enforce size limits, generate a server-side filename, and store uploads outside the public web root where possible.