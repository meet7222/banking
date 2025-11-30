<?php
$conn = new mysqli("localhost", "root", "", "redbank");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$accountId = $_GET['account_id'] ?? '';

if ($accountId) {
    $stmt = $conn->prepare("SELECT t.*, a.accountNo, a.name 
                            FROM transactions t 
                            JOIN accounts a ON a.id=t.account_id 
                            WHERE t.account_id = ? 
                            ORDER BY t.txn_time DESC");
    $stmt->bind_param("i", $accountId);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT t.*, a.accountNo, a.name 
                            FROM transactions t 
                            JOIN accounts a ON a.id=t.account_id 
                            ORDER BY t.txn_time DESC");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Transaction History</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">
<div class="container">
  <h2>Transaction History</h2>
  <a href="table.php" class="btn btn-secondary mb-3">⬅ Back to Accounts</a>
  <table class="table table-bordered table-hover">
    <thead class="table-light">
      <tr>
        <th>Account No</th>
        <th>Name</th>
		
		+++
        <th>Type</th>
        <th>Amount</th>
        <th>Balance After</th>
        <th>Date & Time</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($result->num_rows > 0): while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?=htmlspecialchars($row['accountNo'])?></td>
        <td><?=htmlspecialchars($row['name'])?></td>
        <td class="<?=$row['type']=='withdraw'?'text-danger':'text-success'?>">
            <?=ucfirst($row['type'])?>
        </td>
        <td>₹<?=number_format($row['amount'],2)?></td>
        <td><b>₹<?=number_format($row['balance_after'],2)?></b></td>
        <td><?=date('d M Y h:i A', strtotime($row['txn_time']))?></td>
      </tr>
      <?php endwhile; else: ?>
      <tr><td colspan="6" class="text-center text-muted">No transactions found</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
</body>
</html>
