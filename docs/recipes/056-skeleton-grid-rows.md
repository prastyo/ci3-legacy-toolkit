# Skeleton rows for delayed grid content

A skeleton communicates that a table is loading while preserving its approximate shape.

```html
<div class="skeleton-row" aria-hidden="true">
    <span class="skeleton-cell"></span>
    <span class="skeleton-cell"></span>
    <span class="skeleton-cell"></span>
</div>
```

```css
.skeleton-cell {
    display: inline-block;
    height: 14px;
    width: 28%;
    margin: 8px 2%;
    background: #eeeeee;
}
```

Hide decorative skeletons from assistive technology and provide a textual loading status for screen readers.