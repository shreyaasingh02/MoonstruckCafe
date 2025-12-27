<?php include 'includes/header.php'; ?>
<style>
  /* 🌙 MoonStruck Login Page Styling */
body {
  background: radial-gradient(circle at top, #2b1b10 0%, #121212 100%);
  font-family: 'Poppins', sans-serif;
  color: #f1f1f1;
  margin: 0;
  padding: 0;
}

.login-page {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 90vh;
}

.login-container {
  display: flex;
  justify-content: center;
  width: 100%;
  padding: 20px;
}

.login-card {
  background: rgba(255, 255, 255, 0.07);
  backdrop-filter: blur(12px);
  border-radius: 18px;
  padding: 40px 50px;
  width: 100%;
  max-width: 420px;
  box-shadow: 0 8px 30px rgba(0, 0, 0, 0.5);
  text-align: center;
  animation: fadeIn 1s ease-in-out;
}

.login-card h1 {
  font-family: 'Fredoka', sans-serif;
  font-size: 1.9rem;
  color: #ffce7a;
  margin-bottom: 10px;
}

.login-card p {
  color: #bfbfbf;
  margin-bottom: 25px;
  font-size: 1rem;
}

.form-group {
  text-align: left;
  margin-bottom: 18px;
}

.form-group label {
  font-weight: 500;
  display: block;
  margin-bottom: 5px;
  color: #e3e3e3;
}

.form-group input {
  width: 100%;
  padding: 12px;
  border-radius: 10px;
  border: none;
  background: rgba(255, 255, 255, 0.15);
  color: white;
  font-size: 1rem;
  outline: none;
}

.form-group input::placeholder {
  color: #cfcfcf;
}

.password-wrap {
  position: relative;
}

.show-pass {
  position: absolute;
  right: 10px;
  top: 8px;
  background: transparent;
  border: none;
  color: #ffce7a;
  cursor: pointer;
  font-size: 0.9rem;
}

.form-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  font-size: 0.9rem;
  color: #ccc;
  margin-top: 10px;
}

.remember input {
  accent-color: #ffce7a;
}

.forgot {
  color: #ffce7a;
  text-decoration: none;
  font-size: 0.9rem;
}

.forgot:hover {
  text-decoration: underline;
}

.btn-primary, .btn-secondary {
  border: none;
  padding: 12px 24px;
  border-radius: 10px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
}

.btn-primary {
  background: #ffce7a;
  color: #1c1c2e;
}

.btn-primary:hover {
  background: #ffd990;
}

.btn-secondary {
  background: #34345a;
  color: #ffce7a;
}

.btn-secondary:hover {
  background: #3d3d66;
}

.divider {
  margin: 25px 0;
  position: relative;
  text-align: center;
  color: #aaa;
  font-size: 0.9rem;
}

.divider span {
  background: rgba(28, 28, 46, 0.9);
  padding: 0 10px;
  position: relative;
  z-index: 2;
}

.divider::before {
  content: "";
  position: absolute;
  left: 0;
  top: 50%;
  width: 100%;
  height: 1px;
  background: rgba(255, 255, 255, 0.2);
  z-index: 1;
}

.socials {
  display: flex;
  justify-content: center;
  gap: 12px;
}

.social-btn {
  background: rgba(255, 255, 255, 0.1);
  border: none;
  color: #f1f1f1;
  border-radius: 10px;
  padding: 10px 18px;
  display: flex;
  align-items: center;
  gap: 8px;
  cursor: pointer;
  transition: all 0.3s ease;
}

.social-btn:hover {
  background: rgba(255, 255, 255, 0.2);
}

.social-btn img {
  width: 20px;
  height: 20px;
}

a {
  color: #ffce7a;
  text-decoration: none;
}

a:hover {
  text-decoration: underline;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(30px); }
  to { opacity: 1; transform: translateY(0); }
}

</style>


<main class="login-page" style="padding-top: 14vh;">  
  <section class="login-container" aria-labelledby="login-title">
    <div class="login-card">
      <h1 id="login-title" style="font-family: Fredoka; margin-bottom: 8px;">Sign in to MoonStruck</h1>
      <p style="margin-bottom: 18px; color: #555;">Welcome back! Enter your details to access your account.</p>

      <form id="loginForm" method="post" action="login_process.php" novalidate  autocomplete="off">
        <div class="form-group">
          <label for="email">Email</label>
          <input id="email" name="email" type="email" placeholder="you@example.com" required>
          <small class="error" id="emailError" aria-live="polite"></small>
        </div>

        <div class="form-group">
          <label for="password">Password</label>
          <div class="password-wrap">
            <input id="password" name="password" type="password" placeholder="Enter password" required>
            <button type="button" class="show-pass" id="togglePass" aria-label="Show password">Show</button>
          </div>
          <small class="error" id="passError" aria-live="polite"></small>
        </div>

        <div class="form-row" style="justify-content:space-between; align-items:center;">
          <label class="remember">
            <input type="checkbox" id="remember" /> Remember me
          </label>
          <a class="forgot" href="#">Forgot password?</a>
        </div>

        <div style="display:flex; gap:10px; justify-content:flex-end; margin-top:18px;">
          <button type="button" class="btn-secondary" onclick="location.href='index.php'">Back</button>
          <button type="submit" class="btn-primary">Login</button>
        </div>
      </form>
      <script>
  document.getElementById("togglePass").addEventListener("click", function() {
    const passwordField = document.getElementById("password");
    if (passwordField.type === "password") {
      passwordField.type = "text";
      this.textContent = "Hide";
    } else {
      passwordField.type = "password";
      this.textContent = "Show";
    }
  });
</script>


      <div class="divider"><span>or continue with</span></div>

      <div class="socials">
        <button class="social-btn"><img src="https://cdn-icons-png.flaticon.com/128/2991/2991148.png" alt="google"> Google</button>
        <button class="social-btn"><img src="https://cdn-icons-png.flaticon.com/128/733/733547.png" alt="facebook"> Facebook</button>
      </div>

      <p style="margin-top:14px; color:#666;">Don't have an account? <a href="signup.php">Create one</a></p>
    </div>
  </section>
</main>

<?php include 'includes/footer.php'; ?>
