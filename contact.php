<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Apply to drive with Selamta Transport LLC - safe rides, reliable service, compassionate care.">
  <meta name="theme-color" content="#031d38" />
  <link rel="icon" type="image/png" sizes="32x32" href="images/favicon-32x32_v3.png">
  <link rel="apple-touch-icon" sizes="180x180" href="images/apple-touch-icon_v3.png">
  <title>Driver Application | Selamta Transport LLC</title>
  <!-- Same stylesheets as index.php, plus page-specific additions -->
  <link rel="stylesheet" href="fontawesome/css/all.min.css?v=3.8">
  <link rel="stylesheet" href="css/demo.css?v=3.8">
  <link rel="stylesheet" href="css/driver-application.css?v=3.8">
</head>

<body>

  <!-- ===== Header / navigation (identical to index.php; anchors point back to the home page) ===== -->
  <nav class="nav">
    <div class="container">
      <a class="brand" href="index.php#home"><img src="images/logo_250_v3.png" class="brand-mark_img" alt="Selamta Transport LLC">
      </a>
      <button class="menu" onclick="document.querySelector('.links').classList.toggle('open')" aria-label="Open menu">☰</button>
      <div class="links">
        <a href="index.php#home">Home</a>
        <a href="index.php#about">About Us</a>
        <a href="index.php#mission">Mission</a>
        <a href="index.php#services">Services</a>
        <a href="index.php#why">Why Us</a>
        <a href="index.php#contact">Contact</a>
        <a class="call-us" href="tel:+19135680962">
          <span class="call-title">
            <i class="fas fa-phone-alt"></i> CALL US
          </span>
          <strong>+1 913 568 0962</strong>
        </a>
      </div>
    </div>
  </nav>

  <!-- ===== Page banner ===== -->
  <header class="da-hero">
    <img class="da-hero-image" src="images/selamta-home6.png" alt="">
    <div class="da-hero-overlay"></div>
    <div class="container">
      <div class="eyebrow_v2">Join Our Team</div>
      <h1>Driver <span>Application</span></h1>
      <p>Help us deliver safe rides, reliable service, and compassionate care. Tell us about yourself and our team will be in touch.</p>
    </div>
  </header>

  <main class="da-main">
    <div class="container da-layout">

      <!-- ===== Right: application form ===== -->
      <section class="panel da-panel" id="apply" aria-labelledby="apply-title">
        <div class="eyebrow_v2">Apply Now</div>
        <h2 id="apply-title">Driver Application Form</h2>
        <p class="da-lead">Complete the form below. It only takes a few minutes.</p>
        <p class="da-req-note"><span class="da-star">*</span> indicates a required field</p>

        <form id="driverForm" class="da-form" action="https://api.web3forms.com/submit" method="POST">

          <!-- Web3Forms Access Key (existing key, unchanged) -->
          <input type="hidden" name="access_key" value="986ddd17-c9ce-4ad7-b662-b79fb900290d">
          <input type="hidden" name="subject" value="New Driver Application - Selamta Transport LLC">
          <input type="hidden" name="from_name" value="Selamta Driver Application">

          <!-- Spam honeypot (Web3Forms "botcheck"): real users never see or tick this -->
          <input type="checkbox" name="botcheck" class="da-sr-only" tabindex="-1" autocomplete="off" aria-hidden="true">

          <!-- Personal information -->
          <fieldset class="da-section">
            <legend class="da-section-title"><i class="fas fa-user" aria-hidden="true"></i> Personal Information</legend>
            <div class="form-grid">
              <div class="field">
                <label for="first_name">First Name <span class="da-star" aria-hidden="true">*</span></label>
                <div class="da-input-wrap">
                  <i class="fas fa-user" aria-hidden="true"></i>
                  <input id="first_name" name="first_name" type="text" placeholder="e.g. Jhon" autocomplete="given-name" required aria-describedby="first_name_err">
                </div>
                <p class="da-error-msg" id="first_name_err" role="alert"></p>
              </div>
              <div class="field">
                <label for="last_name">Last Name <span class="da-star" aria-hidden="true">*</span></label>
                <div class="da-input-wrap">
                  <i class="fas fa-user" aria-hidden="true"></i>
                  <input id="last_name" name="last_name" type="text" placeholder="e.g. Smith" autocomplete="family-name" required aria-describedby="last_name_err">
                </div>
                <p class="da-error-msg" id="last_name_err" role="alert"></p>
              </div>
            </div>
          </fieldset>

          <!-- Contact information -->
          <fieldset class="da-section">
            <legend class="da-section-title"><i class="fas fa-address-book" aria-hidden="true"></i> Contact Information</legend>
            <div class="form-grid">
              <div class="field">
                <label for="phone">Phone Number <span class="da-star" aria-hidden="true">*</span></label>
                <div class="da-input-wrap">
                  <i class="fas fa-phone-alt" aria-hidden="true"></i>
                  <input id="phone" name="phone" type="tel" inputmode="tel" placeholder="(913) 555-0123" autocomplete="tel" required aria-describedby="phone_err">
                </div>
                <p class="da-error-msg" id="phone_err" role="alert"></p>
              </div>
              <div class="field">
                <label for="email">Email Address <span class="da-star" aria-hidden="true">*</span></label>
                <div class="da-input-wrap">
                  <i class="fas fa-envelope" aria-hidden="true"></i>
                  <input id="email" name="email" type="email" placeholder="you@example.com" autocomplete="email" required aria-describedby="email_err">
                </div>
                <p class="da-error-msg" id="email_err" role="alert"></p>
              </div>
              <div class="field full">
                <label for="address">Contact Address <span class="da-star" aria-hidden="true">*</span></label>
                <div class="da-input-wrap">
                  <i class="fas fa-home" aria-hidden="true"></i>
                  <input id="address" name="address" type="text" placeholder="Street address, apt/unit" autocomplete="street-address" required aria-describedby="address_err">
                </div>
                <p class="da-error-msg" id="address_err" role="alert"></p>
              </div>
              <div class="field">
                <label for="city">City <span class="da-star" aria-hidden="true">*</span></label>
                <div class="da-input-wrap">
                  <i class="fas fa-city" aria-hidden="true"></i>
                  <input id="city" name="city" type="text" placeholder="e.g. Lenexa" autocomplete="address-level2" required aria-describedby="city_err">
                </div>
                <p class="da-error-msg" id="city_err" role="alert"></p>
              </div>
              <div class="field">
                <label for="state">State <span class="da-star" aria-hidden="true">*</span></label>
                <div class="da-input-wrap">
                  <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                  <select id="state" name="state" autocomplete="address-level1" required aria-describedby="state_err">
                    <option value="">Select a state</option>
                  </select>
                </div>
                <p class="da-error-msg" id="state_err" role="alert"></p>
              </div>
              <div class="field">
                <label for="zip">ZIP Code <span class="da-star" aria-hidden="true">*</span></label>
                <div class="da-input-wrap">
                  <i class="fas fa-mail-bulk" aria-hidden="true"></i>
                  <input id="zip" name="zip" type="text" inputmode="numeric" maxlength="10" placeholder="e.g. 66215" autocomplete="postal-code" required aria-describedby="zip_err">
                </div>
                <p class="da-error-msg" id="zip_err" role="alert"></p>
              </div>
            </div>
          </fieldset>

          <!-- About -->
          <fieldset class="da-section">
            <legend class="da-section-title"><i class="fas fa-comment-dots" aria-hidden="true"></i> About You</legend>
            <div class="field">
              <label for="about">About Yourself <span class="da-star" aria-hidden="true">*</span></label>
              <textarea id="about" name="about" maxlength="1500" placeholder="Tell us about your driving experience, your availability, and why you'd like to drive with Selamta Transport." required aria-describedby="about_err about_count"></textarea>
              <div class="da-counter" id="about_count" aria-live="off">0 / 1500</div>
              <p class="da-error-msg" id="about_err" role="alert"></p>
            </div>
          </fieldset>

          <!-- Optional SMS consent (NOT required; unchecked by default) -->
          <div class="da-consent">
            <span class="da-consent-tag">Optional</span>
            <label class="da-check" for="sms_consent">
              <input id="sms_consent" name="sms_consent" type="checkbox" value="Yes">
              <span>Optional SMS updates (not required to apply): I agree to receive recurring automated SMS messages from One Transport LLC about my driver, monitor, or independent-contractor application, hiring, onboarding, dispatch, route assignments, trip acceptance or start requests, weather alerts, inspections, compliance reminders, and work reminders. Message frequency varies. Message and data rates may apply. Reply STOP to cancel or HELP for help. Consent is not a condition of employment, purchase, or service. See our <a href="https://selamtatransport.com/privacy-policy" target="_blank" rel="xxxx">Privacy Policy</a> and <a href="https://selamtatransport.co//sms-terms-and-conditions" target="_blank" rel="xxxx">SMS Terms</a>.</span>
            </label>
          </div>

          <!-- Submission feedback -->
          <div id="formError" class="da-alert error" role="alert">
            <i class="fas fa-exclamation-circle" aria-hidden="true"></i>
            <span id="formErrorText"></span>
          </div>

          <button type="submit" id="submitBtn" class="btn dark da-submit">
            <i class="fas fa-spinner fa-spin da-spinner" aria-hidden="true"></i>
            <i class="fas fa-paper-plane da-submit-icon" aria-hidden="true"></i>
            <span id="submitText">Submit Application</span>
          </button>
        </form>

        <!-- Success state (replaces the form after a successful submission) -->
        <div id="formSuccess" class="da-success" role="status" aria-live="polite" tabindex="-1">
          <div class="da-success-icon"><i class="fas fa-check" aria-hidden="true"></i></div>
          <h2>Application Submitted!</h2>
          <p>Thank you for your interest in driving with Selamta Transport LLC. We've received your application and our team will review it and contact you soon.</p>
          <button type="button" id="newApplication" class="btn dark">Submit Another Application</button>
        </div>
      </section>

      <!-- ===== Left: why drive with us ===== -->
      <aside class="da-aside" aria-label="About driving with Selamta">
        <div class="eyebrow_v2">Drive With Us</div>
        <h2>Every Ride Matters</h2>
        <p>Transportation is more than getting from one place to another. It's about helping people reach the care they need with dignity and peace of mind.</p>
        <ul class="da-points">
          <li><i class="fas fa-shield-alt" aria-hidden="true"></i>
            <div><b>Safety First</b><span>Your safety and our passengers' safety is our top priority.</span></div>
          </li>
          <li><i class="fas fa-clock" aria-hidden="true"></i>
            <div><b>Reliable Service</b><span>Dependable, on-time pickups and drop-offs.</span></div>
          </li>
          <li><i class="fas fa-heart" aria-hidden="true"></i>
            <div><b>Compassionate Care</b><span>Kindness, patience, and respect for every passenger.</span></div>
          </li>
          <li><i class="fas fa-handshake" aria-hidden="true"></i>
            <div><b>Community Partnerships</b><span>Serve healthcare, schools, and families across the Kansas City Metro area.</span></div>
          </li>
        </ul>
        <div class="da-aside-call">
          <i class="fas fa-phone-alt" aria-hidden="true"></i>
          <div>Questions? Call us<br><a href="tel:+19135680962">+1 913 568 0962</a></div>
        </div>
      </aside>

    </div>
  </main>

  <!-- ===== Service area banner (same as index.php) ===== -->
  <section class="service-area-banner">
    <div class="container">
      <div class="service-area-content">
        <div class="service-area-icon">
          <i class="fas fa-map-marker-alt"></i>
        </div>
        <div>
          <h2>We Serve the Entire Kansas City Metro Area and Beyond</h2>
          <p>Reliable transportation where you need it, when you need it.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== Footer (identical to index.php; anchors point to the home page) ===== -->
  <footer class="footer">
    <div class="container">
      <div class="footer-grid">
        <div><a class="brand" href="index.php#home"><img src="images/logo_250.png" class="brand-mark_img" alt="Selamta Transport LLC"><span class="brand-text"><strong>SELAMTA</strong><span>TRANSPORT LLC</span></span></a>
          <p>Safe Rides • Reliable Service • Compassionate Care</p>
        </div>
        <div>
          <h4>Quick Links</h4><a href="index.php#home">Home</a><br><a href="index.php#about">About Us</a><br><a href="index.php#services">Services</a><br><a href="index.php#why">Why Choose Us</a><br><a href="index.php#contact">Contact</a>
        </div>
        <div>
          <h4>Our Services</h4><a href="index.php#services">Medical Appointments</a><br><a href="index.php#services">Dialysis Transportation</a><br><a href="index.php#services">Wheelchair Transportation</a><br><a href="index.php#services">Student Transportation</a><br><a href="index.php#services">More Services</a>
        </div>
        <div>
          <h4>Contact Us</h4>
          <p>☎ +1 913 568 0962</p>
          <p>✉ selamtatransport@gmail.com</p>
          <p>⌖ 8747 Noland Rd, Lenexa, Ks 66215</p>
        </div>
      </div>
      <div class="copyright">© 2026 Selamta Transport LLC. All rights reserved. Designed by: <a target="_blank" href="https://wa.me/251920516314">Tekeste Demesie</a></div>
    </div>
  </footer>

  <script>
    (function () {
      'use strict';

      /* ------------------------------------------------------------------
         Configuration
         ------------------------------------------------------------------ */
      var ENDPOINT = 'https://api.web3forms.com/submit';
      var TIMEOUT_MS = 20000;
      var PHONE_FALLBACK = '+1 913 568 0962';

      var STATES = ['Alabama','Alaska','Arizona','Arkansas','California','Colorado','Connecticut','Delaware',
        'District of Columbia','Florida','Georgia','Hawaii','Idaho','Illinois','Indiana','Iowa','Kansas',
        'Kentucky','Louisiana','Maine','Maryland','Massachusetts','Michigan','Minnesota','Mississippi',
        'Missouri','Montana','Nebraska','Nevada','New Hampshire','New Jersey','New Mexico','New York',
        'North Carolina','North Dakota','Ohio','Oklahoma','Oregon','Pennsylvania','Rhode Island',
        'South Carolina','South Dakota','Tennessee','Texas','Utah','Vermont','Virginia','Washington',
        'West Virginia','Wisconsin','Wyoming'];

      /* ------------------------------------------------------------------
         Element references
         ------------------------------------------------------------------ */
      var form = document.getElementById('driverForm');
      var submitBtn = document.getElementById('submitBtn');
      var submitText = document.getElementById('submitText');
      var errorBox = document.getElementById('formError');
      var errorText = document.getElementById('formErrorText');
      var successBox = document.getElementById('formSuccess');
      var aboutCounter = document.getElementById('about_count');
      var isSubmitting = false; // guards against double submission

      // Use our own validation messages (keeps native validation if JS is off)
      form.noValidate = true;

      // Populate the State dropdown
      var stateSelect = document.getElementById('state');
      STATES.forEach(function (name) {
        var opt = document.createElement('option');
        opt.value = name;
        opt.textContent = name;
        stateSelect.appendChild(opt);
      });

      /* ------------------------------------------------------------------
         Validation rules: each returns an error string, or '' when valid
         ------------------------------------------------------------------ */
      var NAME_RE = /^[\p{L}][\p{L}\s'.\-]*$/u;
      var EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
      var ZIP_RE = /^\d{5}(-\d{4})?$/;
      var PHONE_CHARS_RE = /^\+?[\d\s().\-]+$/;

      function validateName(label) {
        return function (v) {
          if (!v) return 'Please enter your ' + label + '.';
          if (v.length < 2) return label.charAt(0).toUpperCase() + label.slice(1) + ' must be at least 2 characters.';
          if (!NAME_RE.test(v)) return 'Use letters only (spaces, hyphens, apostrophes allowed).';
          return '';
        };
      }

      var rules = {
        first_name: validateName('first name'),
        last_name: validateName('last name'),
        phone: function (v) {
          if (!v) return 'Please enter your phone number.';
          var digits = v.replace(/\D/g, '');
          if (!PHONE_CHARS_RE.test(v) || digits.length < 10 || digits.length > 15) {
            return 'Enter a valid phone number, e.g. (913) 555-0123.';
          }
          if (!v.trim().startsWith('+') && digits.length === 11 && digits.charAt(0) !== '1') {
            return 'Enter a valid 10-digit phone number.';
          }
          if (!v.trim().startsWith('+') && digits.length > 11) {
            return 'Enter a valid 10-digit phone number.';
          }
          return '';
        },
        email: function (v) {
          if (!v) return 'Please enter your email address.';
          if (!EMAIL_RE.test(v)) return 'Enter a valid email address, e.g. you@example.com.';
          return '';
        },
        address: function (v) {
          if (!v) return 'Please enter your contact address.';
          if (v.length < 5) return 'Please enter your full street address.';
          return '';
        },
        city: function (v) {
          if (!v) return 'Please enter your city.';
          if (!NAME_RE.test(v)) return 'Enter a valid city name.';
          return '';
        },
        state: function (v) { return v ? '' : 'Please select your state.'; },
        zip: function (v) {
          if (!v) return 'Please enter your ZIP code.';
          if (!ZIP_RE.test(v)) return 'Enter a valid ZIP code (e.g. 66215 or 66215-1234).';
          return '';
        },
        about: function (v) {
          if (!v) return 'Please tell us a little about yourself.';
          if (v.length < 20) return 'Please write at least 20 characters (' + v.length + '/20).';
          return '';
        }
      };

      /* ------------------------------------------------------------------
         Field helpers
         ------------------------------------------------------------------ */
      function wrapperOf(input) { return input.closest('.field'); }

      function showError(input, message) {
        var wrap = wrapperOf(input);
        var msg = document.getElementById(input.id + '_err');
        wrap.classList.remove('is-valid');
        wrap.classList.add('is-invalid');
        input.setAttribute('aria-invalid', 'true');
        msg.innerHTML = '<i class="fas fa-exclamation-circle" aria-hidden="true"></i>';
        msg.appendChild(document.createTextNode(message));
      }

      function clearError(input, markValid) {
        var wrap = wrapperOf(input);
        var msg = document.getElementById(input.id + '_err');
        wrap.classList.remove('is-invalid');
        wrap.classList.toggle('is-valid', !!markValid);
        input.removeAttribute('aria-invalid');
        msg.textContent = '';
      }

      // Validate one field; returns true when valid
      function validateField(input) {
        var rule = rules[input.name];
        if (!rule) return true;
        var value = input.value.trim();
        var error = rule(value);
        if (error) { showError(input, error); return false; }
        clearError(input, true);
        return true;
      }

      var fields = Array.prototype.slice.call(form.querySelectorAll('input, select, textarea'))
        .filter(function (el) { return rules[el.name]; });

      /* ------------------------------------------------------------------
         Real-time validation: on blur first, then live while correcting
         ------------------------------------------------------------------ */
      fields.forEach(function (input) {
        var evt = input.tagName === 'SELECT' ? 'change' : 'blur';
        input.addEventListener(evt, function () {
          if (input.name === 'phone') formatPhone(input);
          validateField(input);
        });
        input.addEventListener('input', function () {
          if (wrapperOf(input).classList.contains('is-invalid')) validateField(input);
        });
      });

      // Tidy 10-digit US numbers into (913) 555-0123 once the user leaves the field
      function formatPhone(input) {
        var raw = input.value.trim();
        if (raw.startsWith('+')) return;
        var digits = raw.replace(/\D/g, '');
        if (digits.length === 11 && digits.charAt(0) === '1') digits = digits.slice(1);
        if (digits.length === 10) {
          input.value = '(' + digits.slice(0, 3) + ') ' + digits.slice(3, 6) + '-' + digits.slice(6);
        }
      }

      // Character counter for "About Yourself"
      var aboutInput = document.getElementById('about');
      function updateCounter() {
        aboutCounter.textContent = aboutInput.value.length + ' / ' + aboutInput.maxLength;
      }
      aboutInput.addEventListener('input', updateCounter);

      /* ------------------------------------------------------------------
         Submission
         ------------------------------------------------------------------ */
      function setLoading(loading) {
        isSubmitting = loading;
        submitBtn.disabled = loading;
        submitBtn.classList.toggle('is-loading', loading);
        submitBtn.setAttribute('aria-busy', loading ? 'true' : 'false');
        submitText.textContent = loading ? 'Submitting…' : 'Submit Application';
      }

      function showFormError(message) {
        errorText.innerHTML = '';
        errorText.appendChild(document.createTextNode(message + ' '));
        errorBox.classList.add('show');
      }

      function hideFormError() {
        errorBox.classList.remove('show');
        errorText.textContent = '';
      }

      // Build a clearly labelled payload so the Web3Forms email is easy to read
      function buildPayload() {
        var val = function (id) { return document.getElementById(id).value.trim(); };
        var smsConsent = document.getElementById('sms_consent').checked;
        return {
          access_key: form.elements.access_key.value,
          subject: form.elements.subject.value,
          from_name: form.elements.from_name.value,
          botcheck: form.elements.botcheck.checked,
          'First Name': val('first_name'),
          'Last Name': val('last_name'),
          'Phone Number': val('phone'),
          'Email Address': val('email'),
          'Contact Address': val('address'),
          'City': val('city'),
          'State': val('state'),
          'ZIP Code': val('zip'),
          'About Yourself': val('about'),
          'SMS Consent (Optional)': smsConsent ? 'Yes' : 'No',
          'Submitted At': new Date().toString(),
          'Submitted From': window.location.href
        };
      }

      form.addEventListener('submit', function (e) {
        e.preventDefault();
        if (isSubmitting) return; // ignore repeat clicks / Enter presses
        hideFormError();

        // Validate every field; focus the first invalid one
        var firstInvalid = null;
        fields.forEach(function (input) {
          if (!validateField(input) && !firstInvalid) firstInvalid = input;
        });
        if (firstInvalid) {
          showFormError('Please correct the highlighted fields and try again.');
          firstInvalid.focus();
          return;
        }

        setLoading(true);

        var controller = new AbortController();
        var timer = setTimeout(function () { controller.abort(); }, TIMEOUT_MS);

        fetch(ENDPOINT, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
          body: JSON.stringify(buildPayload()),
          signal: controller.signal
        })
          .then(function (response) {
            return response.json().then(function (json) {
              return { ok: response.ok, json: json };
            });
          })
          .then(function (result) {
            if (result.ok && result.json.success) {
              onSuccess();
            } else {
              showFormError((result.json && result.json.message) ||
                'We could not submit your application. Please try again.');
            }
          })
          .catch(function (err) {
            showFormError(err && err.name === 'AbortError'
              ? 'The request took too long. Please check your connection and try again, or call us at ' + PHONE_FALLBACK + '.'
              : 'We couldn\'t reach the server. Please check your connection and try again, or call us at ' + PHONE_FALLBACK + '.');
          })
          .then(function () {
            clearTimeout(timer);
            setLoading(false);
          });
      });

      function onSuccess() {
        form.reset();
        fields.forEach(function (input) { clearError(input, false); });
        updateCounter();
        form.style.display = 'none';
        document.querySelector('.da-req-note').style.display = 'none';
        document.querySelector('.da-lead').style.display = 'none';
        successBox.classList.add('show');
        successBox.focus();
        successBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
      }

      // "Submit another application" restores the form
      document.getElementById('newApplication').addEventListener('click', function () {
        successBox.classList.remove('show');
        form.style.display = '';
        document.querySelector('.da-req-note').style.display = '';
        document.querySelector('.da-lead').style.display = '';
        document.getElementById('first_name').focus();
      });
    })();
  </script>
</body>

</html>
