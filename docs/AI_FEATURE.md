# AI Menu Assistant Feature (`MenuAssistant`)

## 1. Purpose
The **PapaPriza AI Menu Assistant** is a floating chat widget on the public `/menu` page designed to help visitors quickly ask questions about PapaPriza's pizzas, ingredients/descriptions, prices, ordering steps, and contact options.

---

## 2. Model and API Used
- **Provider:** Google Gemini Developer API (REST `generateContent` endpoint)
- **Endpoint:** `https://generativelanguage.googleapis.com/v1beta/models/{model}:generateContent`
- **Default Model:** `gemini-3.8-flash` (configurable via `GEMINI_MODEL` in `.env`, using the free tier)
- **Backend Integration:** Server-side HTTP call via Laravel's `Illuminate\Support\Facades\Http` facade in `App\Http\Controllers\AssistantController@ask` (`POST /assistant/ask`), with a 15-second timeout.
- **Frontend Integration:** Vue 3 component (`resources/js/components/MenuAssistant.vue`) bundled with Vite.

---

## 3. Data Sent to the AI
To protect user privacy and keep responses grounded:
- **Sent to Gemini:**
  - Server-side `system_instruction` containing the verified pizza list from `config/menu.php` (`Creamy Spinach Pizza`, `All Meat Pizza`, `Garlic Shrimp`), prices, and basic ordering/contact instructions.
  - The user's current typed question (validated to a maximum of 300 characters).
  - Up to the last **6** conversation turns (`role` and `text` only) for context.
- **NOT sent to Gemini:**
  - No customer names, email addresses, delivery addresses, user IDs, passwords, order records, or IP addresses are ever included in the API request.

---

## 4. Limitations
- **Menu Scope Only:** The assistant only knows the 3 pizzas defined in `config/menu.php` and basic ordering/contact flows. It does not check live inventory, delivery rider status, store hours, or custom pricing.
- **AI Accuracy:** Like all large language models, responses can occasionally be inaccurate or incomplete. Customers should verify final prices shown on the `/menu` cards and order modal, or use the `/contact` page for special requests.
- **Rate Limiting:** `POST /assistant/ask` is rate-limited (`throttle:20,1`, up to 20 requests per minute) to prevent abuse and protect free-tier quotas.
- **Availability:** If the Gemini API key is missing, times out (15s), or hits quota limits, the endpoint logs a warning (without the key) and returns a friendly HTTP `503` message so customers can continue browsing and ordering normally.

---

## 5. Ethics, Accessibility, and Privacy (RA 10173 Compliance)
- **Transparency:** The widget button (`Ask PapaPriza AI`), panel header (`PapaPriza AI Assistant`), and initial greeting clearly identify the feature as an AI assistant rather than a human agent.
- **Data Privacy Act of 2012 (Philippines — Republic Act No. 10173):**
  - *Transparency:* Users know they are interacting with an AI helper before submitting a question.
  - *Legitimate Purpose:* Questions are processed solely to answer menu and ordering inquiries in real time.
  - *Proportionality / Data Minimization:* No personal data (PII) is transmitted to Google's API, chat history is kept only in browser memory for the active page session (not stored in a database), and the system prompt instructs the model never to ask for passwords, addresses, phone numbers, or payment information.
- **Accessibility (HCI):** Includes `aria-live="polite"` message updates, `Esc` to close with focus restoration, focus-to-input on open, labeled input, keyboard submission (`Enter`), suggestion chips for recognition over recall, high-contrast color combinations ($\ge 4.5:1$), and error retry controls.

---

## 6. How to Configure the API Key

### Local Development (`.env`)
1. Generate a free Gemini API key from Google AI Studio.
2. Add the following to your local `.env` file (never commit `.env` to Git):
   ```env
   GEMINI_API_KEY=your_actual_api_key_here
   GEMINI_MODEL=gemini-3.8-flash
   ```
3. Clear config cache if cached:
   ```bash
   php artisan config:clear
   ```

### Production (Render)
1. Open your PapaPriza Web Service in the **Render Dashboard**.
2. Go to **Environment** -> **Environment Variables**.
3. Add `GEMINI_API_KEY` with your real API key and `GEMINI_MODEL` (`gemini-3.8-flash`).
4. Save changes and trigger a redeploy if needed.
