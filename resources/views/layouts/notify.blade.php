{{-- Notifikasi pop-up + suara (tanpa file audio, dibuat dengan Web Audio) --}}
<div id="notif-box" class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index:2000" aria-live="polite"></div>
<script>
(() => {
  let ctx;
  function ding() {
    ctx = ctx || new (window.AudioContext || window.webkitAudioContext)();
    const play = () => [880, 1320].forEach((f, i) => {
      const o = ctx.createOscillator(), g = ctx.createGain(), t = ctx.currentTime + i * 0.15;
      o.frequency.value = f;
      g.gain.setValueAtTime(0.25, t);
      g.gain.exponentialRampToValueAtTime(0.001, t + 0.4);
      o.connect(g).connect(ctx.destination);
      o.start(t);
      o.stop(t + 0.4);
    });
    if (ctx.state === 'running') return play();
    // Browser menahan suara sebelum ada klik: bunyikan saat klik pertama
    ctx.resume().then(play);
    document.addEventListener('click', () => ctx.resume(), { once: true });
  }
  function toast(text, type = 'success') {
    const el = document.createElement('div');
    el.className = `toast show text-bg-${type} border-0 mb-2`;
    el.innerHTML = '<div class="d-flex"><div class="toast-body"></div><button type="button" class="btn-close btn-close-white me-2 m-auto" aria-label="Tutup"></button></div>';
    el.querySelector('.toast-body').textContent = text;
    el.querySelector('button').onclick = () => el.remove();
    document.getElementById('notif-box').append(el);
    setTimeout(() => el.remove(), 7000);
    ding();
  }
  const flash = @json(session('success') ?? session('error') ?? ($errors->any() ? $errors->first() : null));
  if (flash) toast(flash, @json(session('success') ? 'success' : 'danger'));

  @auth
  const key = 'pesanan-{{ auth()->id() }}', admin = @json(auth()->user()->isAdmin());
  async function check() {
    try {
      const res = await fetch(@json(route('orders.feed')), { headers: { Accept: 'application/json' } });
      if (!res.ok) return;
      const list = await res.json(), old = JSON.parse(localStorage.getItem(key));
      if (old) list.forEach(o => {
        if (admin && !(o.id in old) && o.id > Math.max(0, ...Object.keys(old))) toast(`Pesanan baru #${o.id}: ${o.name}`, 'primary');
        else if (!admin && o.id in old && old[o.id] !== o.status) toast(`Pesanan #${o.id} (${o.name}) sekarang: ${o.status}`, 'primary');
      });
      localStorage.setItem(key, JSON.stringify(Object.fromEntries(list.map(o => [o.id, o.status]))));
    } catch (e) {}
  }
  check();
  setInterval(check, 5000);
  @endauth
})();
</script>
