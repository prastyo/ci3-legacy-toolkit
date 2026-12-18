# Validate webhook signatures

Verify a webhook's HMAC signature using the raw request body and a secret stored outside source control.

```php
$rawBody = file_get_contents('php://input');
$signature = $this->input->get_request_header('X-Signature');
$expected = hash_hmac('sha256', $rawBody, $secret);

if (!$signature || !hash_equals($expected, $signature)) {
    show_error('Invalid signature', 401);
}
```

Use the provider's exact signature format and timestamp/replay protection rules. Parse the JSON only after signature verification.