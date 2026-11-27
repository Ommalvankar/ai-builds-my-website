# Architectural & Product Decisions

## Key Choices
- **Structured JSON Sections over Raw AI HTML:** Storing website content as typed JSON (`hero`, `about`, `services`, `gallery`, `contact`) in MySQL prevents XSS/broken layouts from untrusted inputs, lets Blade escape every string safely, and enables single-section AI regeneration without overwriting manual edits.
- **Two-Pass AI Pipeline (Verify -> Resolve -> Generate):** Pass 1 extracts facts using Gemini with Google Search Grounding and flags duplicate businesses, conflicting values (e.g., two phone numbers), and missing critical details before generating copy—enforcing the Golden Rule of never inventing facts.
- **Defense-in-Depth Against Prompt Injection:** All scraped HTML, PDFs, and notes are wrapped inside `<untrusted_business_data>` XML delimiters with an explicit system instruction treating inner text strictly as passive data.
- **Graceful Scraping & AI Downtime Fallbacks:** URL fetches use a 5-second timeout; `403`/`429`/login walls mark the source `blocked` and fall back to public web search. Gemini calls retry twice and preserve all ingested sources in MySQL with a one-click Retry button if the API is unreachable.

## What Was Cut (48-Hour Scope)
- Multi-user authentication & dashboard roles (single-session workspace flow prioritized).
- Custom domain DNS verification and SSL provisioning (sites publish to `/s/{slug}`).
- Async queue workers for large multi-page PDF parsing.

## What's Next
- Laravel Queue workers + Horizon for background ingestion of large catalogs and scanned OCR PDFs.
- Multi-theme templates and color-palette customization in the editor.
- Direct Google Business Profile OAuth import.