(function () {
  const form = document.querySelector('#affiliate-signup-form');
  const submit = document.querySelector('#affiliate-submit');
  const statusBox = document.querySelector('#affiliate-status');
  const result = document.querySelector('#referral-result');
  const referralLink = document.querySelector('#referral-link');

  if (!form) return;

  function showStatus(type, message) {
    statusBox.className = `status show ${type}`;
    statusBox.textContent = message;
  }

  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    submit.disabled = true;
    submit.textContent = 'Creating affiliate...';
    statusBox.className = 'status';
    result.className = 'referral-result';

    try {
      const response = await fetch(RAR_CONFIG.affiliateEndpoint, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(Object.fromEntries(new FormData(form)))
      });
      const data = await response.json();

      if (!response.ok) {
        throw new Error(data.message || 'Unable to create affiliate right now.');
      }

      showStatus('ok', data.message || 'Affiliate account created.');
      if (data.referralUrl) {
        referralLink.href = data.referralUrl;
        referralLink.textContent = data.referralUrl;
        result.className = 'referral-result show';
      }
      form.reset();
    } catch (error) {
      showStatus('err', error.message);
    } finally {
      submit.disabled = false;
      submit.textContent = 'Create my affiliate link';
    }
  });
})();
