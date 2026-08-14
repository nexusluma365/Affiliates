(function () {
  const signupModal = document.querySelector('#signupModal');
  const signupTriggers = document.querySelectorAll('.signup-trigger');
  const signupClose = document.querySelector('.signup-close');
  const signupForm = document.querySelector('#early-access-form');
  const submitButton = document.querySelector('#submit-signup');
  const detailsStep = document.querySelector('#details-step');
  const paymentStep = document.querySelector('#payment-step');
  const checkoutLoading = document.querySelector('#checkout-loading');
  const checkoutError = document.querySelector('#checkout-error');

  if (!signupModal || !signupForm) return;

  function openSignup(event) {
    if (event) event.preventDefault();
    signupModal.classList.add('is-open');
    signupModal.setAttribute('aria-hidden', 'false');
    document.body.classList.add('modal-open');
    signupModal.querySelector('input[name="name"]')?.focus();
  }

  function closeSignup() {
    signupModal.classList.remove('is-open');
    signupModal.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('modal-open');
  }

  function showCheckoutError(message) {
    checkoutLoading.classList.remove('is-visible');
    checkoutError.textContent = message;
    checkoutError.classList.add('is-visible');
    submitButton.disabled = false;
    submitButton.innerHTML = '<i class="fa-solid fa-lock-open"></i> Continue To Secure Card Setup';
  }

  signupTriggers.forEach((trigger) => trigger.addEventListener('click', openSignup));
  signupClose.addEventListener('click', closeSignup);
  signupModal.addEventListener('click', (event) => {
    if (event.target === signupModal) closeSignup();
  });
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && signupModal.classList.contains('is-open')) closeSignup();
  });

  signupForm.addEventListener('submit', async function (event) {
    event.preventDefault();
    checkoutError.classList.remove('is-visible');
    submitButton.disabled = true;
    submitButton.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Preparing Secure Checkout...';

    const formData = new FormData(signupForm);
    const customer = {
      name: formData.get('name'),
      email: formData.get('email'),
      phone: formData.get('phone'),
      dream_destination: formData.get('dream_destination'),
      traveler_type: formData.get('traveler_type'),
      referral: formData.get('referral') || window.Rewardful?.referral || null
    };

    try {
      detailsStep.classList.add('is-hidden');
      paymentStep.classList.remove('is-hidden');
      checkoutLoading.classList.add('is-visible');

      const response = await fetch(RAR_CONFIG.checkoutEndpoint, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(customer)
      });
      const data = await response.json();

      if (!response.ok) throw new Error(data.message || 'Unable to create Stripe checkout session.');
      if (!data.clientSecret) throw new Error('Missing Stripe client secret.');
      if (!data.publishableKey) throw new Error('Missing Stripe publishable key.');

      const stripe = Stripe(data.publishableKey);
      const embeddedCheckout = await stripe.initEmbeddedCheckout({ clientSecret: data.clientSecret });
      checkoutLoading.classList.remove('is-visible');
      embeddedCheckout.mount('#stripe-checkout');
    } catch (error) {
      showCheckoutError(error.message || 'Checkout could not load yet. Check your Roots & Routes settings in WordPress.');
    }
  });
})();
