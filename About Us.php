<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title> About Us</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0;
      background: linear-gradient(to right, #ff4d4d, #990000);
      color: #fff;
      overflow-x: hidden;
    }

    header {
      text-align: center;
      padding: 40px 20px;
      background: rgba(0,0,0,0.3);
      animation: fadeIn 2s ease-in-out;
    }
    header h1 {
      font-size: 3rem;
      margin-bottom: 10px;
    }
    header p {
      font-size: 1.2rem;
    }

    section {
      padding: 50px 20px;
      max-width: 1000px;
      margin: auto;
      animation: slideUp 1.5s ease-in-out;
    }

    h2 {
      border-bottom: 2px solid #fff;
      display: inline-block;
      padding-bottom: 5px;
      margin-bottom: 20px;
    }

    .card {
      background: rgba(255,255,255,0.1);
      border-radius: 15px;
      padding: 20px;
      margin: 20px 0;
      transition: transform 0.4s ease, background 0.4s ease;
    }

    .card:hover {
      transform: scale(1.05);
      background: rgba(255,255,255,0.2);
    }

    ul {
      list-style: none;
      padding: 0;
    }

    ul li {
      margin: 8px 0;
      padding-left: 20px;
      position: relative;
    }

    ul li::before {
      content: "✔";
      position: absolute;
      left: 0;
      color: #00ffcc;
    }

    footer {
      text-align: center;
      padding: 20px;
      background: rgba(0,0,0,0.4);
      font-size: 0.9rem;
      animation: fadeIn 2s ease-in-out;
    }

    /* Animations */
    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }
    @keyframes slideUp {
      from { transform: translateY(40px); opacity: 0; }
      to { transform: translateY(0); opacity: 1; }
    }
  </style>
</head>
<body>

  <header>
    <h1>Red Bank</h1>
    <p>Your Trusted Financial Partner</p>
  </header>

  <section>
    <h2>About Us</h2>
    <div class="card">
      <p>
        Red Bank was established with the mission to provide secure, modern, and reliable banking 
        solutions. We serve millions of customers with advanced digital banking, financial guidance, 
        and personalized services.  
        Special financial support such as <strong>Marriage Loans</strong>, <strong>Education Loans</strong>, 
        and <strong>Business Loans</strong> are also available.
      </p>
    </div>
  </section>

  <section>
    <h2>Repo Rate & Reverse Repo Rate</h2>
    <div class="card">
      <p><strong>Repo Rate:</strong> 6.50% (latest)</p>
      <p><strong>Reverse Repo Rate:</strong> 3.35% (latest)</p>
    </div>
  </section>

  <section>
    <h2>Our Services</h2>
    <div class="card">
      <ul>
        <li>Savings & Current Accounts</li>
        <li>ATM & Debit Card Facilities</li>
        <li>Net Banking & Mobile Banking</li>
        <li>Marriage Loans</li>
        <li>Home Loans & Personal Loans</li>
        <li>Fixed Deposits & Recurring Deposits</li>
        <li>Mutual Funds & Insurance</li>
        <li>24x7 Customer Care Support</li>
      </ul>
    </div>
  </section>

  <footer>
    <p>📞 Toll-Free Number: 1800-123-4567 | ✉ support@redbank.com</p>
    <p>&copy; 2025 Red Bank. All Rights Reserved.</p>
  </footer>

</body>
</html>