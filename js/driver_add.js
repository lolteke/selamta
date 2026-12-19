(function () {
      'use strict';

      /* ------------------------------------------------------------------
         Configuration
         ------------------------------------------------------------------ */
      var ENDPOINT = 'https://api.web3forms.com/submit';
      var TIMEOUT_MS = 20000;
      var PHONE_FALLBACK = '+1 913 568 0962';
      //var MAX_FILE_MB = 5;                           // Web3Forms default uploader limit
      //var ALLOWED_EXT = ['pdf', 'jpg', 'jpeg', 'png'];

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
      var submitBtn = document.getElementById('ApplysubmitBtn');
      var submitText = document.getElementById('submitText');
      var errorBox = document.getElementById('formError');
      var errorText = document.getElementById('formErrorText');
      var successBox = document.getElementById('formSuccess');
      //var aboutCounter = document.getElementById('about_count');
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

      // Attachment rule: required, allowed type, size limit
      /*function fileRule(label) {
        return function (v, input) {
          var file = input.files && input.files[0];
          if (!file) return 'Please attach your ' + label + '.';
          var ext = file.name.split('.').pop().toLowerCase();
          if (ALLOWED_EXT.indexOf(ext) === -1) return 'Please upload a PDF, JPG or PNG file.';
          if (file.size > MAX_FILE_MB * 1024 * 1024) return 'File is too large. Maximum size is ' + MAX_FILE_MB + ' MB.';
          return '';
        };
      }*/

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
        make: function (v) {
          if (!v) return 'Please enter the vehicle make.';
          return v.length < 2 ? 'Vehicle make must be at least 2 characters.' : '';
        },
        model: function (v) {
          return v ? '' : 'Please enter the vehicle model.';
        },
        year: function (v) {
          if (!v) return 'Please enter the vehicle year.';
          var y = Number(v), max = new Date().getFullYear() + 1;
          if (!/^\d{4}$/.test(v) || y < 1990 || y > max) return 'Enter a valid 4-digit year between 1990 and ' + max + '.';
          return '';
        },
        seats: function (v) {
          if (!v) return 'Please enter the seat capacity.';
          var n = Number(v);
          if (!/^\d+$/.test(v) || n < 1 || n > 60) return 'Enter a whole number between 1 and 60.';
          return '';
        },
        //insurance_file: fileRule('proof of insurance'),
        //registration_file: fileRule('vehicle registration'),
        /*about: function (v) {
          if (!v) return 'Please tell us a little about yourself.';
          if (v.length < 20) return 'Please write at least 20 characters (' + v.length + '/20).';
          return '';
        }*/
        plate_number: function (v) {
          if (!v) return 'Please enter the vehicle plate number.';
          if (v.length < 2) return 'Vehicle plate number must be at least 2 characters.';
          return '';
        },
        insurance_provider: function (v) {
          if (!v) return 'Please enter your insurance provider company.';
          if (v.length < 2) return 'Insurance provider must be at least 2 characters.';
          return '';
        },
        registration_expiry: function (v) {
          if (!v) return 'Please select your registration expiration date.';
          if (isNaN(Date.parse(v))) return 'Please enter a valid expiration date.';
          return '';
        },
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
        var error = rule(value, input);
        if (error) { showError(input, error); return false; }
        clearError(input, true);
        return true;
      }

      var fields = Array.prototype.slice.call(form.querySelectorAll('input, select, textarea'))
        .filter(function (el) { return rules[el.name]; });

      /* ------------------------------------------------------------------
         Radio / checkbox groups (wheelchair, experience, availability)
         ------------------------------------------------------------------ */
      var groupMessages = {
        wheelchair: 'Please tell us if your vehicle has wheelchair access.',
        experience: 'Please select your driving experience.',
        availability: 'Please select at least one availability option.'
      };
      var groups = Array.prototype.slice.call(form.querySelectorAll('.da-group'));

      function groupInputs(group) {
        return group.querySelectorAll('input[name="' + group.getAttribute('data-group') + '"]');
      }

      function validateGroup(group) {
        var name = group.getAttribute('data-group');
        var msg = document.getElementById(name + '_err');
        var ok = group.querySelectorAll('input:checked').length > 0;
        group.classList.toggle('is-invalid', !ok);
        if (ok) {
          msg.textContent = '';
        } else {
          msg.innerHTML = '<i class="fas fa-exclamation-circle" aria-hidden="true"></i>';
          msg.appendChild(document.createTextNode(groupMessages[name]));
        }
        return ok;
      }

      groups.forEach(function (group) {
        Array.prototype.forEach.call(groupInputs(group), function (input) {
          input.addEventListener('change', function () { validateGroup(group); });
        });
      });

      /* ------------------------------------------------------------------
         Real-time validation: on blur first, then live while correcting
         ------------------------------------------------------------------ */
      fields.forEach(function (input) {
        var evt = (input.tagName === 'SELECT' || input.type === 'file') ? 'change' : 'blur';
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
      /*var aboutInput = document.getElementById('about');
      function updateCounter() {
        aboutCounter.textContent = aboutInput.value.length + ' / ' + aboutInput.maxLength;
      }
      aboutInput.addEventListener('input', updateCounter);*/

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

      // Build a clearly labelled multipart payload (needed for file attachments)
      // so the Web3Forms email is easy to read.
      function buildPayload() {
        var val = function (id) { return document.getElementById(id).value.trim(); };
        var checked = function (name) {
          return Array.prototype.map.call(form.querySelectorAll('input[name="' + name + '"]:checked'),
            function (el) { return el.value; });
        };
        var data = new FormData();
        var add = function (k, v) { data.append(k, v); };

        add('access_key', form.elements.access_key.value);
        add('subject', form.elements.subject.value);
        add('from_name', form.elements.from_name.value);
        add('botcheck', form.elements.botcheck.checked ? 'true' : '');

        add('First Name', val('first_name'));
        add('Last Name', val('last_name'));
        add('Phone Number', val('phone'));
        add('Email Address', val('email'));
        add('Contact Address', val('address'));
        add('City', val('city'));
        add('State', val('state'));
        add('ZIP Code', val('zip'));

        add('Vehicle Make', val('make'));
        add('Vehicle Model', val('model'));
        add('Vehicle Year', val('year'));
        add('Seat Capacity', val('seats'));
        add('Vehicle Plate Number', val('plate_number'));
        add('Wheelchair Access', checked('wheelchair')[0] || '');
        add('Driving Experience', checked('experience')[0] || '');
        add('Availability', checked('availability').join(', '));
        add('Insurance Provider Company', val('insurance_provider'));
        add('Registration Expiration Date', val('registration_expiry'));

        //add('About Yourself', val('about'));
        add('SMS Consent (Optional)', document.getElementById('sms_consent').checked ? 'Yes' : 'No');
        add('Submitted At', new Date().toString());
        add('Submitted From', window.location.href);

        // Attachments (Web3Forms Pro feature)
        /*var ins = document.getElementById('insurance_file').files[0];
        var reg = document.getElementById('registration_file').files[0];
        data.append('Insurance Document', ins, ins.name);
        data.append('Registration Document', reg, reg.name);*/
        return data;
      }

      form.addEventListener('submit', function (e) {
        e.preventDefault();
        if (isSubmitting) return; // ignore repeat clicks / Enter presses
        hideFormError();

        // Validate every field and group; focus the first invalid one (in page order)
        var invalid = [];
        fields.forEach(function (input) { if (!validateField(input)) invalid.push(input); });
        groups.forEach(function (group) {
          if (!validateGroup(group)) invalid.push(groupInputs(group)[0]);
        });
        if (invalid.length) {
          invalid.sort(function (a, b) {
            return a.compareDocumentPosition(b) & Node.DOCUMENT_POSITION_FOLLOWING ? -1 : 1;
          });
          showFormError('Please correct the highlighted fields and try again.');
          invalid[0].focus();
          return;
        }

        setLoading(true);

        var controller = new AbortController();
        var timer = setTimeout(function () { controller.abort(); }, TIMEOUT_MS);

        fetch(ENDPOINT, {
          method: 'POST',
          headers: { 'Accept': 'application/json' },   // no Content-Type: the browser sets the multipart boundary
          body: buildPayload(),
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
        groups.forEach(function (group) {
          group.classList.remove('is-invalid');
          document.getElementById(group.getAttribute('data-group') + '_err').textContent = '';
        });
        //updateCounter();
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