# Testing, security and quality

## Automated checks

## Manual user testing

## Defects and corrections

### T6 — text-only Secret Area items showed broken images

**Observed defect:** On 2026-12-06, the student reported that three text-only `demo_items` records displayed a broken image and the alt text “Restricted demonstration media” after successful authentication during their local MySQL integration test. This report is the student's observation; that authenticated MySQL flow was not rerun in this exchange.

**Confirmed source cause:** `src/private.php` selected only `id`, `title` and `body`, then emitted an `<img>` for every numeric item ID. `database/schema.sql` makes `image_mime` and `image_data` nullable. `src/private-media.php` correctly returned 404 when either field was missing, so the browser displayed its broken-image fallback. Database item text is stored as supplied and is not translated by the application; the Secret Area now says so in each supported locale.

**Correction:** The Secret Area query now retrieves only media metadata (supported MIME field, byte length and a 12-byte signature), not image BLOBs. The shared renderer omits media slots for absent, unsupported or unrecognized media and does not emit an `<img>` until JavaScript fetches bytes from the authenticated endpoint. The protected media endpoint verifies the actual image bytes and MIME using PHP image metadata before sending any bytes; missing, corrupt and MIME-mismatched media receive 404 with private no-cache headers. The browser inserts an image only after a successful supported response; failures leave a localized unavailable message instead of a broken placeholder. Unauthenticated media requests remain behind the existing session guard and redirect to the localized login route without returning a response body. Demo item cards use the existing theme tokens and responsive lavender styling.

**Regression checks actually run:** `php tests\private_media_test.php` completed six checks successfully: text-only items produce no media slot or image; a valid PNG fixture produces a private media slot with localized alt text and passes full-byte MIME validation; missing/corrupt/MIME-mismatched data maps to 404; a real unauthenticated HTTP request to the private-media route returned 303 to login with an empty body; the shared Secret Area item renderer remains after the controller's authentication guard and renders a mixed text/image fixture correctly; and the database-content translation notice is present in all five dictionaries.

**Limitations:** No runtime database configuration was set for this exchange, and no credentials or private configuration were accessed. No database connection was opened and no records were read or changed. The real MySQL-authenticated Secret Area and image response were not exercised here. The renderer test uses controlled, in-memory demo fixtures; it does not claim an authenticated database integration pass. Retest the logged-in page, a real supported image, a text-only record and authenticated missing/invalid media requests against the disposable local MySQL setup before release. Dynamic database strings remain in the language they were entered; no automatic translation is claimed.

## HTTPS, input validation, secrets, authentication, failure handling, backup

