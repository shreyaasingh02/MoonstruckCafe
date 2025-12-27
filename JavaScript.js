// Toggle show/hide password
    const toggle = document.getElementById('togglePass');
    const pass = document.getElementById('password');
    toggle.addEventListener('click', () => {
      if (pass.type === 'password') { pass.type = 'text'; toggle.textContent = 'Hide'; }
      else { pass.type = 'password'; toggle.textContent = 'Show'; }
    });

    // Basic client-side validation (demo)
    const form = document.getElementById('loginForm');
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      let ok = true;
      const email = document.getElementById('email');
      const password = document.getElementById('password');
      const emailError = document.getElementById('emailError');
      const passError = document.getElementById('passError');
      emailError.textContent = '';
      passError.textContent = '';

      if (!email.value || !/.+@.+\..+/.test(email.value)) {
        emailError.textContent = 'Please enter a valid email address.';
        ok = false;
      }
      if (!password.value || password.value.length < 6) {
        passError.textContent = 'Password must be at least 6 characters.';
        ok = false;
      }

      if (!ok) return;

      // replace this with actual login request
      alert('Form valid — submit to server here');
      // example: fetch('/api/login', { method:'POST', body: JSON.stringify({email: email.value, password: password.value}) })
    });