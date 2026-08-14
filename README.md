# Roots & Routes

Static landing page for Roots & Routes, configured for GitHub and Netlify.

## Files

- `index.html` is the Netlify entrypoint.
- `preview (1).html` is retained as the original working preview.
- `netlify/functions/create-embedded-checkout-session.js` creates a Stripe Embedded Checkout Session.

## Netlify Setup

Set these environment variables in Netlify before using checkout:

- `STRIPE_SECRET_KEY`
- `STRIPE_PUBLISHABLE_KEY`
- `STRIPE_PRICE_ID`
- `SITE_URL`
- `REWARDFUL_API_SECRET`
- `REWARDFUL_CAMPAIGN_ID` (optional, only needed if the affiliate program should use a non-default Rewardful campaign)

`STRIPE_PRICE_ID` should point to the recurring subscription price for the monthly plan. The function applies a 7-day trial.

The Rewardful tracking script is installed with site ID `0dcd77`. Customer referrals are passed to Stripe as `client_reference_id`, and `/affiliate/` creates affiliates through Rewardful's REST API so the site does not depend on a hosted Rewardful signup URL.

## Local Development

```bash
npm install
npm run dev
```

## Validation

```bash
npm run check
```
