<?php
$pageTitle = 'Add event';
require_once 'connect.php';

$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $evCode = trim($_POST['evCode'] ?? '');
    $evName = trim($_POST['evName'] ?? '');
    $evDate = trim($_POST['evDate'] ?? '');
    $evVenue = trim($_POST['evVenue'] ?? '');
    $evRFee = trim($_POST['evRFee'] ?? '0');

    if ($evCode === '' || $evName === '') {
        $err = 'Event code and name are required.';
    } else {
        $evCodeEsc = mysqli_real_escape_string($conn, $evCode);
        $evNameEsc = mysqli_real_escape_string($conn, $evName);
        $evVenueEsc = mysqli_real_escape_string($conn, $evVenue);
        $evDateVal = $evDate === '' ? 'NULL' : "'" . mysqli_real_escape_string($conn, $evDate) . "'";
        $evRFeeEsc = mysqli_real_escape_string($conn, $evRFee);

        $sql = "INSERT INTO events (evCode, evName, evDate, evVenue, evRFee) VALUES ('$evCodeEsc', '$evNameEsc', $evDateVal, '$evVenueEsc', '$evRFeeEsc')";
        if (mysqli_query($conn, $sql)) {
            $msg = 'Event saved.';
        } else {
            $err = 'Error: ' . mysqli_error($conn);
        }
    }
}

require_once 'inc/header.php';
?>
<h1 class="h4 mb-3">Add event</h1>
<?php if ($msg) { ?><div class="alert alert-success"><?php echo htmlspecialchars($msg); ?></div><?php } ?>
<?php if ($err) { ?><div class="alert alert-danger"><?php echo htmlspecialchars($err); ?></div><?php } ?>

<form method="post" action="events_add.php" class="card card-body">
    <div class="mb-2">
        <label class="form-label">Event code</label>
        <input type="text" name="evCode" class="form-control" required maxlength="20" value="<?php echo htmlspecialchars($_POST['evCode'] ?? ''); ?>">
    </div>
    <div class="mb-2">
        <label class="form-label">Event name</label>
        <input type="text" name="evName" class="form-control" required maxlength="200" value="<?php echo htmlspecialchars($_POST['evName'] ?? ''); ?>">
    </div>
    <div class="mb-2">
        <label class="form-label">Event date</label>
        <input type="date" name="evDate" class="form-control" value="<?php echo htmlspecialchars($_POST['evDate'] ?? ''); ?>">
    </div>
    <div class="mb-2">
        <label class="form-label">Venue</label>
        <input type="text" name="evVenue" class="form-control" maxlength="200" value="<?php echo htmlspecialchars($_POST['evVenue'] ?? ''); ?>">
    </div>
    <div class="mb-2">
        <label class="form-label">Registration fee (evRFee)</label>
        <input type="number" name="evRFee" class="form-control" step="0.01" min="0" value="<?php echo htmlspecialchars($_POST['evRFee'] ?? '0'); ?>">
    </div>
    <button type="submit" class="btn btn-primary">Save</button>
</form>
<?php mysqli_close($conn); require_once 'inc/footer.php'; ?>
