<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title> Other Banks Contact</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f8f8f8;
      margin: 0;
      padding: 0;
    }

    .container {
      width: 90%;
      max-width: 900px;
      margin: 40px auto;
      background: white;
      padding: 25px;
      border-radius: 15px;
      box-shadow: 0px 4px 15px rgba(0,0,0,0.2);
      animation: fadeIn 1s ease-in-out;
    }

    h1 {
      text-align: center;
      color: #c1121f;
      margin-bottom: 20px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }

    table thead {
      background: #c1121f;
      color: white;
    }

    table th, table td {
      padding: 12px;
      text-align: left;
      border: 1px solid #ddd;
    }

    table tr:nth-child(even) {
      background: #fff5f5;
    }

    table tr:hover {
      background: #ffe5e5;
      transform: scale(1.01);
      transition: 0.2s;
    }

    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(20px);}
      to {opacity: 1; transform: translateY(0);}
    }
  </style>
</head>
<body>

  <div class="container">
    <h1>Other Banks Contact Details</h1>

    <table>
      <thead>
        <tr>
          <th>Bank Name</th>
          <th>Address</th>
          <th>Phone</th>
          <th>IFSC Code</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>State Bank of India (SBI)</td>
          <td>Main Branch, Mumbai</td>
          <td>1800 11 2211</td>
          <td>SBIN0000001</td>
        </tr>
        <tr>
          <td>HDFC Bank</td>
          <td>Nariman Point, Mumbai</td>
          <td>1800 202 6161</td>
          <td>HDFC0000002</td>
        </tr>
        <tr>
          <td>ICICI Bank</td>
          <td>Andheri, Mumbai</td>
          <td>1800 1080</td>
          <td>ICIC0000003</td>
        </tr>
        <tr>
          <td>Punjab National Bank (PNB)</td>
          <td>Connaught Place, New Delhi</td>
          <td>1800 180 2222</td>
          <td>PUNB0000004</td>
        </tr>
      </tbody>
    </table>
  </div>

</body>
</html>