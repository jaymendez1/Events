<?php
$pageTitle = 'Add participant';
require_once 'connect.php';

$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $partFname = trim($_POST['partFname'] ?? '');
    $partLname = trim($_POST['partLname'] ?? '');
    $partDrate = trim($_POST['partDrate'] ?? '0');

    if ($partFname === '' || $partLname === '') {
        $err = 'First name and last name are required.';
    } else {
        $fn = mysqli_real_escape_string($conn, $partFname);
        $ln = mysqli_real_escape_string($conn, $partLname);
        $dr = mysqli_real_escape_string($conn, $partDrate);
        $sql = "INSERT INTO participants (partFname, partLname, partDrate) VALUES ('$fn', '$ln', '$dr')";
        if (mysqli_query($conn, $sql)) {
            $msg = 'Participant saved.';
        } else {
            $err = 'Error: ' . mysqli_error($conn);
        }
    }
}

require_once 'inc/header.php';
?>
<h1 class="h4 mb-3">Add participant</h1>
<?php if ($msg) { ?><div class="alert alert-success"><?php echo htmlspecialchars($msg); ?></div><?php } ?>
<?php if ($err) { ?><div class="alert alert-danger"><?php echo htmlspecialchars($err); ?></div><?php } ?>

<form method="post" action="participants_add.php" class="card card-body">
    <div class="mb-2">
        <label class="form-label">First name</label>
        <input type="text" name="partFname" class="form-control" required maxlength="100" value="<?php echo htmlspecialchars($_POST['partFname'] ?? ''); ?>">
    </div>
    <div class="mb-2">
        <label class="form-label">Last name</label>
        <input type="text" name="partLname" class="form-control" required maxlength="100" value="<?php echo htmlspecialchars($_POST['partLname'] ?? ''); ?>">
    </div>
    <div class="mb-2">
        <label class="form-label">Discount rate (partDrate)</label>
        <input type="number" name="partDrate" class="form-control" step="0.01" min="0" value="<?php echo htmlspecialchars($_POST['partDrate'] ?? '0'); ?>">
        <p class="small text-muted mb-0">This amount is subtracted from the event registration fee when registering.</p>
    </div>
    <button type="submit" class="btn btn-primary">Save</button>
</form>
<?php mysqli_close($conn); require_once 'inc/footer.php'; ?>
