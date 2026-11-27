<?php
/**
 * Welcome / Demo Notice Popup Modal - Vashu International Hotel
 * Displays centered on screen when visiting the home page.
 */
?>
<!-- Demo Notice Modal Overlay -->
<div id="vashuDemoModalOverlay" class="vashu-demo-overlay" aria-hidden="true" style="display: none;">
    <div class="vashu-demo-modal" role="dialog" aria-modal="true" aria-labelledby="vashuDemoTitle">
        <!-- Close Button -->
        <button type="button" class="vashu-demo-close-btn" id="vashuDemoCloseBtn" aria-label="Close modal">&times;</button>
        
        <!-- Header: Logo & Badge -->
        <div class="vashu-demo-header text-center">
            <div class="vashu-demo-logo-wrap">
                <img src="<?= defined('SITE') ? SITE : '/' ?>assets/images/logo/vashu-logo.png" alt="Vashu International Hotel" class="vashu-demo-logo">
            </div>
            <div class="vashu-demo-badge">DEMO PREVIEW</div>
            <h3 id="vashuDemoTitle" class="vashu-demo-title">Welcome to Vashu International Hotel</h3>
        </div>

        <!-- Body Content -->
        <div class="vashu-demo-body text-center">
            <p class="vashu-demo-desc">
                This is a demo preview website. Want a similar custom website for your business or hotel? Contact us today:
            </p>

            <!-- Contact Action Buttons -->
            <div class="vashu-demo-contact-grid">
                <a href="https://wa.me/919973886801?text=Hello%2C%20I%20visited%20the%20Vashu%20International%20Hotel%20website%20and%20would%20like%20to%20inquire%20about%20a%20website." target="_blank" rel="noopener noreferrer" class="vashu-demo-btn vashu-demo-wa-btn">
                    <i class="fab fa-whatsapp"></i>
                    <span>WhatsApp: +91 9973886801</span>
                </a>
                <a href="mailto:Vashuinternational97@gmail.com?subject=Website%20Inquiry%20from%20Demo%20Preview" class="vashu-demo-btn vashu-demo-mail-btn">
                    <i class="far fa-envelope"></i>
                    <span>Vashuinternational97@gmail.com</span>
                </a>
            </div>
        </div>

        <!-- Footer / Dismiss CTA -->
        <div class="vashu-demo-footer text-center">
            <button type="button" class="vashu-demo-explore-btn" id="vashuDemoExploreBtn">
                <span>Explore Website</span>
                <i class="fas fa-arrow-right"></i>
            </button>
        </div>
    </div>
</div>

<style>
/* Demo Notice Modal Styles */
.vashu-demo-overlay {
    position: fixed;
    inset: 0;
    z-index: 999999;
    background: rgba(0, 0, 0, 0.78);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 16px;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.35s ease, visibility 0.35s ease;
}

.vashu-demo-overlay.active {
    opacity: 1;
    visibility: visible;
}

.vashu-demo-modal {
    position: relative;
    background: #161616;
    border: 1px solid #E5B94C;
    border-radius: 16px;
    max-width: 540px;
    width: 100%;
    padding: 32px 28px 28px;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.6), 0 0 25px rgba(229, 185, 76, 0.15);
    transform: scale(0.92) translateY(12px);
    transition: transform 0.35s cubic-bezier(0.16, 1, 0.3, 1);
    color: #F5F5F5;
    font-family: var(--font-body, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif);
}

.vashu-demo-overlay.active .vashu-demo-modal {
    transform: scale(1) translateY(0);
}

.vashu-demo-close-btn {
    position: absolute;
    top: 14px;
    right: 16px;
    background: transparent;
    border: none;
    color: #A0A0A0;
    font-size: 28px;
    line-height: 1;
    cursor: pointer;
    transition: color 0.2s ease, transform 0.2s ease;
    padding: 4px 8px;
}

.vashu-demo-close-btn:hover {
    color: #E5B94C;
    transform: scale(1.1);
}

.vashu-demo-logo-wrap {
    margin-bottom: 12px;
}

.vashu-demo-logo {
    width: 68px;
    height: 68px;
    object-fit: contain;
    filter: drop-shadow(0 4px 10px rgba(229, 185, 76, 0.25));
}

.vashu-demo-badge {
    display: inline-block;
    background: rgba(229, 185, 76, 0.12);
    color: #E5B94C;
    border: 1px solid rgba(229, 185, 76, 0.4);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
    padding: 4px 12px;
    border-radius: 20px;
    margin-bottom: 10px;
}

.vashu-demo-title {
    font-family: var(--font-heading, 'Playfair Display', Georgia, serif);
    color: #FFFFFF;
    font-size: 28px;
    font-weight: 700;
    letter-spacing: 0.5px;
    margin: 0 0 14px;
    line-height: 1.3;
}

.vashu-demo-desc {
    color: #EFEFEF;
    font-size: 17px;
    line-height: 1.6;
    font-weight: 400;
    margin-bottom: 22px;
}

.vashu-demo-contact-grid {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-bottom: 22px;
}

.vashu-demo-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 13px 20px;
    border-radius: 10px;
    font-size: 16px;
    font-weight: 600;
    text-decoration: none !important;
    transition: all 0.25s ease;
}

.vashu-demo-wa-btn {
    background: #25D366;
    color: #FFFFFF !important;
    box-shadow: 0 4px 14px rgba(37, 211, 102, 0.25);
}

.vashu-demo-wa-btn:hover {
    background: #20bd5a;
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(37, 211, 102, 0.35);
}

.vashu-demo-mail-btn {
    background: #222222;
    color: #E5B94C !important;
    border: 1px solid rgba(229, 185, 76, 0.35);
}

.vashu-demo-mail-btn:hover {
    background: rgba(229, 185, 76, 0.12);
    border-color: #E5B94C;
    transform: translateY(-2px);
}

.vashu-demo-explore-btn {
    background: linear-gradient(135deg, #E5B94C 0%, #C9972E 100%);
    color: #0D0D0D;
    font-size: 14px;
    font-weight: 700;
    letter-spacing: 0.8px;
    text-transform: uppercase;
    border: none;
    border-radius: 30px;
    padding: 12px 28px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.25s ease;
    box-shadow: 0 6px 16px rgba(229, 185, 76, 0.3);
}

.vashu-demo-explore-btn:hover {
    background: linear-gradient(135deg, #f0ca6a 0%, #d8a53b 100%);
    transform: translateY(-2px);
    box-shadow: 0 8px 22px rgba(229, 185, 76, 0.45);
}

@media (max-width: 576px) {
    .vashu-demo-modal {
        padding: 24px 18px 20px;
        border-radius: 14px;
    }
    .vashu-demo-title {
        font-size: 22px;
    }
    .vashu-demo-desc {
        font-size: 15px;
    }
    .vashu-demo-btn {
        font-size: 14px;
        padding: 12px 16px;
    }
    .vashu-demo-explore-btn {
        width: 100%;
        justify-content: center;
    }
}
</style>

<script>
document.addEventListener("DOMContentLoaded", function() {
    var overlay = document.getElementById("vashuDemoModalOverlay");
    var closeBtn = document.getElementById("vashuDemoCloseBtn");
    var exploreBtn = document.getElementById("vashuDemoExploreBtn");

    if (!overlay) return;

    function openDemoModal() {
        overlay.style.display = "flex";
        setTimeout(function() {
            overlay.classList.add("active");
            overlay.setAttribute("aria-hidden", "false");
        }, 20);
    }

    function closeDemoModal() {
        overlay.classList.remove("active");
        overlay.setAttribute("aria-hidden", "true");
        setTimeout(function() {
            overlay.style.display = "none";
        }, 350);
    }

    // Automatically trigger smoothly 0.5s after page load
    setTimeout(openDemoModal, 500);

    // Event listeners
    if (closeBtn) closeBtn.addEventListener("click", closeDemoModal);
    if (exploreBtn) exploreBtn.addEventListener("click", closeDemoModal);

    // Close when clicking backdrop outside modal box
    overlay.addEventListener("click", function(e) {
        if (e.target === overlay) {
            closeDemoModal();
        }
    });

    // Close with Escape key
    document.addEventListener("keydown", function(e) {
        if (e.key === "Escape" && overlay.classList.contains("active")) {
            closeDemoModal();
        }
    });
});
</script>
