function json(statusCode, body) {
  return {
    statusCode,
    headers: {
      'Content-Type': 'application/json'
    },
    body: JSON.stringify(body)
  };
}

function clean(value) {
  return String(value || '').trim();
}

function firstError(data) {
  if (Array.isArray(data.details) && data.details.length) {
    return data.details.join(' ');
  }
  return data.error || 'Rewardful could not create this affiliate.';
}

exports.handler = async function handler(event) {
  if (event.httpMethod !== 'POST') {
    return json(405, { error: 'Method not allowed' });
  }

  if (!process.env.REWARDFUL_API_SECRET) {
    return json(500, {
      error: 'Rewardful is almost connected. Add REWARDFUL_API_SECRET in Netlify environment variables, then redeploy.'
    });
  }

  let payload;
  try {
    payload = JSON.parse(event.body || '{}');
  } catch (error) {
    return json(400, { error: 'Invalid JSON payload.' });
  }

  const firstName = clean(payload.first_name);
  const lastName = clean(payload.last_name);
  const email = clean(payload.email).toLowerCase();
  const paypalEmail = clean(payload.paypal_email).toLowerCase();

  if (!firstName || !lastName || !email) {
    return json(400, { error: 'First name, last name, and email are required.' });
  }

  const params = new URLSearchParams({
    first_name: firstName,
    last_name: lastName,
    email,
    state: 'active',
    receive_new_commission_notifications: 'true'
  });

  if (paypalEmail) params.set('paypal_email', paypalEmail);
  if (process.env.REWARDFUL_CAMPAIGN_ID) {
    params.set('campaign_id', process.env.REWARDFUL_CAMPAIGN_ID);
  }

  try {
    const response = await fetch('https://api.getrewardful.com/v1/affiliates', {
      method: 'POST',
      headers: {
        Authorization: `Basic ${Buffer.from(`${process.env.REWARDFUL_API_SECRET}:`).toString('base64')}`,
        'Content-Type': 'application/x-www-form-urlencoded'
      },
      body: params
    });
    const data = await response.json();

    if (!response.ok) {
      return json(response.status, { error: firstError(data) });
    }

    const referralUrl = Array.isArray(data.links) && data.links[0] ? data.links[0].url : null;

    return json(200, {
      message: referralUrl
        ? 'Your affiliate account is ready.'
        : 'Your affiliate account is ready, but Rewardful did not return a tracking link. Check the affiliate in Rewardful.',
      affiliateId: data.id,
      referralUrl
    });
  } catch (error) {
    return json(502, {
      error: 'Could not reach Rewardful. Please try again in a minute.'
    });
  }
};
