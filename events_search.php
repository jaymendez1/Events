<?php
$pageTitle = 'Search events';
require_once 'connect.php';

$rows = [];
$searched = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['do_search'])) {
    $searched = true;
    $q = trim($_POST['q'] ?? '');
    $qEsc = mysqli_real_escape_string($conn, $q);
    $sql = "SELECT evCode, evName, evDate, evVenue, evRFee FROM events WHERE evName LIKE '%$qEsc%' OR evCode LIKE '%$qEsc%' ORDER BY evName";
    $res = mysqli_query($conn, $sql);
    if ($res) {
        while ($r = mysqli_fetch_assoc($res)) {
            $rows[] = $r;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['do_update'])) {
    $evCodeOld = trim($_POST['evCodeOld'] ?? '');
    $evCodeNew = trim($_POST['evCode'] ?? '');
    $evName = trim($_POST['evName'] ?? '');
    $evDate = trim($_POST['evDate'] ?? '');
    $evVenue = trim($_POST['evVenue'] ?? '');
    $evRFee = trim($_POST['evRFee'] ?? '0');
    if ($evCodeOld !== '' && $evCodeNew !== '') {
        $oldEsc = mysqli_real_escape_string($conn, $evCodeOld);
        $newEsc = mysqli_real_escape_string($conn, $evCodeNew);
        $evNameEsc = mysqli_real_escape_string($conn, $evName);
        $evVenueEsc = mysqli_real_escape_string($conn, $evVenue);
        $evDateVal = $evDate === '' ? 'NULL' : "'" . mysqli_real_escape_string($conn, $evDate) . "'";
        $evRFeeEsc = mysqli_real_escape_string($conn, $evRFee);
        $sql = "UPDATE events SET evCode='$newEsc', evName='$evNameEsc', evDate=$evDateVal, evVenue='$evVenueEsc', evRFee='$evRFeeEsc' WHERE evCode='$oldEsc'";
        if (mysqli_query($conn, $sql)) {
            header('Location: events_search.php?updated=1');
        } else {
            header('Location: events_search.php?err=1');
        }
        exit;
    }
    header('Location: events_search.php?updated=1');
    exit;
}

require_once 'inc/header.php';
?>
<h1 class="h4 mb-3">Search, update, delete events</h1>
<?php if (!empty($_GET['updated'])) { ?><div class="alert alert-success">Update saved.</div><?php } ?>
<?php if (!empty($_GET['deleted'])) { ?><div class="alert alert-success">Event deleted.</div><?php } ?>
<?php if (!empty($_GET['err'])) { ?><div class="alert alert-danger">Update failed. The new event code might already be used by another event.</div><?php } ?>

<form method="post" class="card card-body mb-3">
    <p class="mb-2">Search by event name or code:</p>
    <div class="input-group">
        <input type="text" name="q" class="form-control" value="<?php echo htmlspecialchars($_POST['q'] ?? ''); ?>">
        <button type="submit" name="do_search" value="1" class="btn btn-outline-primary">Search</button>
    </div>
</form>

<?php if ($searched) { ?>
    <?php if (count($rows) === 0) { ?>
        <p>No matches.</p>
    <?php } else { ?>
        <p class="small text-muted">Edit a row and click Update for that row. To delete only, use Delete link.</p>
        <?php foreach ($rows as $row) { ?>
        <form method="post" class="border rounded p-3 mb-3 bg-white">
            <input type="hidden" name="evCodeOld" value="<?php echo htmlspecialchars($row['evCode']); ?>">
            <div class="row g-2">
                <div class="col-md-2">
                    <label class="form-label small">Event code</label>
                    <input type="text" name="evCode" class="form-control form-control-sm" required maxlength="20" value="<?php echo htmlspecialchars($row['evCode']); ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Name</label>
                    <input type="text" name="evName" class="form-control form-control-sm" required value="<?php echo htmlspecialchars($row['evName']); ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Date</label>
                    <input type="date" name="evDate" class="form-control form-control-sm" value="<?php echo htmlspecialchars($row['evDate']); ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Venue</label>
                    <input type="text" name="evVenue" class="form-control form-control-sm" value="<?php echo htmlspecialchars($row['evVenue']); ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Reg. fee</label>
                    <input type="number" name="evRFee" class="form-control form-control-sm" step="0.01" value="<?php echo htmlspecialchars($row['evRFee']); ?>">
                </div>
            </div>
            <div class="mt-2">
                <button type="submit" name="do_update" value="1" class="btn btn-sm btn-primary">Update this event</button>
                <a href="events_delete.php?evCode=<?php echo urlencode($row['evCode']); ?>" class="btn btn-sm btn-outline-danger">Delete</a>
            </div>
        </form>
        <?php } ?>
    <?php } ?>
<?php } ?>

<?php mysqli_close($conn); require_once 'inc/footer.php'; ?>
