@extends('layouts.app')
@section('title','Login')
@section('content')
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card p-3">
      <h4>Login</h4>
      <div id="alert" class="alert d-none"></div>

      <form id="loginForm">
        <div class="mb-3">
          <label>Email</label>
          <input type="email" id="email" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Password</label>

       <div class="position-relative">
  <input type="password" id="password" class="form-control pe-5" required>
  <i class="bi bi-eye toggle-password"
     data-target="#password"
     style="position: absolute; top: 50%; right: 12px; transform: translateY(-50%); cursor: pointer;">
  </i>
</div>

        </div>

        <div class="mb-3">
          <label id="captchaQuestion">Loading captcha...</label>
          <div class="input-group">
            <input type="text" id="captchaAnswer" class="form-control" placeholder="Answer" required>
            <input type="hidden" id="captchaKey">
          </div>
        </div>

        <button class="btn btn-primary">Login</button>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
   document.querySelector(".toggle-password").addEventListener("click", function () {
  const input = document.querySelector(this.getAttribute("data-target"));

  if (input.type === "password") {
    input.type = "text";
    this.className = "bi bi-eye-slash toggle-password";
  } else {
    input.type = "password";
    this.className = "bi bi-eye toggle-password";
  }
});

document.addEventListener('DOMContentLoaded', function() {


  const alertBox = document.getElementById('alert');
  const showAlert = (msg,type='danger') => {
    alertBox.className = 'alert alert-'+type;
    alertBox.innerText = msg;
    alertBox.classList.remove('d-none');
  };

  // Fetch captcha
  axios.get(API_BASE+'/captcha').then(res=>{
    document.getElementById('captchaQuestion').innerText = res.data.question;
    document.getElementById('captchaKey').value = res.data.captcha_key;
  }).catch(()=>showAlert('Cannot load captcha'));

  document.getElementById('loginForm').addEventListener('submit', async function(e){
    e.preventDefault();
    const body = {
      email: document.getElementById('email').value,
      password: document.getElementById('password').value,
      captcha_key: document.getElementById('captchaKey').value,
      captcha_answer: document.getElementById('captchaAnswer').value
    };
    try {
      const res = await axios.post(API_BASE+'/login',body);
      const token = res.data.token;
      if(token) setApiToken(token);
      showAlert('Login successful','success');
      setTimeout(()=> window.location='/dashboard',600);
    } catch(err) {
      const msg = err.response?.data?.message || 'Login failed';
      showAlert(msg,'danger');
      try {
        const r = await axios.get(API_BASE+'/captcha');
        document.getElementById('captchaQuestion').innerText = r.data.question;
        document.getElementById('captchaKey').value = r.data.captcha_key;
      } catch{}
    }
  });
});
</script>
@endpush
