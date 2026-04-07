<?php
$pageTitle = 'Register participant to event';
require_once 'connect.php';

$msg = '';
$err = '';
$calcNote = '';

$partsRes = mysqli_query($conn, 'SELECT partID, partFname, partLname, partDrate FROM participants ORDER BY partLname, partFname');
$eventsRes = mysqli_query($conn, 'SELECT evCode, evName, evRFee FROM events ORDER BY evName');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $partID = (int) ($_POST['partID'] ?? 0);
    $evCode = trim($_POST['evCode'] ?? '');
    $regDate = trim($_POST['regDate'] ?? '');
    $regPmode = trim($_POST['regPmode'] ?? 'cash');
    $calcOnly = isset($_POST['calc_only']);

    if ($partID <= 0 || $evCode === '') {
        $err = 'Choose a participant and an event.';
    } elseif ($regDate === '') {
        $err = 'Registration date is required.';
    } elseif ($regPmode !== 'card' && $regPmode !== 'cash') {
        $err = 'Payment mode must be card or cash.';
    } else {
        $evCodeEsc = mysqli_real_escape_string($conn, $evCode);
        $evRow = mysqli_fetch_assoc(mysqli_query($conn, "SELECT evRFee FROM events WHERE evCode='$evCodeEsc' LIMIT 1"));
        $pRow = mysqli_fetch_assoc(mysqli_query($conn, "SELECT partDrate FROM participants WHERE partID=$partID LIMIT 1"));

        if (!$evRow || !$pRow) {
            $err = 'Could not load event or participant.';
        } else {
            $evRFee = (float) $evRow['evRFee'];
            $partDrate = (float) $pRow['partDrate'];
            $regFpaid = $evRFee - $partDrate;

            if ($calcOnly) {
                $calcNote = 'Fee to pay after discount: ' . number_format($regFpaid, 2) . ' (event fee ' . number_format($evRFee, 2) . ' minus discount rate ' . number_format($partDrate, 2) . ').';
            } else {
                // Check first if this participant is already registered for this event
                $checkSql = "SELECT regCode FROM registration WHERE partID=$partID AND evCode='$evCodeEsc' LIMIT 1";
                $checkRes = mysqli_query($conn, $checkSql);
                if ($checkRes && mysqli_num_rows($checkRes) > 0) {
                    $err = 'This participant is already registered for this event.';
                } else {
                    $regDateEsc = mysqli_real_escape_string($conn, $regDate);
                    $modeEsc = mysqli_real_escape_string($conn, $regPmode);
                    $fpaidEsc = mysqli_real_escape_string($conn, (string) $regFpaid);
                    $sql = "INSERT INTO registration (partID, evCode, regDate, regFpaid, regPmode) VALUES ($partID, '$evCodeEsc', '$regDateEsc', '$fpaidEsc', '$modeEsc')";
                    if (mysqli_query($conn, $sql)) {
                        $msg = 'Registration saved. Fee paid (stored): ' . number_format($regFpaid, 2) . '.';
                    } else {
                        $err = 'Could not save registration.';
                    }
                }
            }
        }
    }
}

require_once 'inc/header.php';
?>
<h1 class="h4 mb-3">Register participant to event</h1>
<?php if ($msg) { ?><div class="alert alert-success"><?php echo htmlspecialchars($msg); ?></div><?php } ?>
<?php if ($err) { ?><div class="alert alert-danger"><?php echo htmlspecialchars($err); ?></div><?php } ?>
<?php if ($calcNote) { ?><div class="alert alert-info"><?php echo htmlspecialchars($calcNote); ?></div><?php } ?>

<form method="post" action="registration_register.php" class="card card-body">
    <div class="mb-2">
        <label class="form-label">Participant</label>
        <select name="partID" class="form-select" required>
            <option value="">-- select --</option>
            <?php
            if ($partsRes) {
                mysqli_data_seek($partsRes, 0);
                while ($p = mysqli_fetch_assoc($partsRes)) {
            ?>
            <option value="<?php echo (int) $p['partID']; ?>"><?php echo htmlspecialchars($p['partLname'] . ', ' . $p['partFname'] . ' (ID ' . $p['partID'] . ', discount ' . $p['partDrate'] . ')'); ?></option>
            <?php } } ?>
        </select>
    </div>
    <div class="mb-2">
        <label class="form-label">Event</label>
        <select name="evCode" class="form-select" required>
            <option value="">-- select --</option>
            <?php
            if ($eventsRes) {
                mysqli_data_seek($eventsRes, 0);
                while ($e = mysqli_fetch_assoc($eventsRes)) {
            ?>
            <option value="<?php echo htmlspecialchars($e['evCode']); ?>"><?php echo htmlspecialchars($e['evName'] . ' (' . $e['evCode'] . ', fee ' . $e['evRFee'] . ')'); ?></option>
            <?php } } ?>
        </select>
    </div>
    <div class="mb-2">
        <label class="form-label">Registration date</label>
        <input type="date" name="regDate" class="form-control" required value="<?php echo htmlspecialchars($_POST['regDate'] ?? date('Y-m-d')); ?>">
    </div>
    <div class="mb-2">
        <label class="form-label">Payment mode (regPmode)</label>
        <select name="regPmode" class="form-select">
            <option value="cash" <?php echo (($_POST['regPmode'] ?? 'cash') === 'cash') ? 'selected' : ''; ?>>cash</option>
            <option value="card" <?php echo (($_POST['regPmode'] ?? '') === 'card') ? 'selected' : ''; ?>>card</option>
        </select>
    </div>
    <div class="mb-2">
        <button type="submit" name="calc_only" value="1" class="btn btn-outline-secondary">Calculate fee only</button>
        <button type="submit" class="btn btn-primary">Save registration</button>
    </div>
</form>
<?php mysqli_close($conn); require_once 'inc/footer.php'; ?>
