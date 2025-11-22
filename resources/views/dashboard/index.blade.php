@extends('layouts.app')
@section('title','Dashboard')
@section('content')
<div class="row">
  <div class="col-md-12">
    <h3>Dashboard</h3>
    <div id="info" class="card p-3"></div>
    <div id="adminMenu" style="display:none">
      <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-danger">Manage Users (Admin)</a>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', async () => {
  const info = document.getElementById('info');

  try {
const res = await axios.get(API_BASE + '/user');
    const user = res.data.data ?? res.data; // depending on UserResource wrap
    info.innerHTML = `<p>Welcome, <strong>${user.name}</strong> (role: ${user.role})</p>`;
    if (user.role === 'admin') {
      document.getElementById('adminMenu').style.display = 'block';
    }
    // show logout link
//     document.getElementById('logout-link').style.display = 'inline';
//     document.getElementById('logout-link').addEventListener('click', async function(e){
//       e.preventDefault();
//       try {
// await axios.post(API_BASE + '/logout');
//       } catch{} // ignore
//       window.setApiToken(null);
//       window.location = '/login';
//     });
  } catch (err) {
    info.innerHTML = '<p class="text-danger">Unable to load user. Please login.</p>';
  }
  
});
</script>
@endpush
