@extends('layouts.app')
@section('title','Register')
@section('content')
<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card p-3">
      <h4>Register</h4>
      <div id="alert" class="alert d-none"></div>

      <form id="registerForm">
        <div class="mb-3">
          <label>Name</label>
          <input type="text" id="name" class="form-control" required>
        </div>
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
          <label>Confirm Password</label>
           <div class="position-relative">
  <input type="password" id="password_confirmation" class="form-control pe-5" required>
  <i class="bi bi-eye toggle-password"
data-target="#password_confirmation"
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

        <button class="btn btn-primary">Register</button>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  document.querySelectorAll(".toggle-password").forEach(icon => {
  icon.addEventListener("click", function () {
    const target = document.querySelector(this.getAttribute("data-target"));

    if (target.type === "password") {
      target.type = "text";
      this.classList.replace("bi-eye", "bi-eye-slash");
    } else {
      target.type = "password";
      this.classList.replace("bi-eye-slash", "bi-eye");
    }
  });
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

  document.getElementById('registerForm').addEventListener('submit', async function(e){
    e.preventDefault();
    const body = {
      name: document.getElementById('name').value,
      email: document.getElementById('email').value,
      password: document.getElementById('password').value,
      password_confirmation: document.getElementById('password_confirmation').value,
      captcha_key: document.getElementById('captchaKey').value,
      captcha_answer: document.getElementById('captchaAnswer').value
    };
    try {
      const res = await axios.post(API_BASE+'/register',body);
      const token = res.data.token;
      if(token) setApiToken(token);
      showAlert('Registered successfully','success');
      setTimeout(()=> window.location='/dashboard',600);
    } catch(err) {
      const msg = err.response?.data?.message || 'Register failed';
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
