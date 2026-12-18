# Prevent path traversal in file downloads

Accept a database file ID instead of a filesystem path from the browser. Resolve the stored path on the server and verify it remains under the allowed directory.

```php
$record = $this->document_model->find((int) $id);
$base = realpath(FCPATH . 'uploads/private');
$file = $record ? realpath($base . DIRECTORY_SEPARATOR . $record->stored_name) : FALSE;

if ($base === FALSE || $file === FALSE || strpos($file, $base . DIRECTORY_SEPARATOR) !== 0) {
    show_404();
}
```

Authorize access to the document before sending it and never trust a client-supplied path or filename.