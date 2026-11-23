document.addEventListener('DOMContentLoaded', () => {
    const base = window.APP_BASE || '';
    const messageBox = document.getElementById('formMessage');

    function showMessage(message, type = 'danger') {
        if (!messageBox) return;
        messageBox.innerHTML = `<div class="alert alert-${type} py-2">${escapeHtml(message)}</div>`;
    }

    function escapeHtml(value) {
        return String(value).replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        }[char]));
    }

    async function submitForm(form, endpoint, successType = 'success') {
        form.addEventListener('submit', async event => {
            event.preventDefault();

            const button = form.querySelector('[type="submit"]');
            const original = button ? button.textContent : '';

            if (button) {
                button.disabled = true;
                button.textContent = 'Please wait…';
            }

            try {
                const response = await fetch(`${base}${endpoint}`, {
                    method: 'POST',
                    body: new FormData(form)
                });

                const data = await response.json();

                if (!response.ok || !data.success) {
                    throw new Error(data.message || 'Something went wrong.');
                }

                showMessage(data.message || 'Done!', successType);

                if (data.redirect) {
                    window.location.href = data.redirect;
                } else {
                    form.reset();
                }

            } catch (error) {
                showMessage(error.message);

            } finally {
                if (button) {
                    button.disabled = false;
                    button.textContent = original;
                }
            }
        });
    }

    const register = document.getElementById('registerForm');
    if (register) submitForm(register, '/api/auth/register.php');

    const login = document.getElementById('loginForm');
    if (login) submitForm(login, '/api/auth/login.php');

    const offer = document.getElementById('offerRideForm');
    if (offer) submitForm(offer, '/api/rides/create.php');

    const editRide = document.getElementById('editRideForm');
    if (editRide) submitForm(editRide, '/api/rides/update.php');

    const booking = document.getElementById('bookingForm');
    if (booking) submitForm(booking, '/api/bookings/create.php');

    const profile = document.getElementById('profileForm');
    if (profile) submitForm(profile, '/api/profile/update.php');

    const results = document.getElementById('rideResults');
    const searchForm = document.getElementById('rideSearchForm');

    async function loadRides(formData = new FormData()) {
        if (!results) return;

        results.innerHTML = '<div class="loading-state">Finding rides…</div>';

        const params = new URLSearchParams(formData);

        try {
            const response = await fetch(`${base}/api/rides/search.php?${params}`);
            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Could not load rides.');
            }

            if (!data.rides.length) {
                results.innerHTML = '<div class="empty-state"><div>🔎</div><h3>No matching rides found</h3><p>Try another route or date, or check again later.</p></div>';
                return;
            }

            results.innerHTML = data.rides.map(ride => `
                <article class="ride-row">
                    <div class="ride-date">
                        <strong>${new Date(ride.departure_time.replace(' ', 'T')).toLocaleDateString('en-IN', {day: '2-digit'})}</strong>
                        <span>${new Date(ride.departure_time.replace(' ', 'T')).toLocaleDateString('en-IN', {month: 'short'})}</span>
                    </div>

                    <div class="ride-route">
                        <strong>${escapeHtml(ride.source)} <span>→</span> ${escapeHtml(ride.destination)}${Number(ride.women_only) === 1 ? ' <span class="women-badge" title="Only female passengers can see and book this ride">♀ Women only</span>' : ''}</strong>
                        <small>${new Date(ride.departure_time.replace(' ', 'T')).toLocaleString('en-IN', {weekday: 'short', hour: 'numeric', minute: '2-digit'})} · ${escapeHtml(ride.driver_name)}${ride.driver_gender ? ' (' + escapeHtml(ride.driver_gender.charAt(0).toUpperCase() + ride.driver_gender.slice(1)) + ')' : ''}${Number(ride.driver_rating_count) > 0 ? ' · ★ ' + Number(ride.driver_rating).toFixed(1) + ' (' + Number(ride.driver_rating_count) + ')' : ' · New'} · ${escapeHtml(ride.vehicle)}</small>
                        <small>${Number(ride.available_seats)} seats available</small>
                    </div>

                    <div class="ride-price">
                        <strong>₹${Number(ride.fare).toFixed(0)}</strong>
                        <small>per seat</small>
                    </div>

                    <a class="btn btn-outline-primary btn-sm" href="${base}/ride-details.php?id=${Number(ride.ride_id)}">View ride</a>
                </article>
            `).join('');

        } catch (error) {
            results.innerHTML = `<div class="alert alert-danger">${escapeHtml(error.message)}</div>`;
        }
    }

    if (results) loadRides();

    if (searchForm) {
        searchForm.addEventListener('submit', event => {
            event.preventDefault();
            loadRides(new FormData(searchForm));
        });
    }

    document.querySelectorAll('[data-booking-action]').forEach(button => {
        button.addEventListener('click', () => {
            updateBooking(button.dataset.bookingId, button.dataset.bookingAction);
        });
    });

    document.querySelectorAll('[data-cancel-booking]').forEach(button => {
        button.addEventListener('click', () => {
            updateBooking(button.dataset.cancelBooking, 'cancel');
        });
    });

    document.querySelectorAll('[data-cancel-ride]').forEach(button => {
        button.addEventListener('click', () => {
            cancelRide(button.dataset.cancelRide);
        });
    });

    async function cancelRide(id) {
        if (!confirm('Cancel this ride? All pending and accepted booking requests will be cancelled too.')) {
            return;
        }

        const body = new FormData();
        body.append('ride_id', id);

        try {
            const response = await fetch(`${base}/api/rides/cancel.php`, {
                method: 'POST',
                body
            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Could not cancel the ride.');
            }

            window.location.href = data.redirect || window.location.href;

        } catch (error) {
            window.alert('Ride Error: ' + error.message);
        }
    }

    async function updateBooking(id, action) {
        if (!confirm(`Are you sure you want to ${action} this booking request?`)) {
            return;
        }

        const body = new FormData();
        body.append('booking_id', id);
        body.append('action', action);

        try {
            const response = await fetch(`${base}/api/bookings/update.php`, {
                method: 'POST',
                body
            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Could not update booking.');
            }

            if (messageBox) {
                showMessage(data.message, 'success');
            }

            window.location.href = data.redirect || window.location.href;

        } catch (error) {
            window.alert("Booking Error: " + error.message);
        }
    }
});