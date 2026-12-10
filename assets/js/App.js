(function () {
  const params = new URLSearchParams(location.search);
  const page = document.body.dataset.page;
  const peso = n => '₱' + Number(n).toLocaleString('en-US');
  const esc = s => String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
  const plural = (n, w) => n + ' ' + w + (n === 1 ? '' : 's');
  const getJSON = async url => {
    const res = await fetch(url);
    const data = await res.json().catch(() => ({ error: 'Server error. Please try again.' }));
    return { ok: res.ok, data };
  };

  if (page === 'home') {
    const form = document.getElementById('searchForm');
    const today = new Date().toISOString().slice(0, 10);
    form.elements.in.min = today;
    form.elements.out.min = today;
    ['in', 'out', 'guests'].forEach(k => { if (params.get(k)) form.elements[k].value = params.get(k); });

    const inV = params.get('in') || '', outV = params.get('out') || '', guests = params.get('guests') || '2';
    const msg = document.getElementById('message'), box = document.getElementById('results');
    const q = (inV || outV) ? `?in=${encodeURIComponent(inV)}&out=${encodeURIComponent(outV)}&guests=${encodeURIComponent(guests)}` : '';

    getJSON('api/availability.php' + q).then(({ ok, data }) => {
      if (!ok) { msg.className = 'err'; msg.textContent = data.error; return; }
      const n = data.nights, list = data.rooms;
      if (n) document.getElementById('roomsTitle').textContent = plural(list.length, 'room') + ' available for ' + plural(n, 'night');
      box.innerHTML = list.length ? list.map(r => `
        <article class="room tone-${esc(r.tone)}">
          <div class="room-photo" style="background-image:url(assets/img/room-${r.id}.jpg), var(--tone)">
            <span class="room-no">Room ${esc(r.number)}</span>
          </div>
          <div class="room-info">
            <h3>${esc(r.type)}</h3>
            <p class="muted">${r.size} m² · Sleeps up to ${r.capacity}</p>
            <ul class="tags">${r.tags.map(t => `<li>${esc(t)}</li>`).join('')}</ul>
          </div>
          <div class="room-book">
            <div class="price">${peso(r.price)}<span> / night</span></div>
            ${n ? `<p class="muted">${peso(r.price * n)} for ${plural(n, 'night')}</p>
                   <a class="btn" href="booking.php?room=${r.id}&in=${encodeURIComponent(inV)}&out=${encodeURIComponent(outV)}&guests=${encodeURIComponent(guests)}">Book this room</a>`
                : `<a class="btn ghost" href="#searchForm">Select dates</a>`}
          </div>
        </article>`).join('') : '<p>No rooms are free for those dates and guest count. Try different dates.</p>';
    }).catch(() => { msg.className = 'err'; msg.textContent = 'Could not load rooms. Check that the server is running.'; });
  }

  if (page === 'booking') {
    const roomId = params.get('room'), inV = params.get('in') || '', outV = params.get('out') || '', guests = params.get('guests') || '2';
    const summary = document.getElementById('summary'), form = document.getElementById('bookingForm');
    const err = document.getElementById('formError');
    document.getElementById('backLink').href = `index.php?in=${encodeURIComponent(inV)}&out=${encodeURIComponent(outV)}&guests=${encodeURIComponent(guests)}#rooms`;
    form.hidden = true;

    getJSON(`api/availability.php?room=${encodeURIComponent(roomId)}&in=${encodeURIComponent(inV)}&out=${encodeURIComponent(outV)}&guests=${encodeURIComponent(guests)}`)
      .then(({ ok, data }) => {
        const room = ok && data.rooms[0];
        if (!room) {
          summary.innerHTML = '<p>That room is not available for those dates. <a href="index.php">Start a new search</a>.</p>';
          return;
        }
        form.hidden = false;
        summary.innerHTML = `
          <h3>${esc(room.type)} · Room ${esc(room.number)}</h3>
          <p>${esc(inV)} to ${esc(outV)} (${plural(data.nights, 'night')}), ${plural(parseInt(guests, 10), 'guest')}</p>
          <p class="total">Total ${peso(room.price * data.nights)} <span class="muted">· pay at the front desk</span></p>`;
      });

    form.addEventListener('submit', async e => {
      e.preventDefault();
      err.hidden = true;
      const btn = form.querySelector('button'); btn.disabled = true;
      const res = await fetch('api/create_booking.php', {
        method: 'POST', headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ room: roomId, in: inV, out: outV, guests, guest: form.guest.value, email: form.email.value, phone: form.phone.value })
      });
      const data = await res.json().catch(() => ({ error: 'Server error. Please try again.' }));
      if (res.ok && data.ok) { location.href = 'confirmation.php'; return; }
      err.hidden = false; err.textContent = data.error; btn.disabled = false;
    });
  }
})();
