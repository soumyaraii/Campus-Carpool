/* CampusCarpool: submit a star rating, and the driver's "Mark completed" button. */
(function () {
  function base() { return window.APP_BASE || ''; }

  function post(path, data) {
    return fetch(base() + path, { method: 'POST', body: data }).then(function (res) {
      return res.json().catch(function () {
        return { success: false, message: 'Something went wrong. Please try again.' };   // e.g. a PHP error page instead of JSON
      }).then(function (body) { return { ok: res.ok, body: body }; });
    });
  }

  function go(url) { window.location.href = url; }

  // ---------- star rating forms (one per person you can rate) ----------
  document.querySelectorAll('.rating-form').forEach(function (form) {
    var msg = form.querySelector('.rating-msg'), button = form.querySelector('button[type="submit"]');

    form.addEventListener('submit', function (event) {
      event.preventDefault();
      msg.textContent = '';

      var picked = form.querySelector('input[name="stars"]:checked');
      if (!picked) { msg.textContent = 'Please choose 1 to 5 stars first.'; return; }

      var who = form.dataset.who || 'this person';
      var label = picked.value + ' star' + (picked.value === '1' ? '' : 's');
      if (!window.confirm('Submit ' + label + ' for ' + who + '? Ratings are final and cannot be changed.')) return;

      var body = new FormData();
      body.append('booking_id', form.dataset.booking);
      body.append('stars', picked.value);
      button.disabled = true;

      post('/api/ratings/create.php', body).then(function (result) {
        if (!result.ok || !result.body.success) throw new Error(result.body.message || 'Could not save your rating.');
        go(result.body.redirect || window.location.href);
      }).catch(function (error) {
        msg.textContent = error.message;
        button.disabled = false;
      });
    });
  });

  // ---------- driver: "Mark completed" ----------
  document.querySelectorAll('[data-complete-ride]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      if (!window.confirm('Mark this ride as completed? Passengers will be able to rate you straight away.')) return;

      var body = new FormData();
      body.append('ride_id', btn.dataset.completeRide);
      btn.disabled = true;

      post('/api/rides/complete.php', body).then(function (result) {
        if (!result.ok || !result.body.success) throw new Error(result.body.message || 'Could not update the ride.');
        go(result.body.redirect || window.location.href);
      }).catch(function (error) {
        window.alert('Ride Error: ' + error.message);
        btn.disabled = false;
      });
    });
  });
})();