# T6 defect and correction register

## T6-01 — text-only Secret Area records showed broken images

**Source:** Student-observed during earlier local MySQL testing; detail and correction are preserved in [docs/04_testing.md](../../04_testing.md). The before/after screenshots in `docs/evidence/` were preserved unchanged.

**Cause:** The former private-page renderer emitted an image URL for every record, while the schema permits nullable image fields. The media endpoint correctly returned 404 for absent data, leaving a broken browser image.

**Correction:** Query only media metadata for rendering, omit the image slot unless supported media is indicated, and fetch image bytes only through the authenticated route. The endpoint validates actual bytes and MIME; invalid/missing media returns 404. Five-locale messaging clarifies that database-supplied demo text is not translated automatically.

**Regression evidence:** Six PHP fixture/HTTP checks passed through `npm run test:php` (including text-only, valid generated PNG, invalid/missing payloads and unauthorized media). Actual authenticated MySQL rendering was not re-tested because the disposable test database was unavailable.

## T6-02 — cross-browser test assertion portability

**Cause:** The initial full QA run had five assertion failures from browser-specific exposure/serialization: Chromium navigation response omitted a page-visible Set-Cookie header, WebKit normalized cookie SameSite in its browser API, and Firefox/WebKit represented a reduced motion duration as a decimal rather than scientific notation.

**Correction:** Inspect server-issued cookie attributes from an API request response and compare CSS durations numerically. The affected WebKit checks passed 3/3; the final complete browser matrix passed. No application behavior was changed to conceal a failure.

## Related documentation

The full T6 test and run history remains in [docs/04_testing.md](../../04_testing.md). The CSS/UA test corrections are not product defects; they are recorded here to distinguish them from the Secret Area application defect.
