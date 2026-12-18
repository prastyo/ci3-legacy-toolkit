# Separate total and filtered counts

Server-side DataTables needs the total row count and the count after filtering. Keep these as database COUNT queries rather than counting the current page in PHP.

```php
$total = $this->db->count_all('dbo.orders');

$this->db->where('buyer_code', $buyerCode);
$filtered = $this->db->count_all_results('dbo.orders');

```

Ensure the filtered count uses exactly the same predicates as the data query. Reuse a query builder method to prevent count and result filters from drifting apart.