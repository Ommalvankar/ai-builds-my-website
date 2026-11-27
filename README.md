# AI Builds My Website

An AI-powered website generator built with **Laravel, MySQL, Tailwind CSS, Alpine.js, and Google Gemini**. A business owner provides any mix of their business name, city, Google Business/social links, PDFs, price lists, and photos—and the app verifies the facts, resolves conflicts, generates an editable multi-section website, and publishes it to a live URL (`/s/{slug}`).

---

## Core Features & Edge-Case Handling

- **Multi-Source Ingestion:** Parses uploaded PDFs (`smalot/pdfparser`), fetches pasted URLs, accepts raw notes/price lists, and stores uploaded business photos.
- **Duplicate Business Disambiguation:** Searches for matching businesses in the specified city and prompts the user to select the right listing before generating copy.
- **Golden Rule (Never Invent Facts):** Uses a two-pass AI workflow (*Extract & Verify → Resolve Conflicts → Generate*). If two sources disagree (e.g., two phone numbers) or critical info is missing, the user is asked to clarify rather than letting the AI guess.
- **Social Scraping Fallback:** Detects `403`, `429`, or login walls on platforms like Instagram/Facebook without crashing, flags the source as `blocked`, and falls back to public web search grounding.
- **Prompt Injection Defense:** Wraps all untrusted PDF, HTML, and user note content inside `<untrusted_business_data>` XML delimiters with explicit system-level override rules, and escapes all rendered output via Blade `{{ }}`.
- **Graceful AI Downtime Recovery:** Wraps Gemini API calls with retries and timeouts. If the AI service fails or rate-limits, ingested sources remain safely stored in MySQL with a one-click **Retry AI** flow.
- **Section Editing & Single-Section Regeneration:** Edit any section (`hero`, `about`, `services`, `gallery`, `contact`) inline or regenerate a single section with custom tone instructions without overwriting manual edits.

---

## Tech Stack

- **Backend:** PHP 8.2+ / Laravel
- **Database:** MySQL 8
- **Frontend:** Blade, Tailwind CSS, Alpine.js
- **AI & Search:** Google Gemini API (`gemini-2.5-flash`) with Google Search Grounding

---

## Local Setup Instructions

1. **Clone the repository and install dependencies:**
   ```bash
   git clone <your-repo-url>
   cd ai-website-builder
   composer install