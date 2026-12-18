# Centralize AJAX error handling

Provide consistent feedback for expired sessions, validation failures, and server errors.

```javascript
function handleAjaxError(xhr) {
    if (xhr.status === 401 || xhr.status === 403) {
        alert('Sesi berakhir atau akses ditolak.');
        return;
    }
    if (xhr.status === 422) {
        alert('Periksa kembali data yang diinput.');
        return;
    }
    alert('Terjadi kesalahan server. Silakan coba lagi.');
}
```

Avoid displaying raw response bodies or stack traces to end users. Log diagnostic details on the server with a correlation ID.