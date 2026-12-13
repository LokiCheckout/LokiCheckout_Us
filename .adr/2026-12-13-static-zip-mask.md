# Keep the ZIP mask script static

- Date: 2026-12-13
- Status: Accepted

## Context
The checkout authorizes the inline ZIP mask script through its Content Security Policy. The script only needs the postcode at input time.

## Decision
Declare strict types and the standard block and escaper in `view/frontend/templates/script/component-extender/zip-code-mask.phtml`. Keep the postcode out of the rendered script and select the mask in the browser.

## Consequences
The generated JavaScript is unchanged. Theme overrides require no changes. The mask remains a formatting aid; checkout still validates postcodes separately.
