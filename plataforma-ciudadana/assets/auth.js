function switchTab(tab) {
  const loginBtn  = document.getElementById('tabLoginBtn');
  const regBtn    = document.getElementById('tabRegisterBtn');
  const loginPane = document.getElementById('loginPane');
  const regPane   = document.getElementById('registerPane');

  if (tab === 'login') {
    loginBtn.classList.add('active');  regBtn.classList.remove('active');
    loginPane.classList.add('active'); regPane.classList.remove('active');
  } else {
    regBtn.classList.add('active');    loginBtn.classList.remove('active');
    regPane.classList.add('active');   loginPane.classList.remove('active');
  }
}

function togglePw(id, btn) {
  const input = document.getElementById(id);
  const icon  = btn.querySelector('i');
  if (input.type === 'password') {
    input.type = 'text';
    icon.classList.replace('bi-eye', 'bi-eye-slash');
  } else {
    input.type = 'password';
    icon.classList.replace('bi-eye-slash', 'bi-eye');
  }
}
