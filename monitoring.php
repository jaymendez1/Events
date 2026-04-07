<?php
$pageTitle = 'Events registration monitoring';
require_once 'connect.php';

$rows = [];
$cnt = 0;
$sumPaid = 0.0;
$totalDiscount = 0.0;
$filterName = '';
$didFilter = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['do_filter'])) {
    $didFilter = true;
    $filterName = trim($_POST['evName'] ?? '');
    $nameEsc = mysqli_real_escape_string($conn, $filterName);

    $sql = "SELECT e.evName,
                   CONCAT(p.partFname, ' ', p.partLname) AS fullName,
                   r.regDate,
                   r.regFpaid,
                   e.evRFee
            FROM registration r
            INNER JOIN participants p ON p.partID = r.partID
            INNER JOIN events e ON e.evCode = r.evCode
            WHERE e.evName LIKE '%$nameEsc%'
            ORDER BY r.regDate DESC, r.regCode DESC";

    $res = mysqli_query($conn, $sql);
    if ($res) {
        while ($r = mysqli_fetch_assoc($res)) {
            $rows[] = $r;
        }
    }

    $aggSql = "SELECT COUNT(*) AS cnt, COALESCE(SUM(r.regFpaid),0) AS sumPaid, COALESCE(SUM(e.evRFee),0) AS sumEvRFee
               FROM registration r
               INNER JOIN participants p ON p.partID = r.partID
               INNER JOIN events e ON e.evCode = r.evCode
               WHERE e.evName LIKE '%$nameEsc%'";
    $aggRes = mysqli_query($conn, $aggSql);
    if ($aggRes && $a = mysqli_fetch_assoc($aggRes)) {
        $cnt = (int) $a['cnt'];
        $sumPaid = (float) $a['sumPaid'];
        $sumEvRFee = (float) $a['sumEvRFee'];
        // Total discount amount = sum of event fees for rows minus sum of fees paid = SUM(evRFee) - SUM(regFpaid)
        $totalDiscount = $sumEvRFee - $sumPaid;
    }
}

require_once 'inc/header.php';
?>
<h1 class="h4 mb-3">Events registration monitoring</h1>
<p class="small text-muted">Enter part of an event name to list matching registration rows. Totals use SQL aggregates: COUNT, SUM(regFpaid), and total discounts as SUM(evRFee) minus that sum.</p>

<form method="post" class="card card-body mb-3">
    <div class="mb-2">
        <label class="form-label">Event name contains</label>
        <input type="text" name="evName" class="form-control" value="<?php echo htmlspecialchars($_POST['evName'] ?? ''); ?>">
    </div>
    <button type="submit" name="do_filter" value="1" class="btn btn-primary">Filter</button>
</form>

<?php if ($didFilter) { ?>
    <div class="card card-body mb-3 bg-white">
        <p class="mb-1"><strong>(a) Count</strong> (# of records): <?php echo $cnt; ?> — <code>COUNT(*)</code></p>
        <p class="mb-1"><strong>(b) Sum</strong> (total registration fees paid): <?php echo number_format($sumPaid, 2); ?> — <code>SUM(regFpaid)</code></p>
        <p class="mb-1"><strong>(c) Total amount of discounts</strong> (SUM(evRFee) − (b)): <?php echo number_format($totalDiscount, 2); ?> — <code>SUM(evRFee) - SUM(regFpaid)</code></p>
        <p class="mb-0 small text-muted">(c) is the total discount amount across the filtered rows (full event fee sum minus what was paid).</p>
    </div>

    <?php if (count($rows) === 0) { ?>
        <p>No rows for this filter.</p>
    <?php } else { ?>
    <table class="table table-bordered table-sm bg-white">
        <thead class="table-secondary">
            <tr>
                <th scope="col">Event name</th>
                <th scope="col">Participant's full name</th>
                <th scope="col">Registration date</th>
                <th scope="col">Registration fee paid</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $row) { ?>
            <tr>
                <td><?php echo htmlspecialchars($row['evName']); ?></td>
                <td><?php echo htmlspecialchars($row['fullName']); ?></td>
                <td><?php echo htmlspecialchars($row['regDate']); ?></td>
                <td><?php echo htmlspecialchars($row['regFpaid']); ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
    <?php } ?>
<?php } ?>

<?php mysqli_close($conn); require_once 'inc/footer.php'; ?>
