document.addEventListener('DOMContentLoaded', () => {

  const menuBtn = document.getElementById('menu-btn');
  const sidebar = document.getElementById('sidebar');
  if (menuBtn && sidebar) menuBtn.addEventListener('click', () => sidebar.classList.toggle('open'));

  const navBtn = document.getElementById('nav-toggle');
  const nav = document.getElementById('site-nav');
  if (navBtn && nav) navBtn.addEventListener('click', () => nav.classList.toggle('open'));

  document.querySelectorAll('[data-toggle-password]').forEach(btn => {
    btn.addEventListener('click', () => {
      const input = document.getElementById(btn.dataset.togglePassword);
      if (!input) return;
      const show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    });
  });

/////
 const dlg = document.getElementById('confirm-delete');
  if (dlg) {
    let currentRow = null;
    const form = dlg.querySelector('form');

    document.querySelectorAll('[data-delete-id]').forEach(btn => {
      btn.addEventListener('click', () => {
        currentRow = btn.closest('tr');
        dlg.querySelector('[name="id"]').value = btn.dataset.deleteId;
        dlg.querySelector('[data-name]').textContent = btn.dataset.deleteName || 'this record';
        dlg.showModal();
      });
    });

    dlg.querySelector('[data-close]').addEventListener('click', () => dlg.close());

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      const id = form.querySelector('[name="id"]').value;
      const url = form.getAttribute('action');

      const res = await fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `id=${encodeURIComponent(id)}`
      });

      const data = await res.json();
      dlg.close();

      if (data.ok && currentRow) {
        currentRow.remove();
      } else {
        alert(data.message || 'Could not delete.');
      }
    });
  }
  ///////////
  const gen = document.getElementById('generate-credentials');
  if (gen) {
    gen.addEventListener('click', () => {
      const f = document.getElementById('first_name').value.trim().toLowerCase().replace(/[^a-z]/g, '');
      const l = document.getElementById('last_name').value.trim().toLowerCase().replace(/[^a-z]/g, '');
      const user = document.getElementById('username');
      if (user && !user.readOnly) {
        user.value = ((f && l) ? f + '.' + l : (f || l || 'instructor')) + '@academy.com';
      }

      const chars = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKMNPQRSTUVWXYZ23456789';
      let pw = '';
      const buf = new Uint32Array(10);
      crypto.getRandomValues(buf);
      buf.forEach(n => pw += chars[n % chars.length]);
      const pwInput = document.getElementById('password');
      pwInput.value = pw;
      pwInput.type = 'text';
    });
  }
});