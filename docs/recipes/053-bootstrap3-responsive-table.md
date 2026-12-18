# Make wide tables usable on mobile

Wrap wide operational tables in Bootstrap 3's responsive table container so horizontal scrolling stays inside the table region.

```html
<div class="table-responsive">
    <table class="table table-bordered table-condensed">
        ...
    </table>
</div>
```

Avoid forcing the entire page to scroll horizontally. Keep key identifiers visible and consider a compact mobile summary for tables with many columns.