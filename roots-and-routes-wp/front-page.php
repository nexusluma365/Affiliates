<?php
get_header();
$affiliate_url = home_url('/affiliate/');
?>
<div class="page-shell">
  <header class="logo-bar">
    <div class="container nav-inner">
      <div class="logo-text">Roots <span>&amp;</span> Routes</div>
      <div class="nav-actions">
        <a href="<?php echo esc_url($affiliate_url); ?>" class="affiliate-link"><i class="fa-solid fa-handshake"></i>&nbsp; Become An Affiliate</a>
        <a href="#signup" class="nav-link signup-trigger"><i class="fa-solid fa-plane-departure"></i> Get Early Access</a>
      </div>
    </div>
  </header>

  <section class="hero">
    <div class="container hero-grid">
      <div class="hero-globe-stage" aria-label="Rotating earth globe">
        <div class="trip-globe-wrap" aria-hidden="true">
          <div class="trip-globe"></div>
        </div>
        <a href="#signup" class="hero-globe-cta signup-trigger"><small>7-Day Trial Access</small><span>Book Your Next Trip</span></a>
      </div>
    </div>
  </section>

  <section class="section" id="offer">
    <div class="container">
      <div class="section-header">
        <p class="eyebrow">Stop guessing before you book</p>
        <h2>Unlock <span>Smarter Trips</span> And Private Flight Savings</h2>
        <p class="section-copy">Every expensive trip starts with missing information. Roots &amp; Routes helps you spot smarter routes, better timing, and real destination costs before your money is already gone. Start free for 7 days, then keep your travel advantage for only $11/month.</p>
      </div>

      <div class="offer-grid">
        <div class="offer-card">
          <div class="offer-badge"><i class="fa-solid fa-gift"></i> Early Access Bundle</div>
          <img class="offer-product-image" src="<?php echo esc_url(rar_asset('iphone-mockup.png')); ?>" alt="Roots and Routes app preview on iPhone">
          <div class="offer-title">Stop Overpaying. <span>Plan Like An Insider.</span></div>
          <p class="offer-copy">Most travelers find out what they should have booked after they land. Roots &amp; Routes gives you the advantage before you buy: smarter timing, cheaper route ideas, destination cost clues, and trip guidance built to protect your budget.</p>
          <div class="reward-box"><strong>Your Travel Advantage Starts Today</strong><span>Pay $0 today, unlock immediate access, and use the next 7 days to plan with more confidence. Keep access for $11/month after the trial unless you cancel before renewal.</span></div>
          <a href="#signup" class="btn-accent signup-trigger"><i class="fa-solid fa-passport"></i> Start My 7-Day Travel Advantage</a>
          <p class="btn-note"><i class="fa-solid fa-circle-check"></i> $0 today • 7-day free trial • then $11/month • cancel anytime</p>
        </div>

        <div>
          <div class="list-label"><i class="fa-solid fa-box-open"></i> What Your Early Access Unlocks</div>
          <ul class="benefit-list">
            <li class="benefit-item"><div class="b-icon"><i class="fa-solid fa-calendar-check"></i></div><div class="b-text"><strong>7-Day Free App Access</strong><span>Try Roots &amp; Routes before public launch. Your first 7 days are free, then membership is only $11/month unless canceled.</span></div><div class="b-tag">Free</div></li>
            <li class="benefit-item"><div class="b-icon"><i class="fa-solid fa-star"></i></div><div class="b-text"><strong>Founder-Only Perks</strong><span>Early users get priority access, founder pricing, member-only travel updates, and future app features before the public.</span></div><div class="b-tag">Founder</div></li>
            <li class="benefit-item"><div class="b-icon"><i class="fa-solid fa-wallet"></i></div><div class="b-text"><strong>Real Destination Cost Guides</strong><span>See estimated food, transportation, attractions, and daily costs so your trip budget does not surprise you after you land.</span></div><div class="b-tag">Savings</div></li>
            <li class="benefit-item"><div class="b-icon"><i class="fa-solid fa-robot"></i></div><div class="b-text"><strong>AI Trip Planning Tools</strong><span>Get smarter suggestions on where to go, what to expect, how long to stay, and how to plan around your budget.</span></div><div class="b-tag">AI</div></li>
            <li class="benefit-item"><div class="b-icon"><i class="fa-solid fa-users"></i></div><div class="b-text"><strong>Referral Reward Potential</strong><span>Invite friends later to unlock bonus travel perks, referral rewards, and special early-member opportunities.</span></div><div class="b-tag">Viral</div></li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <section class="section problem-section" id="why">
    <div class="container">
      <div class="section-header">
        <p class="eyebrow">The Real Problem</p>
        <h2>Most Trips Get Expensive <span>After You Land</span></h2>
        <p class="section-copy">Travelers usually know the flight and hotel cost, but the hidden spending starts once they arrive. That is where Roots &amp; Routes becomes the traveler's unfair advantage.</p>
      </div>
      <div class="problem-grid">
        <div class="problem-card"><i class="fa-solid fa-money-bill-wave"></i><strong>Tourist Prices</strong><span>People overpay because they do not know normal local costs.</span></div>
        <div class="problem-card"><i class="fa-solid fa-map-location-dot"></i><strong>Wrong Areas</strong><span>Travelers book places without knowing what is nearby.</span></div>
        <div class="problem-card"><i class="fa-solid fa-taxi"></i><strong>Ride Confusion</strong><span>Airport and local transportation prices can be unclear.</span></div>
        <div class="problem-card"><i class="fa-solid fa-camera"></i><strong>Tourist Traps</strong><span>People waste money on places that are not worth it.</span></div>
        <div class="problem-card"><i class="fa-solid fa-wallet"></i><strong>Budget Shock</strong><span>Small costs add up fast when the traveler is unprepared.</span></div>
      </div>
      <div class="solution-box">Roots &amp; Routes helps travelers plan like someone who has <span>already been there.</span></div>
    </div>
  </section>

  <section class="section final-cta" id="cta">
    <div class="container">
      <div class="cta-box">
        <p class="eyebrow">Your next trip should not punish your wallet</p>
        <h2>Book With Confidence. <span>Travel With More Money Left.</span></h2>
        <p class="section-copy">Join before public launch and use your 7-day free trial to make your next trip smarter before the prices, tourist traps, and surprise costs get a vote.</p>
        <a href="#signup" class="btn-accent signup-trigger"><small>7-Day Trial Access</small><span><i class="fa-solid fa-plane-departure"></i> Start My 7-Day Free Trial</span></a>
        <p class="btn-note" style="justify-content:center;"><i class="fa-solid fa-shield-halved"></i> $0 today • 7-day free trial • then $11/month • cancel anytime before renewal</p>
      </div>
    </div>
  </section>

  <div class="guarantee-strip">
    <div class="container guarantee-inner">
      <i class="fa-solid fa-gift g-icon"></i>
      <div class="g-text"><strong>Clear Trial. Clear Price. Real Access.</strong><span>Start free for 7 days. After your trial, access continues at $11/month unless canceled. Card setup is handled securely by Stripe on this page.</span></div>
    </div>
  </div>
</div>

<div class="signup-modal" id="signupModal" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="signupTitle">
  <div class="signup-panel">
    <button class="signup-close" type="button" aria-label="Close signup"><i class="fa-solid fa-xmark"></i></button>
    <div class="signup-form-wrap">
      <div class="signup-kicker">Founding Traveler Access</div>
      <h3 id="signupTitle">Start Your 7-Day Free Trial</h3>
      <p class="signup-copy">Create your early-access account and complete secure Stripe card setup without leaving this page. You pay $0 today. After 7 days, access renews at $11/month unless canceled.</p>
      <div class="signup-summary"><strong>Private Flight Savings Access</strong><span>$0 today • 7 days free • then $11/month • cancel anytime</span></div>
      <form class="signup-form" id="early-access-form" data-rewardful="true">
        <input type="hidden" name="plan" value="Roots & Routes Early Access - 7-day trial then $11/month">
        <input type="hidden" name="trial_terms" value="7-day free trial, $11/month after trial unless canceled">
        <div class="checkout-step" id="details-step">
          <div class="checkout-review" aria-label="Trial and billing summary">
            <div class="checkout-review-row"><span>Today</span><strong>$0.00</strong></div>
            <div class="checkout-review-row"><span>Trial length</span><strong>7 days</strong></div>
            <div class="checkout-review-row"><span>After trial</span><strong>$11/month</strong></div>
            <div class="checkout-review-total">Private flight savings access included</div>
          </div>
          <div class="field-row">
            <label>Full Name<input type="text" name="name" autocomplete="name" placeholder="Full name" required></label>
            <label>Email Address<input type="email" name="email" autocomplete="email" placeholder="you@example.com" required></label>
          </div>
          <label>Phone Number<input type="tel" name="phone" autocomplete="tel" placeholder="(555) 123-4567" required></label>
          <label>Where do you want to travel next?<input type="text" name="dream_destination" placeholder="Dominican Republic, Japan, Dubai, etc."></label>
          <label>What kind of traveler are you?
            <select name="traveler_type">
              <option value="">Select one</option>
              <option>Budget traveler</option>
              <option>Luxury traveler</option>
              <option>Family traveler</option>
              <option>Solo traveler</option>
              <option>Digital nomad</option>
              <option>Not sure yet</option>
            </select>
          </label>
          <div class="payment-note">
            <strong><i class="fa-solid fa-credit-card"></i> Secure Stripe Payment</strong>
            <span>Your card is added securely through Stripe on this page. You will not be charged today. Your membership renews at $11/month after your 7-day trial unless you cancel.</span>
          </div>
          <button class="btn-accent signup-submit" id="submit-signup" type="submit"><i class="fa-solid fa-lock-open"></i> Continue To Secure Card Setup</button>
          <p class="signup-secure"><i class="fa-solid fa-shield-halved"></i> Secure checkout powered by Stripe. $0 today, 7 days free, then $11/month.</p>
        </div>
        <div class="checkout-step is-hidden" id="payment-step">
          <div class="checkout-loading is-visible" id="checkout-loading"><i class="fa-solid fa-spinner fa-spin"></i> Loading secure Stripe checkout...</div>
          <div class="checkout-error" id="checkout-error"></div>
          <div id="stripe-checkout"></div>
          <p class="signup-secure"><i class="fa-solid fa-shield-halved"></i> Complete card setup here. After checkout, access should redirect to your private flight savings page.</p>
        </div>
      </form>
    </div>
  </div>
</div>
<?php
get_footer();
