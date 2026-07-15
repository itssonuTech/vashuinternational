<!-- ?? CHRISTMAS BANNER & OFFER SECTION (Add to Homepage) -->
<style>
  :root {
    --christmas-red: #b11226;
    --christmas-dark-red: #8e0e1e;
    --christmas-gold: #f5c16c;
    --christmas-white: #ffffff;
  }

  /* HERO SECTION */
  .christmas-hero {
    position: relative;
    overflow: hidden;
    background: linear-gradient(rgba(177,18,38,0.75), rgba(177,18,38,0.75)),
      url('https://images.unsplash.com/photo-1512389098783-66b81f86e199?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;
    color: var(--christmas-white) !important;
    padding: 110px 20px 130px;
    text-align: center;
  }

  .christmas-hero h1 {
    font-size: 52px;
    margin-bottom: 12px;
    letter-spacing: 1px;
    text-shadow: 0 4px 10px rgba(0,0,0,0.4);
  }

  .christmas-hero p {
    font-size: 21px;
    margin-bottom: 35px;
  }

  .christmas-btn {
    display: inline-block;
    background: var(--christmas-gold);
    color: #000;
    padding: 15px 36px;
    border-radius: 40px;
    text-decoration: none;
    font-weight: 700;
    box-shadow: 0 6px 20px rgba(0,0,0,0.25);
    transition: transform 0.3s ease, background 0.3s ease;
  }

  .christmas-btn:hover {
    background: #ffd98a;
    transform: translateY(-3px);
  }

  /* SNOW EFFECT */
  .snowflake {
    position: absolute;
    top: -10px;
    color: #fff;
    font-size: 1em;
    user-select: none;
    animation: fall linear infinite;
    opacity: 0.9;
  }

  @keyframes fall {
    0% { transform: translateY(-10px); }
    100% { transform: translateY(110vh); }
  }

  /* OFFER SECTION */
  .christmas-offer {
    background: linear-gradient(180deg, var(--christmas-red), var(--christmas-dark-red));
    padding: 70px 20px;
    text-align: center;
    color: var(--christmas-white);
  }

  .christmas-offer h2 {
    font-size: 38px;
    color: var(--christmas-gold);
    margin-bottom: 30px;
  }

  .offer-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 24px;
    max-width: 1100px;
    margin: 0 auto;
  }

  .offer-card {
    background: #fff;
    color: #333;
    border-radius: 16px;
    padding: 30px 25px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.25);
    position: relative;
  }

  .offer-card::before {
    content: '??';
    position: absolute;
    top: -18px;
    right: 20px;
    font-size: 34px;
  }

  .offer-card h3 {
    color: var(--christmas-red);
    margin-bottom: 12px;
    font-size: 22px;
  }

  .offer-card p {
    font-size: 15px;
    color: #555;
  }

  .countdown {
    margin-top: 30px;
    font-size: 20px;
    font-weight: 600;
    color: var(--christmas-gold);
  }

  @media (max-width: 768px) {
    .christmas-hero h1 { font-size: 36px; }
    .christmas-hero p { font-size: 18px; }
  }
</style>

<section class="christmas-hero" id="christmasHero">
  <h1>Celebrate Christmas at Golden Leaf Resort</h1>
  <p>Festive Stay - Christmas Dinner  Music & Celebration</p>
  <a href="/booking" class="christmas-btn">Book Your Christmas Stay</a>
  <div class="countdown" id="christmasCountdown"></div>
</section>

<section class="christmas-offer">
  <h2>?? Christmas Special Packages</h2>

  <div class="offer-grid">
    <div class="offer-card">
      <h3>Christmas Eve Stay</h3>
      <p>Luxury room stay with festive welcome drink & breakfast included.</p>
    </div>

    <div class="offer-card">
      <h3>Christmas Dinner</h3>
      <p>Special Christmas buffet with live music & traditional delights.</p>
    </div>

    <div class="offer-card">
      <h3>Family Celebration</h3>
      <p>Kids activities, Santa surprise & joyful family moments.</p>
    </div>
  </div>
</section>

<script>
  // ?? Christmas Countdown Timer
  const countdownEl = document.getElementById('christmasCountdown');
  const christmasDate = new Date('December 25, 2025 00:00:00').getTime();

  setInterval(() => {
    const now = new Date().getTime();
    const diff = christmasDate - now;

    if (diff <= 0) {
      countdownEl.innerHTML = '?? Merry Christmas!';
      return;
    }

    const days = Math.floor(diff / (1000 * 60 * 60 * 24));
    const hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
    const minutes = Math.floor((diff / (1000 * 60)) % 60);

    countdownEl.innerHTML = `?? Christmas starts in ${days}d ${hours}h ${minutes}m`;
  }, 1000);

  // ?? Snowfall Effect
  const hero = document.getElementById('christmasHero');
  for (let i = 0; i < 40; i++) {
    const snow = document.createElement('div');
    snow.className = 'snowflake';
    snow.innerHTML = '?';
    snow.style.left = Math.random() * 100 + 'vw';
    snow.style.animationDuration = 5 + Math.random() * 5 + 's';
    snow.style.fontSize = 12 + Math.random() * 18 + 'px';
    hero.appendChild(snow);
  }
</script>
<!-- END CHRISTMAS SECTION -->
