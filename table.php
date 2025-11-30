<?php
// ---- DB Connection ----
$conn = new mysqli("localhost", "root", "", "redbank");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// --- Handle Add / Update ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accountNo']) && !isset($_POST['txn_action'])) {
    $id          = $_POST['id'] ?? '';
    $accountNo   = trim($_POST['accountNo']);
    $name        = trim($_POST['name']);
    $mobile      = trim($_POST['mobile']);
    $email       = trim($_POST['email']);
    $accountType = trim($_POST['accountType']);
    $balance     = floatval($_POST['balance']);

    if ($id == '') {
        // Insert
        $stmt = $conn->prepare("INSERT INTO accounts (accountNo, name, mobile, email, accountType, balance) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param("sssssd", $accountNo, $name, $mobile, $email, $accountType, $balance);
    } else {
        // Update
        $stmt = $conn->prepare("UPDATE accounts SET accountNo=?, name=?, mobile=?, email=?, accountType=?, balance=? WHERE id=?");
        $stmt->bind_param("sssssdi", $accountNo, $name, $mobile, $email, $accountType, $balance, $id);
    }

    if ($stmt->execute()) {
        header("Location: table.php");
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }
}
 
// --- Handle Delete ---
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM accounts WHERE id=$id");   
    header("Location: table.php");
    exit;
}

// --- Handle Withdraw / Deposit ---
if (isset($_POST['txn_action'])) {
    $id     = intval($_POST['id']);
    $amount = floatval($_POST['amount']);
    $action = $_POST['txn_action'];

    $res = $conn->query("SELECT balance FROM accounts WHERE id=$id");
    if ($res->num_rows > 0) {
        $row = $res->fetch_assoc();
        $balance = $row['balance'];

        if ($action === 'withdraw') {
            if ($amount > 0 && $amount <= $balance) {
                $balance -= $amount;
                $conn->query("UPDATE accounts SET balance=$balance WHERE id=$id");
                $conn->query("INSERT INTO transactions (account_id, type, amount, balance_after)
                              VALUES ($id, 'withdraw', $amount, $balance)");
            } else {
                echo "<script>alert('Invalid or insufficient balance!');</script>";
            }
        } elseif ($action === 'deposit') {
            if ($amount > 0) {
                $balance += $amount;
                $conn->query("UPDATE accounts SET balance=$balance WHERE id=$id");
                $conn->query("INSERT INTO transactions (account_id, type, amount, balance_after)
                              VALUES ($id, 'deposit', $amount, $balance)");
            } else {
                echo "<script>alert('Invalid deposit amount!');</script>";
            }
        }
    }
    header("Location: table.php");
    exit;
}

// --- Fetch all ---
$search = $_GET['search'] ?? '';
if ($search) {
    $q = "%".$conn->real_escape_string($search)."%";
    $stmt = $conn->prepare("SELECT * FROM accounts WHERE name LIKE ? OR accountNo LIKE ? OR mobile LIKE ?");
    $stmt->bind_param("sss", $q, $q, $q);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM accounts ORDER BY id DESC");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Account Holders</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
 <style>
  body {
    background: #f8f9fa;
    font-family: Arial, sans-serif;
  }

  header {
      text-align: center;
     
    }



  table {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0px 2px 8px rgba(0,0,0,0.1);
  }

  table th {
    background: #343a40;
    color: white;
    text-align: center;
  }

  table td {
    vertical-align: middle;
    text-align: center;
  }

  .btn {
    border-radius: 50px;
  }

  .modal-content {
    border-radius: 15px;
    box-shadow: 0px 3px 10px rgba(0,0,0,0.2);
  }

  .modal-title {
    font-weight: bold;
    color: #495057;
  }

  .form-control {
    border-radius: 15px;
  }

  input[type="number"], input[type="text"], input[type="email"] {
    border: 1px solid #ced4da;
    padding: 8px;
  }

  .modal-footer button {
    min-width: 100px;
    font-weight: bold;
  }

  .btn-outline-primary i,
  .btn-outline-success i,
  .btn-outline-danger i,
  .btn-outline-secondary i {
    font-size: 14px;
  }

  /* Hover effect on table rows */0000000000000000000000000000000
  tbody tr:hover {
    background: #f1f3f5;
  }
</style>

</head>
<body class="p-4 bg-light">
<div class="container">
 <div class="d-flex justify-content-between mb-8">
 <header>
 <h2>Account Holders</h2>
</header>
  </button>
</div>


  <form class="mb-3">
    <input type="text" name="search" class="form-control" placeholder="Search..." value="<?=htmlspecialchars($search)?>">
  </form>

  <table class="table table-bordered table-hover">
    <thead class="table-light">
      <tr>
        <th>NO</th>
        <th>Account No</th>
        <th>Name</th>
        <th>Mobile</th>
        <th>Email</th>
        <th>Account Type</th>
        <th>Balance</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
    <?php if ($result->num_rows > 0): $i=1; while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?=$i++?></td>
        <td><?=htmlspecialchars($row['accountNo'])?></td>
        <td><?=htmlspecialchars($row['name'])?></td>
        <td><?=htmlspecialchars($row['mobile'])?></td>
        <td><?=htmlspecialchars($row['email'])?></td>
        <td><?=htmlspecialchars($row['accountType'])?></td>
        <td><b>₹<?=number_format($row['balance'],2)?></b></td>
        <td>
          <!-- Edit -->
          <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#accountModal"
            data-id="<?=$row['id']?>"
            data-accountno="<?=$row['accountNo']?>"
            data-name="<?=$row['name']?>"
            data-mobile="<?=$row['mobile']?>"
            data-email="<?=$row['email']?>"
            data-accounttype="<?=$row['accountType']?>"
            data-balance="<?=$row['balance']?>"><i class="fa fa-edit"></i></button>

          <!-- Withdraw/Deposit -->
          <button class="btn btn-sm btn-outline-success ms-2" data-bs-toggle="modal" data-bs-target="#txnModal"
            data-id="<?=$row['id']?>" 
            data-name="<?=$row['name']?>" 
            data-accountno="<?=$row['accountNo']?>" 
            data-accounttype="<?=$row['accountType']?>" 
            data-balance="<?=$row['balance']?>"><i class="fa fa-money-bill"></i></button>

          <!-- View Transactions -->
          <a href="transactions.php?account_id=<?=$row['id']?>" class="btn btn-sm btn-outline-secondary ms-2">
            <i class="fa fa-clock"></i>
          </a>

          <!-- Delete -->
          <a href="?delete=<?=$row['id']?>" onclick="return confirm('Delete this account?')" class="btn btn-sm btn-outline-danger ms-2"><i class="fa fa-trash"></i></a>
        </td>
      </tr>
    <?php endwhile; else: ?>
      <tr><td colspan="8" class="text-center text-muted">No records found</td></tr>
    <?php endif; ?>
    </tbody>   
  </table>
</div>

<!-- Add / Edit Modal -->
<div class="modal fade" id="accountModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Account</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id" id="id">
        <div class="mb-2"> 
          <label>Account No</label>
          <input type="text" name="accountNo" id="accountNo" class="form-control" required>
        </div>
        <div class="mb-2">
          <label>Name</label>
          <input type="text" name="name" id="Name" class="form-control" required>
        </div>
        <div class="mb-2">
          <label>Mobile</label>
          <input type="text" name="mobile" id="mobile" class="form-control">
        </div>
        <div class="mb-2">
          <label>Email</label>
          <input type="email" name="email" id="email" class="form-control">
        </div>
        <div class="mb-2">
          <label>Account Type</label><br>
          <div class="form-check form-check-inline">
            <input type="radio" name="accountType" value="current account" class="form-check-input" id="current">
            <label class="form-check-label" for="current">Current Account</label>
          </div>
          <div class="form-check form-check-inline">
            <input type="radio" name="accountType" value="saving account" class="form-check-input" id="saving">
            <label class="form-check-label" for="saving">Saving Account</label>
          </div>
        </div>
        <div class="mb-2">
          <label>Balance</label>
          <input type="number" step="0.01" min="0" name="balance" id="balance" class="form-control" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Save</button>
      </div>
    </form>
  </div>
</div>

<!-- Withdraw / Deposit Modal -->
<div class="modal fade" id="txnModal" tabindex="-1">
  <div class="modal-dialog">
    <form method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Withdraw / Deposit</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="hidden" name="id" id="txn_id">
        <p><b>Name:</b> <span id="txn_name"></span></p>
        <p><b>Account No:</b> <span id="txn_accountno"></span></p>
        <p><b>Account Type:</b> <span id="txn_accounttype"></span></p>
        <p><b>Current Balance:</b> ₹<span id="txn_balance"></span></p>
        <div class="mb-2">
          <label>Amount</label>
          <input type="number" step="0.01" min="1" name="amount" class="form-control" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" name="txn_action" value="withdraw" class="btn btn-danger">Withdraw</button>
        <button type="submit" name="txn_action" value="deposit" class="btn btn-success">Deposit</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  // Account Add/Edit Modal
  var accountModal = document.getElementById('accountModal')
  accountModal.addEventListener('show.bs.modal', function (event) {
    var button = event.relatedTarget
    var form = accountModal.querySelector('form')

    if(button && button.getAttribute('data-id')) { // Edit
      form.id.value = button.getAttribute('data-id')
      form.accountNo.value = button.getAttribute('data-accountno')
      form.name.value = button.getAttribute('data-name')
      form.mobile.value = button.getAttribute('data-mobile')
      form.email.value = button.getAttribute('data-email')
      form.balance.value = button.getAttribute('data-balance')

      let accountType = button.getAttribute('data-accounttype');
      form.querySelectorAll('input[name="accountType"]').forEach(r => {
        r.checked = (r.value === accountType);
      });
    } else {
      form.reset()
      form.id.value = ''
    }
  })

  // Withdraw/Deposit Modal
  var txnModal = document.getElementById('txnModal')
  txnModal.addEventListener('show.bs.modal', function (event) {
    var button = event.relatedTarget
    var id = button.getAttribute('data-id')
    var name = button.getAttribute('data-name')
    var accountno = button.getAttribute('data-accountno')
    var accounttype = button.getAttribute('data-accounttype')
    var balance = button.getAttribute('data-balance')

    txnModal.querySelector('#txn_id').value = id
    txnModal.querySelector('#txn_name').innerText = name
    txnModal.querySelector('#txn_accountno').innerText = accountno
    txnModal.querySelector('#txn_accounttype').innerText = accounttype
    txnModal.querySelector('#txn_balance').innerText = balance
  })
</script>
</body>
</html>