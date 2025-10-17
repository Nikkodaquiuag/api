<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Classic Pinoy Snacks</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #fffbe6;
      text-align: center;
      padding: 20px;
    }
    h1 {
      color: #d35400;
    }
    .snack {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
      display: inline-block;
      margin: 20px;
      padding: 20px;
      width: 260px;
    }
    img {
      width: 200px;
      height: 200px;
      object-fit: cover;
      border-radius: 10px;
    }
    input {
      margin: 5px;
      padding: 6px;
      width: 80%;
    }
    button {
      background-color: #f39c12;
      color: white;
      padding: 8px 12px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      transition: 0.3s;
    }
    button:hover {
      background-color: #e67e22;
    }
    .message {
      margin-top: 10px;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <h1>🍿 Classic Pinoy Snacks (Now Rare!)</h1>

  <!-- 🧀 Snack 1: Chickadees -->
  <div class="snack">
    <img src="https://tse3.mm.bing.net/th/id/OIP.S6zCKZHU34YZzucoHzjv8QHaHa?pid=Api&P=0&h=220" alt="Chickadees" />
    <h3>Chickadees</h3>
    <p>₱15 each</p>
    <form class="snackForm" data-price="15">
      <input type="number" name="cash" placeholder="Enter cash" /><br>
      <input type="number" name="quantity" placeholder="Enter quantity" /><br>
      <button type="submit">Buy</button>
    </form>
    <div class="message"></div>
  </div>

  <!-- 🍫 Snack 2: E-aji -->
  <div class="snack">
    <img src="http://img.21food.com/20110609/product/1306916289848.jpg" alt="E-aji" />
    <h3>E-aji</h3>
    <p>₱20 each</p>
    <form class="snackForm" data-price="20">
      <input type="number" name="cash" placeholder="Enter cash" /><br>
      <input type="number" name="quantity" placeholder="Enter quantity" /><br>
      <button type="submit">Buy</button>
    </form>
    <div class="message"></div>
  </div>

  <!-- 🍟 Snack 3: Pompoms -->
  <div class="snack">
    <img src="http://tindahannimangpilousa.com/cdn/shop/files/IMG_6428.jpg?v=1694470212" alt="Pompoms" />
    <h3>Pompoms</h3>
    <p>₱12 each</p>
    <form class="snackForm" data-price="12">
      <input type="number" name="cash" placeholder="Enter cash" /><br>
      <input type="number" name="quantity" placeholder="Enter quantity" /><br>
      <button type="submit">Buy</button>
    </form>
    <div class="message"></div>
  </div>

  <!-- ✅ Fetch API Script -->
  <script>
    document.querySelectorAll('.snackForm').forEach(form => {
      form.addEventListener('submit', async e => {
        e.preventDefault();

        const cash = form.querySelector('input[name="cash"]').value;
        const quantity = form.querySelector('input[name="quantity"]').value;
        const price = form.getAttribute('data-price');

        try {
          const response = await fetch('process.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ cash, quantity, price })
          });

          const data = await response.json();

          // ✅ Log JSON output for screenshots
          console.log("Response from PHP:", data);

          let messageArea = form.nextElementSibling;
          if (data.status === 'success') {
            messageArea.textContent = `${data.message} Change: ₱${data.change}`;
            messageArea.style.color = 'green';
          } else {
            messageArea.textContent = data.message;
            messageArea.style.color = 'red';
          }

        } catch (error) {
          console.error("Fetch Error:", error);
          form.nextElementSibling.textContent = '❌ Error connecting to PHP API.';
          form.nextElementSibling.style.color = 'red';
        }
      });
    });
  </script>
</body>
</html>
