# Prevent layout shifts during AJAX loading

Reserve the expected content height while loading so the page does not jump when results arrive.

```css
.grid-loading-area {
    min-height: 180px;
    position: relative;
}
.grid-loading-area.is-loading {
    cursor: progress;
}
```

Use the same container for the skeleton and final content. Avoid inserting a full-page overlay for small local refreshes.