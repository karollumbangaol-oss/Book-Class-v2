// Menu akun: ubah password & logout (dipakai admin.php dan user.php)
async function accountApi(action, body) {
    const res = await fetch('api.php?r=auth&a=' + action, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'fetch' },
        body: JSON.stringify(body || {})
    });
    let data = {};
    try { data = await res.json(); } catch (e) {}
    if (!res.ok) throw new Error(data.error || 'Terjadi kesalahan server');
    return data;
}

function toggleAccountMenu(ev) {
    ev.stopPropagation();
    document.getElementById('account-menu').classList.toggle('hidden');
}
document.addEventListener('click', e => {
    const root = document.getElementById('account-root');
    if (root && !root.contains(e.target)) document.getElementById('account-menu').classList.add('hidden');
});

async function doLogout() {
    try { await accountApi('logout'); } catch (e) {}
    location.href = 'login.php';
}

function openPasswordModal() {
    document.getElementById('account-menu').classList.add('hidden');
    let m = document.getElementById('modal-password');
    if (!m) {
        m = document.createElement('div');
        m.id = 'modal-password';
        m.className = 'fixed inset-0 z-[70] flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm';
        m.innerHTML = `
          <div class="bg-white rounded-2xl w-full max-w-sm overflow-hidden border border-slate-200 shadow-2xl">
            <div class="px-5 py-3.5 border-b border-slate-200 flex items-center justify-between bg-slate-50">
              <h3 class="font-bold text-sm text-slate-900">Ubah Password</h3>
              <button type="button" onclick="closePasswordModal()" class="text-slate-400 hover:text-slate-700 p-1"><i class="fa-solid fa-xmark text-base"></i></button>
            </div>
            <form id="form-password" class="p-5 space-y-3 text-xs">
              <div><label class="block font-semibold text-slate-700 mb-1">Password Lama</label>
                <input type="password" id="pw-lama" required autocomplete="current-password" class="w-full border border-slate-300 bg-slate-50 px-3 py-2 rounded-xl focus:outline-none focus:border-blue-600 focus:bg-white"></div>
              <div><label class="block font-semibold text-slate-700 mb-1">Password Baru (min. 6 karakter)</label>
                <input type="password" id="pw-baru" required minlength="6" autocomplete="new-password" class="w-full border border-slate-300 bg-slate-50 px-3 py-2 rounded-xl focus:outline-none focus:border-blue-600 focus:bg-white"></div>
              <div><label class="block font-semibold text-slate-700 mb-1">Ulangi Password Baru</label>
                <input type="password" id="pw-ulang" required minlength="6" autocomplete="new-password" class="w-full border border-slate-300 bg-slate-50 px-3 py-2 rounded-xl focus:outline-none focus:border-blue-600 focus:bg-white"></div>
              <div id="pw-msg" class="hidden text-[11px] font-semibold rounded-lg px-3 py-2"></div>
              <div class="pt-3 flex justify-end gap-2 border-t border-slate-100">
                <button type="button" onclick="closePasswordModal()" class="px-3.5 py-2 rounded-xl text-slate-600 hover:bg-slate-100">Tutup</button>
                <button type="submit" class="px-5 py-2 rounded-xl font-bold text-white bg-gradient-to-r from-blue-600 to-sky-500 hover:brightness-110 shadow">Simpan</button>
              </div>
            </form>
          </div>`;
        document.body.appendChild(m);
        document.getElementById('form-password').addEventListener('submit', submitPassword);
    }
    document.getElementById('form-password').reset();
    document.getElementById('pw-msg').classList.add('hidden');
    m.classList.remove('hidden');
}
function closePasswordModal() { document.getElementById('modal-password').classList.add('hidden'); }

async function submitPassword(e) {
    e.preventDefault();
    const msg = document.getElementById('pw-msg');
    const show = (text, ok) => {
        msg.textContent = text;
        msg.className = 'text-[11px] font-semibold rounded-lg px-3 py-2 ' + (ok ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700');
    };
    const baru = document.getElementById('pw-baru').value;
    if (baru !== document.getElementById('pw-ulang').value) return show('Konfirmasi password tidak sama.', false);
    try {
        await accountApi('password', { lama: document.getElementById('pw-lama').value, baru });
        show('Password berhasil diubah.', true);
        document.getElementById('form-password').reset();
        setTimeout(closePasswordModal, 1200);
    } catch (err) { show(err.message, false); }
}
