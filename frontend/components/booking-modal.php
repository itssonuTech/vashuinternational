<!-- Booking Modal Popup for Vashu International Hotel -->
<div id="bookingModal" class="modal fade vashu-booking-modal-overlay" tabindex="-1" role="dialog" aria-labelledby="bookingModalLabel" aria-hidden="true" style="z-index: 999999;">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 600px;">
        <div class="modal-content" style="border: 2px solid #E5B94C; border-radius: 14px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.6);">
            <!-- Modal Header -->
            <div class="modal-header" style="background: #161616; color: #fff; border-bottom: 1px solid rgba(229, 185, 76, 0.3); padding: 18px 24px; display: flex; align-items: center; justify-content: space-between;">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <img src="<?= defined('SITE') ? SITE : '/' ?>assets/images/logo/vashu-logo.png" alt="Vashu International Hotel" class="vashu-modal-logo-img" style="height: 48px; width: auto; object-fit: contain;">
                    <div>
                        <h4 class="modal-title" id="bookingModalLabel" style="color: #FFFFFF; margin: 0; font-family: 'Playfair Display', Georgia, serif; font-size: 21px; font-weight: 700;">Book Your Stay</h4>
                        <small style="color: #E5B94C; font-size: 12px; letter-spacing: 0.5px;">Vashu International Hotel · Nawada, Bihar</small>
                    </div>
                </div>
                <!-- Close Button (×) -->
                <button type="button" class="close vashu-modal-close-trigger" aria-label="Close" style="color: #D4D4D4; opacity: 0.85; font-size: 32px; line-height: 1; background: none; border: none; cursor: pointer; padding: 4px 8px; transition: color 0.2s ease, transform 0.2s ease;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body" style="padding: 24px; background: #1A1A1A;">
                <div id="bookingAlert" style="display: none; padding: 12px; margin-bottom: 16px; border-radius: 6px;"></div>

                <form id="vashuBookingForm">
                    <div class="row">
                        <div class="col-md-6 form-group mb-3">
                            <label style="font-weight: 600; color: #E0E0E0; font-size: 13px;">Full Name *</label>
                            <input type="text" name="full_name" class="form-control" placeholder="Enter full name" required style="border-radius: 6px; padding: 10px;">
                        </div>
                        <div class="col-md-6 form-group mb-3">
                            <label style="font-weight: 600; color: #E0E0E0; font-size: 13px;">Phone Number *</label>
                            <input type="tel" name="phone" class="form-control" placeholder="Enter 10-digit mobile" required style="border-radius: 6px; padding: 10px;">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group mb-3">
                            <label style="font-weight: 600; color: #E0E0E0; font-size: 13px;">Email Address *</label>
                            <input type="email" name="email" class="form-control" placeholder="Enter email" required style="border-radius: 6px; padding: 10px;">
                        </div>
                        <div class="col-md-6 form-group mb-3">
                            <label style="font-weight: 600; color: #E0E0E0; font-size: 13px;">Room Type *</label>
                            <select name="room_type" id="modalRoomType" class="form-control" style="border-radius: 6px; padding: 10px; height: auto;">
                                <option value="Standard Deluxe Room">Standard Deluxe Room (₹2,499 / Night)</option>
                                <option value="Super Deluxe Room">Super Deluxe Room (₹3,199 / Night)</option>
                                <option value="Executive King Room">Executive King Room (₹3,899 / Night)</option>
                                <option value="Luxury Family Suite">Luxury Family Suite (₹4,799 / Night)</option>
                                <option value="Royal Club Suite">Royal Club Suite (₹5,999 / Night)</option>
                                <option value="Presidential Suite">Presidential Suite (₹8,999 / Night)</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group mb-3">
                            <label style="font-weight: 600; color: #E0E0E0; font-size: 13px;">Check-In Date *</label>
                            <input type="date" name="checkin_date" class="form-control" required style="border-radius: 6px; padding: 10px;">
                        </div>
                        <div class="col-md-6 form-group mb-3">
                            <label style="font-weight: 600; color: #E0E0E0; font-size: 13px;">Check-Out Date *</label>
                            <input type="date" name="checkout_date" class="form-control" required style="border-radius: 6px; padding: 10px;">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group mb-3">
                            <label style="font-weight: 600; color: #E0E0E0; font-size: 13px;">Number of Guests *</label>
                            <input type="number" name="guests" min="1" max="10" value="2" class="form-control" required style="border-radius: 6px; padding: 10px;">
                        </div>
                        <div class="col-md-6 form-group mb-3">
                            <label style="font-weight: 600; color: #E0E0E0; font-size: 13px;">Special Requests</label>
                            <input type="text" name="notes" class="form-control" placeholder="Any special instructions" style="border-radius: 6px; padding: 10px;">
                        </div>
                    </div>

                    <div style="background: rgba(37, 211, 102, 0.12); border-left: 4px solid #25D366; padding: 10px 14px; border-radius: 4px; margin-bottom: 18px; font-size: 12.5px; color: #D4D4D4;">
                        <i class="fab fa-whatsapp" style="color: #25D366; font-size: 14px; margin-right: 4px;"></i>
                        Details are emailed instantly to <strong>Vashuinternational97@gmail.com</strong> and forwarded to WhatsApp for rapid confirmation.
                    </div>

                    <!-- Modal Footer with Cancel & Submit -->
                    <div class="modal-footer" style="padding: 14px 0 0; border-top: 1px solid rgba(229, 185, 76, 0.2); display: flex; justify-content: space-between; align-items: center;">
                        <button type="button" class="btn btn-secondary vashu-modal-close-trigger" style="background: #2A2A2A; border: 1px solid rgba(255,255,255,0.2); color: #E0E0E0; font-weight: 600; border-radius: 6px; padding: 10px 22px;">Cancel</button>
                        <button type="submit" id="btnSubmitBooking" class="btn btn-primary" style="background: linear-gradient(135deg, #E5B94C 0%, #C9972E 100%); border: none; color: #0D0D0D; font-weight: 700; border-radius: 6px; padding: 10px 26px;">
                            Confirm & WhatsApp Booking
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    // Helper to safely clear #booking hash from the URL
    function clearBookingHash() {
        if (window.location.hash === '#booking' || window.location.hash === '#book') {
            if (window.history && window.history.replaceState) {
                window.history.replaceState(null, null, window.location.pathname + window.location.search);
            } else {
                window.location.hash = '';
            }
        }
    }

    // Comprehensive modal open function
    function openBookingModal(roomName) {
        var modalEl = document.getElementById('bookingModal');
        if (!modalEl) return;

        // Set room in dropdown if passed
        if (roomName) {
            var roomSelect = document.getElementById('modalRoomType');
            if (roomSelect) {
                var found = false;
                for (var i = 0; i < roomSelect.options.length; i++) {
                    var optVal = roomSelect.options[i].value.toLowerCase();
                    var searchVal = roomName.toLowerCase();
                    if (optVal.indexOf(searchVal) !== -1 || searchVal.indexOf(optVal) !== -1) {
                        roomSelect.selectedIndex = i;
                        found = true;
                        break;
                    }
                }
                if (!found) {
                    roomSelect.add(new Option(roomName, roomName, true, true));
                }
            }
        }

        // Trigger opening via jQuery/Bootstrap if present, with rock-solid fallback
        if (window.jQuery && typeof jQuery.fn.modal === 'function') {
            jQuery('#bookingModal').modal('show');
        } else {
            modalEl.style.display = 'block';
            modalEl.classList.add('show');
            modalEl.setAttribute('aria-hidden', 'false');
            document.body.classList.add('modal-open');
            var existingBackdrop = document.querySelector('.vashu-custom-modal-backdrop');
            if (!existingBackdrop) {
                var backdrop = document.createElement('div');
                backdrop.className = 'modal-backdrop fade show vashu-custom-modal-backdrop';
                document.body.appendChild(backdrop);
            }
        }
    }

    // Comprehensive modal close function
    function closeBookingModal() {
        var modalEl = document.getElementById('bookingModal');
        if (!modalEl) return;

        clearBookingHash();

        if (window.jQuery && typeof jQuery.fn.modal === 'function') {
            jQuery('#bookingModal').modal('hide');
        }

        // Ensure display: none and removal of classes
        modalEl.style.display = 'none';
        modalEl.classList.remove('show');
        modalEl.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('modal-open');

        // Remove any lingering backdrops
        var backdrops = document.querySelectorAll('.modal-backdrop, .vashu-custom-modal-backdrop');
        backdrops.forEach(function(b) {
            b.remove();
        });
    }

    // Expose close function globally
    window.vashuCloseBookingModal = closeBookingModal;
    window.vashuOpenBookingModal = openBookingModal;

    document.addEventListener('DOMContentLoaded', function() {
        var modalEl = document.getElementById('bookingModal');
        var bookingForm = document.getElementById('vashuBookingForm');

        // 1. Delegated click handler for opening modal
        document.body.addEventListener('click', function(e) {
            var trigger = e.target.closest('a, button');
            if (!trigger) return;

            // Check if this is a close trigger
            if (trigger.classList.contains('vashu-modal-close-trigger') || trigger.hasAttribute('data-dismiss')) {
                e.preventDefault();
                closeBookingModal();
                return;
            }

            var text = (trigger.textContent || '').trim().toLowerCase();
            var href = (trigger.getAttribute('href') || '').trim();
            var dataTarget = (trigger.getAttribute('data-target') || '').trim();
            var roomAttr = trigger.getAttribute('data-room-name');

            if (
                text === 'book now' ||
                text === 'book your stay' ||
                text === 'book online' ||
                trigger.classList.contains('btn-book-now') ||
                trigger.classList.contains('vashu-room-book-btn') ||
                href === '#booking' ||
                href === '#book' ||
                dataTarget === '#bookingModal'
            ) {
                e.preventDefault();
                openBookingModal(roomAttr);
            }
        });

        // 2. Click outside modal content (on the backdrop itself) to close
        if (modalEl) {
            modalEl.addEventListener('click', function(e) {
                // If clicked directly on the modal container overlay (outside the modal-dialog)
                if (e.target === modalEl) {
                    closeBookingModal();
                }
            });
        }

        // 3. Escape key handler
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' || e.key === 'Esc' || e.keyCode === 27) {
                if (modalEl && (modalEl.style.display === 'block' || modalEl.classList.contains('show'))) {
                    closeBookingModal();
                }
            }
        });

        // 4. Hook into Bootstrap hidden event if jQuery is loaded
        if (window.jQuery) {
            jQuery('#bookingModal').on('hidden.bs.modal', function() {
                clearBookingHash();
                if (modalEl) {
                    modalEl.style.display = 'none';
                }
            });
        }

        // 5. Booking form submission
        if (bookingForm) {
            bookingForm.addEventListener('submit', function(e) {
                e.preventDefault();
                var submitBtn = document.getElementById('btnSubmitBooking');
                var alertBox = document.getElementById('bookingAlert');
                submitBtn.disabled = true;
                submitBtn.innerText = 'Processing...';

                var formData = new FormData(bookingForm);
                fetch('<?= defined('SITE') ? SITE : '/' ?>api-booking.php', {
                    method: 'POST',
                    body: formData
                })
                .then(function(res) { return res.json(); })
                .then(function(data) {
                    if (data.success) {
                        alertBox.className = 'alert alert-success';
                        alertBox.style.display = 'block';
                        alertBox.style.background = '#d4edda';
                        alertBox.style.color = '#155724';
                        alertBox.innerHTML = '<strong>Success!</strong> ' + data.message + ' Opening WhatsApp...';
                        
                        bookingForm.reset();
                        setTimeout(function() {
                            if (data.whatsapp_url) {
                                window.open(data.whatsapp_url, '_blank');
                            }
                            closeBookingModal();
                            alertBox.style.display = 'none';
                            submitBtn.disabled = false;
                            submitBtn.innerText = 'Confirm & WhatsApp Booking';
                        }, 1200);
                    } else {
                        alertBox.className = 'alert alert-danger';
                        alertBox.style.display = 'block';
                        alertBox.style.background = '#f8d7da';
                        alertBox.style.color = '#721c24';
                        alertBox.innerText = data.message || 'Error processing booking.';
                        submitBtn.disabled = false;
                        submitBtn.innerText = 'Confirm & WhatsApp Booking';
                    }
                })
                .catch(function(err) {
                    alertBox.className = 'alert alert-danger';
                    alertBox.style.display = 'block';
                    alertBox.style.background = '#f8d7da';
                    alertBox.style.color = '#721c24';
                    alertBox.innerText = 'Connection error. Please try again or call us directly at 9973886801.';
                    submitBtn.disabled = false;
                    submitBtn.innerText = 'Confirm & WhatsApp Booking';
                });
            });
        }
    });
})();
</script>
