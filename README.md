# Roots & Routes

Affiliate signup page for Roots & Routes, configured for GitHub and Netlify.

## Files

- `index.html` is the main affiliate page.
- `affiliate/index.html` is the same affiliate page available at `/affiliate/`.
- `netlify/functions/create-rewardful-affiliate.js` creates affiliates through Rewardful's REST API.

## Netlify Setup

Set these environment variables in Netlify before using affiliate signup:

- `REWARDFUL_API_SECRET`
- `REWARDFUL_CAMPAIGN_ID` (optional, only needed if the affiliate program should use a non-default Rewardful campaign)

The Rewardful tracking script is installed with site ID `0dcd77`. The signup form creates affiliates through Rewardful's REST API so the site does not depend on a hosted Rewardful signup URL.

## Local Development

```bash
npm install
npm run dev
```

## Validation

```bash
npm run check
```
