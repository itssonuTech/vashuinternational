  // ?? Christmas Countdown Timer
  const countdownEl = document.getElementById('christmasCountdown');
  const christmasDate = new Date('December 25, 2025 00:00:00').getTime();

  setInterval(() => {
    const now = new Date().getTime();
    const diff = christmasDate - now;

    if (diff <= 0) {
      countdownEl.innerHTML = 'Merry Christmas!';
      return;
    }

    const days = Math.floor(diff / (1000 * 60 * 60 * 24));
    const hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
    const minutes = Math.floor((diff / (1000 * 60)) % 60);
    const seconds = Math.floor((diff / 1000) % 60);


    countdownEl.innerHTML = `Christmas starts in ${days}d ${hours}h ${minutes}m ${seconds}s`;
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
  }Js