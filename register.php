<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Registration</title>
  <style>
    *{box-sizing:border-box;margin:0;padding:0;font-family:Arial, sans-serif}
    body{background:#fafafa;color:#222;line-height:1.4}
    nav{
      width:100%;background:goldenrod;color:#fff;padding:14px 20px;display:flex;align-items:center;justify-content:space-between;
    }
    .logo{font-weight:700;font-size:20px}
    nav ul{list-style:none;display:flex;gap:18px}
    nav a{color:#fff;text-decoration:none;font-size:15px}
    .container{max-width:600px;margin:36px auto;background:#fff;padding:24px;border-radius:8px;box-shadow:0 6px 18px rgba(0,0,0,0.05)}
    h2{margin-bottom:12px}
    label{display:block;margin-top:12px;font-weight:600}
    input[type="text"],
    input[type="email"],
    input[type="password"]{
      width:100%;padding:10px;border:1px solid #ccc;border-radius:6px;margin-top:6px;font-size:15px;
    }
    .row{margin-bottom:4px}
    .error-msg{color:#b00020;font-size:13px;margin-top:6px;min-height:18px}
    .success{
      background:#dff0d8;color:#2d662d;padding:12px;border-left:5px solid #2ecc71;border-radius:6px;margin-bottom:12px;display:none;
    }
    button{
      margin-top:18px;width:100%;padding:12px;border-radius:6px;border:0;background:#333;color:#fff;font-size:16px;cursor:pointer
    }
    button:hover{opacity:0.95}
    footer{text-align:center;margin-top:20px;padding:12px;color:#666;font-size:14px}
    /* small screens */
    @media (max-width:480px){.container{margin:18px;padding:16px}}
  </style>
</head>
<body>

  <nav>
    <div class="logo">Fitly Collection</div>
    <ul>
      <li><a href="index.html">Home</a></li>
      <li><a href="about.html">About</a></li>
      <li><a href="contact.html">Contact</a></li>
      <li><a href="register.html">Register</a></li>
    </ul>
  </nav>

  <main class="container">
    <div id="successMsg" class="success">✔ Registered successfully! Redirecting to Home page...</div>

    <h2>Create an account</h2>

   
    <form id="regForm" novalidate>

      <div class="row">
        <label for="fullname">Full Name</label>
        <input id="fullname" name="fullname" type="text" autocomplete="name" />
        <div id="err_fullname" class="error-msg" aria-live="polite"></div>
      </div>

      <div class="row">
        <label for="email">Email</label>
        <input id="email" name="email" type="email" autocomplete="email" />
        <div id="err_email" class="error-msg" aria-live="polite"></div>
      </div>

      <div class="row">
        <label for="username">Username</label>
        <input id="username" name="username" type="text" autocomplete="username" />
        <div id="err_username" class="error-msg" aria-live="polite"></div>
      </div>

      <div class="row">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" autocomplete="new-password" />
        <div id="err_password" class="error-msg" aria-live="polite"></div>
      </div>

      <div class="row">
        <label for="confirm_password">Confirm Password</label>
        <input id="confirm_password" name="confirm_password" type="password" autocomplete="new-password" />
        <div id="err_confirm_password" class="error-msg" aria-live="polite"></div>
      </div>

      <div class="row" style="margin-top:10px;">
        <label style="font-weight:500">
          <input id="terms" type="checkbox" /> I agree to the Terms &amp; Conditions
        </label>
        <div id="err_terms" class="error-msg" aria-live="polite"></div>
      </div>

      <button type="submit">Register</button>
    </form>
  </main>

  <footer>@COPYRIGHT RESERVED, Woldia University – 2018 E.C.</footer>

  <script>
    (function(){
  
      const form = document.getElementById('regForm');
      const successMsg = document.getElementById('successMsg');

      const fields = {
        fullname: document.getElementById('fullname'),
        email: document.getElementById('email'),
        username: document.getElementById('username'),
        password: document.getElementById('password'),
        confirm_password: document.getElementById('confirm_password'),
        terms: document.getElementById('terms')
      };

      const errs = {
        fullname: document.getElementById('err_fullname'),
        email: document.getElementById('err_email'),
        username: document.getElementById('err_username'),
        password: document.getElementById('err_password'),
        confirm_password: document.getElementById('err_confirm_password'),
        terms: document.getElementById('err_terms')
      };

     
      function isEmail(value){
       
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
      }
      function clearErrors(){ Object.values(errs).forEach(x => x.textContent = ''); }

    
      function validateField(name){
        const v = fields[name].value.trim();
        switch(name){
          case 'fullname':
            if(v.length === 0) return 'Full name is required.';
            if(v.length < 2) return 'Enter your full name.';
            return '';
          case 'email':
            if(v.length === 0) return 'Email is required.';
            if(!isEmail(v)) return 'Enter a valid email address.';
            return '';
          case 'username':
            if(v.length === 0) return 'Username is required.';
            if(!/^[A-Za-z0-9._-]{3,20}$/.test(v)) return '3–20 chars: letters, numbers, . _ - allowed.';
            return '';
          case 'password':
            if(v.length === 0) return 'Password is required.';
            if(v.length < 6) return 'Password must be at least 6 characters.';
            return '';
          case 'confirm_password':
            const pass = fields.password.value;
            if(v.length === 0) return 'Please confirm your password.';
            if(v !== pass) return 'Passwords do not match.';
            return '';
          case 'terms':
            if(!fields.terms.checked) return 'You must accept the terms.';
            return '';
        }
        return '';
      }

     
      Object.keys(fields).forEach(name => {
        if(name === 'terms') return; 
        fields[name].addEventListener('blur', () => {
          errs[name].textContent = validateField(name);
        });
      
        fields[name].addEventListener('input', () => {
          errs[name].textContent = '';
        });
      });

      fields.terms.addEventListener('change', () => { errs.terms.textContent = ''; });

      form.addEventListener('submit', function(e){
        e.preventDefault();
        clearErrors();

        const order = ['fullname','email','username','password','confirm_password','terms'];
        let firstInvalid = null;
        for(const name of order){
          const message = validateField(name);
          if(message){
            errs[name].textContent = message;
            if(!firstInvalid){
              firstInvalid = (name === 'terms') ? fields.terms : fields[name];
            }
          }
        }

        if(firstInvalid){
         
          firstInvalid.focus();
          if(firstInvalid.tagName === 'INPUT') firstInvalid.scrollIntoView({behavior:'smooth',block:'center'});
          return;
        }

      
        successMsg.style.display = 'block';

    
        try {
          const users = JSON.parse(localStorage.getItem('fc_users') || '[]');
          users.push({
            fullname: fields.fullname.value.trim(),
            email: fields.email.value.trim(),
            username: fields.username.value.trim(),
            
            password: fields.password.value
          });
          localStorage.setItem('fc_users', JSON.stringify(users));
        } catch(err) {
      
          console.warn('localStorage error', err);
        }

      
        setTimeout(()=> { window.location.href = 'index.html'; }, 2000);
      });
    })();
  </script>
</body>
</html>
