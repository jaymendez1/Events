<?php
$pageTitle = 'Registration records';
require_once 'connect.php';
require_once 'inc/header.php';

$sql = "SELECT r.regCode, r.regDate, r.regFpaid, r.regPmode, p.partFname, p.partLname, e.evName, e.evCode, e.evRFee
        FROM registration r
        INNER JOIN participants p ON p.partID = r.partID
        INNER JOIN events e ON e.evCode = r.evCode
        ORDER BY r.regDate DESC, r.regCode DESC";

$result = mysqli_query($conn, $sql);

$aggSql = "SELECT COUNT(*) AS cnt, COALESCE(SUM(r.regFpaid), 0) AS sumPaid, COALESCE(SUM(e.evRFee), 0) AS sumEventFee
           FROM registration r
           INNER JOIN events e ON e.evCode = r.evCode";
$aggRes = mysqli_query($conn, $aggSql);
$cnt = 0;
$sumPaid = 0.00;
$totalDiscount = 0.00;
if ($aggRes && $agg = mysqli_fetch_assoc($aggRes)) {
    $cnt = (int) $agg['cnt'];
    $sumPaid = (float) $agg['sumPaid'];
    $totalDiscount = (float) $agg['sumEventFee'] - $sumPaid;
}
?>
<h1 class="h4 mb-3">Registration records (newest first)</h1>
<div class="card card-body mb-3 bg-white">
    <p class="mb-1"><strong>Number of records:</strong> <?php echo $cnt; ?></p>
    <p class="mb-1"><strong>Total registration fees paid:</strong> <?php echo number_format($sumPaid, 2); ?></p>
    <p class="mb-0"><strong>Total amount of discount:</strong> <?php echo number_format($totalDiscount, 2); ?></p>
</div>

<?php if ($result && mysqli_num_rows($result) > 0) { ?>
<table class="table table-bordered table-sm bg-white">
    <thead class="table-secondary">
        <tr>
            <th>Reg #</th>
            <th>Date</th>
            <th>Participant</th>
            <th>Event</th>
            <th>Fee paid</th>
            <th>Mode</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo (int) $row['regCode']; ?></td>
            <td><?php echo htmlspecialchars($row['regDate']); ?></td>
            <td><?php echo htmlspecialchars($row['partFname'] . ' ' . $row['partLname']); ?></td>
            <td><?php echo htmlspecialchars($row['evName']); ?></td>
            <td><?php echo htmlspecialchars($row['regFpaid']); ?></td>
            <td><?php echo htmlspecialchars($row['regPmode']); ?></td>
        </tr>
        <?php } ?>
    </tbody>
</table>
<?php } else { ?>
<p>No registration records yet.</p>
<?php } ?>

<?php mysqli_close($conn); require_once 'inc/footer.php'; ?>
