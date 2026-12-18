# Sticky table headers

For long tables, a sticky header keeps column context visible while the user scrolls.

```css
.table-scroll {
    max-height: 70vh;
    overflow: auto;
}
.table-scroll thead th {
    position: sticky;
    top: 0;
    z-index: 5;
    background: #f4f4f4;
}
```

Test stacking with fixed columns, dropdowns, and modal overlays. Sticky positioning must be applied inside the intended scrolling container.