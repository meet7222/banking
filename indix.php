<?php
// --- DB Connection ---
$conn = new mysqli("localhost", "root", "", "redbank");
if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}

// --- Insert Account (from Modal) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accountNo'])) {
    $accountNo   = trim($_POST['accountNo']);
    $name        = trim($_POST['name']);
    $mobile      = trim($_POST['mobile']);
    $email       = trim($_POST['email']);
    $accountType = trim($_POST['accountType']);
    $balance     = floatval($_POST['balance']);

    $stmt = $conn->prepare("INSERT INTO accounts (accountNo, name, mobile, email, accountType, balance) VALUES (?,?,?,?,?,?)");
    $stmt->bind_param("sssssd", $accountNo, $name, $mobile, $email, $accountType, $balance);
    $stmt->execute();
    header("Location: indix.php");
    exit;
}

// --- Chart Data (Accounts by Type) ---
$typeRes = $conn->query("SELECT accountType, COUNT(*) as total FROM accounts GROUP BY accountType");
$types = [];
$typeCounts = [];
while($r = $typeRes->fetch_assoc()) {
    $types[] = $r['accountType'];
    $typeCounts[] = $r['total'];
}

// --- Chart Data (Balance Distribution) ---
$balRes = $conn->query("SELECT name, balance FROM accounts");
$names = [];
$balances = [];
while($r = $balRes->fetch_assoc()) {
    $names[] = $r['name'];
    $balances[] = $r['balance'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Red Bank</title>

  <!-- Font Awesome -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- AdminLTE -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- AOS Animation -->
  <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">

  <style>
  body { 
    background: linear-gradient(135deg, #f4f6f9, #e9ecef) !important; 
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  }
  .content-wrapper { 
    padding-top: 70px; 
    transition: all 0.3s ease-in-out;
  }
  #name a { 
    font-size: 22px; 
    font-weight: 700; 
    color: #ff3b3b !important; 
    letter-spacing: 2px;
  }
  .card-header.bg-danger { 
    background: linear-gradient(45deg, #e63946, #d62839) !important; 
    color: #fff; 
  }
  .card-header.bg-info { 
    background: linear-gradient(45deg, #457b9d, #1d3557) !important; 
    color: #fff; 
  }
  .card-header.bg-success { 
    background: linear-gradient(45deg, #2a9d8f, #21867a) !important; 
    color: #fff; 
  }
  .user-panel img { 
    border: 2px solid #ff3b3b; 
    border-radius: 50%; 
    transition: transform 0.3s ease;
    margin-top: 5px !important;	
  }
  .user-panel img:hover {
    transform: scale(1.1) rotate(3deg);
  }
  /* Small-box hover effect */
  .small-box {
    border-radius: 5px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }
  .small-box:hover {
    transform: translateY(-8px) scale(1.03);
    box-shadow: 0px 10px 20px rgba(0,0,0,0.15);
  }
  .small-box .inner h3 {
    font-weight: 700;
    font-size: 26px;
  }
  .small-box .inner p {
    font-size: 15px;
    font-weight: 500;
  }
  .small-box-footer {
    font-weight: 600;
    transition: color 0.2s ease;
  }
  .small-box-footer:hover {
    color: #000 !important;
  }
</style>

</head>
<body class="hold-transition sidebar-mini layout-fixed">

<div class="wrapper">

 <!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light fixed-top">
  <ul class="navbar-nav">
    <li class="nav-item">
      <a class="nav-link" data-widget="pushmenu" href="#" role="button">
        <i class="fas fa-bars"></i>
      </a>
    </li>
    <li class="nav-item d-none d-sm-inline-block">
      <a href="index.php" class="nav-link">Home</a>
    </li>
    <li class="nav-item d-none d-sm-inline-block">
      <a href="container.php" class="nav-link">Contact</a>
    </li>
  </ul>

  <ul class="navbar-nav ms-auto">
    <li class="nav-item d-none d-sm-inline-block">
      <a href="About Us.php" class="nav-link">About Us</a>
    </li>
    <li class="nav-item d-none d-sm-inline-block">
      <a href="#" class="nav-link" data-bs-toggle="modal" data-bs-target="#accountModal">New Account</a>
    </li>
  </ul>
</nav>

  <!-- Sidebar -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <div class="sidebar">
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="pngtree-initial-letter-rb-logo-idea-vector-png-image_12522552.png" class="img-circle elevation-1" alt="Logo">
        </div>
        <div class="info" id="name">
          <a>RED BANK</a>
        </div>
      </div>
      <?php include "slider.php"; ?>
    </div>
  </aside>

  <!-- Content -->
  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <h1 class="m-0">Dashboard</h1>
      </div>
    </div>

    <section class="content">
      <div class="container-fluid">

        <!-- Info boxes -->
        <div class="row">
          <div class="col-lg-3 col-6" data-aos="fade-up">
            <div class="small-box bg-info">
              <div class="inner"><h3>$1.5M</h3><p>FUND</p></div>
              <div class="icon"><i class="ion ion-bag"></i></div>
              <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <div class="col-lg-3 col-6" data-aos="fade-up" data-aos-delay="200">
            <div class="small-box bg-success">
              <div class="inner"><h3>53<sup style="font-size:20px">%</sup></h3><p>Bounce Rate</p></div>
              <div class="icon"><i class="ion ion-stats-bars"></i></div>
              <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <div class="col-lg-3 col-6" data-aos="fade-up" data-aos-delay="400">
            <div class="small-box bg-warning">
              <div class="inner"><h3>44</h3><p>User Registrations</p></div>
              <div class="icon"><i class="ion ion-person-add"></i></div>
              <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <div class="col-lg-3 col-6" data-aos="fade-up" data-aos-delay="600">
            <div class="small-box bg-danger">
              <div class="inner"><h3>65</h3><p>Unique Visitors</p></div>
              <div class="icon"><i class="ion ion-pie-graph"></i></div>
              <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
            </div>
          </div>
        </div>

        <!-- Charts -->
        <div class="row">
          <div class="col-md-6" data-aos="fade-right">
            <div class="card">
              <div class="card-header bg-danger text-white">
                <h3 class="card-title">Accounts by Type</h3>
              </div>
              <div class="card-body">
                <canvas id="accountTypeChart"></canvas>
              </div>
            </div>
          </div>

          <div class="col-md-6" data-aos="fade-left">
            <div class="card">
              <div class="card-header bg-info text-white">
                <h3 class="card-title">Balance Distribution</h3>
              </div>
              <div class="card-body">
                <canvas id="balanceChart"></canvas>
              </div>
            </div>
          </div>
        </div>

        <!-- Extra Top 5 Balances -->
        <div class="row mt-4">
          <div class="col-md-12" data-aos="zoom-in">
            <div class="card">
              <div class="card-header bg-success text-white">
                <h3 class="card-title">Top 5 Highest Balances</h3>
              </div>
              <div class="card-body">
                <canvas id="topBalanceChart"></canvas>
              </div>
            </div>
          </div>
        </div>

      </div>
    </section>
  </div>

  <aside class="control-sidebar control-sidebar-dark"></aside>
</div>

<!-- Add Account Modal -->
<div class="modal fade" id="accountModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">New Account</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-2">
          <label>Account No</label>
          <input type="text" name="accountNo" class="form-control" required>
        </div>
        <div class="mb-2">
          <label>Name</label>
          <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-2">
          <label>Mobile</label>
          <input type="text" name="mobile" class="form-control">
        </div>
        <div class="mb-2">
          <label>Email</label>
          <input type="email" name="email" class="form-control">
        </div>
        <div class="mb-2">
          <label>Account Type</label><br>
          <div class="form-check form-check-inline">
            <input type="radio" name="accountType" value="current account" class="form-check-input" id="current">
            <label class="form-check-label" for="current">Current</label>
          </div>
          <div class="form-check form-check-inline">
            <input type="radio" name="accountType" value="saving account" class="form-check-input" id="saving">
            <label class="form-check-label" for="saving">Saving</label>
          </div>
        </div>
        <div class="mb-2">
          <label>Balance</label>
          <input type="number" step="0.01" min="0" name="balance" class="form-control" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Save</button>
      </div>
    </form>
  </div>
</div>

<!-- JS -->
<script src="plugins/jquery/jquery.min.js"></script>
<script src="dist/js/adminlte.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
AOS.init({ duration: 1000, once: true });

// PHP Data
const typeLabels   = <?= json_encode($types) ?>;
const typeData     = <?= json_encode($typeCounts) ?>;
const nameLabels   = <?= json_encode($names) ?>;
const balanceData  = <?= json_encode($balances) ?>;

// Doughnut Chart - Accounts by Type
new Chart(document.getElementById('accountTypeChart'), {
  type: 'doughnut',
  data: {
    labels: typeLabels,
    datasets: [{
      data: typeData,
      backgroundColor: ['#ff6b6b','#1d3557']
    }]
  },
  options: { plugins: { legend: { position: 'bottom' } } }
});

// Horizontal Bar - Balance Distribution
new Chart(document.getElementById('balanceChart'), {
  type: 'bar',
  data: {
    labels: nameLabels,
    datasets: [{
      label: 'Balance ($)',
      data: balanceData,
      backgroundColor: '#457b9d'
    }]
  },
  options: {
    indexAxis: 'y',
    plugins: { legend: { display: false } },
    scales: { x: { beginAtZero: true } }
  }
});

// Top 5 Balances - Extra Chart
const topNames = nameLabels.slice(0,5);
const topBalances = balanceData.slice(0,5);
new Chart(document.getElementById('topBalanceChart'), {
  type: 'bar',
  data: {
    labels: topNames,
    datasets: [{
      label: 'Top 5 Balances',
      data: topBalances,
      backgroundColor: ['#06d6a0','#ffb703','#118ab2','#ef476f','#8338ec']
    }]
  },
  options: { plugins: { legend: { display: false } } }
});
</script>

</body>
</html>
