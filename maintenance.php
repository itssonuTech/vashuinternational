<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Website Under Maintenance</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #1e3c72, #2a5298);
      color: #fff;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      text-align: center;
    }

    .container {
      max-width: 600px;
      padding: 20px;
    }

    .gear {
      font-size: 80px;
      margin-bottom: 20px;
      animation: spin 3s linear infinite;
    }

    @keyframes spin {
      from { transform: rotate(0deg); }
      to { transform: rotate(360deg); }
    }

    h1 {
      font-size: 2.5rem;
      margin-bottom: 10px;
    }

    p {
      font-size: 1.2rem;
      margin-bottom: 20px;
      opacity: 0.9;
    }

    .countdown {
      font-size: 1.5rem;
      font-weight: bold;
      margin: 20px 0;
    }

    .notify {
      margin-top: 20px;
    }

    input[type="email"] {
      padding: 10px;
      width: 70%;
      border: none;
      border-radius: 5px;
      outline: none;
    }

    button {
      padding: 10px 20px;
      background: #ff9800;
      color: #fff;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      margin-left: 10px;
    }

    button:hover {
      background: #e68900;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="gear">??</div>
    <h1>We will Be Back Soon!</h1>
    <p>Our website is currently undergoing scheduled maintenance.<br>
       Thank you for your patience.</p>

    <div class="countdown" id="countdown">00d 00h 00m 00s</div>

    <div class="notify">
      <p>Get notified when we’re back online:</p>
      <input type="email" id="email" placeholder="Enter your email">
      <button onclick="notifyMe()">Notify Me</button>
    </div>
  </div>

  <script>
    // Countdown Timer
    const countdownElement = document.getElementById("countdown");
    const targetDate = new Date().getTime() + (24 * 60 * 60 * 1000); // +1 day

    setInterval(() => {
      const now = new Date().getTime();
      const distance = targetDate - now;

      const days = Math.floor(distance / (1000 * 60 * 60 * 24));
      const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
      const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
      const seconds = Math.floor((distance % (1000 * 60)) / 1000);

      countdownElement.textContent = `${days}d ${hours}h ${minutes}m ${seconds}s`;

      if (distance < 0) {
        countdownElement.textContent = "We are live now!";
      }
    }, 1000);

    // Notify button
    function notifyMe() {
      const email = document.getElementById("email").value;
      if (email) {
        alert(`Thanks! We will notify you at ${email} once we're back online.`);
      } else {
        alert("Please enter a valid email.");
      }
    }
  </script>
</body>
</html>
