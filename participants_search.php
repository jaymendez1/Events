<?php
$pageTitle = 'Search participants';
require_once 'connect.php';

$rows = [];
$searched = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['do_search'])) {
    $searched = true;
    $q = trim($_POST['q'] ?? '');
    $qEsc = mysqli_real_escape_string($conn, $q);
    $sql = "SELECT partID, partFname, partLname, partDrate FROM participants WHERE partFname LIKE '%$qEsc%' OR partLname LIKE '%$qEsc%' OR CAST(partID AS CHAR) LIKE '%$qEsc%' ORDER BY partLname, partFname";
    $res = mysqli_query($conn, $sql);
    if ($res) {
        while ($r = mysqli_fetch_assoc($res)) {
            $rows[] = $r;
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['do_update'])) {
    $partID = (int) ($_POST['partID'] ?? 0);
    $partFname = trim($_POST['partFname'] ?? '');
    $partLname = trim($_POST['partLname'] ?? '');
    $partDrate = trim($_POST['partDrate'] ?? '0');
    if ($partID > 0 && $partFname !== '' && $partLname !== '') {
        $fn = mysqli_real_escape_string($conn, $partFname);
        $ln = mysqli_real_escape_string($conn, $partLname);
        $dr = mysqli_real_escape_string($conn, $partDrate);
        mysqli_query($conn, "UPDATE participants SET partFname='$fn', partLname='$ln', partDrate='$dr' WHERE partID=$partID");
    }
    header('Location: participants_search.php?updated=1');
    exit;
}

require_once 'inc/header.php';
?>
<h1 class="h4 mb-3">Search, update, delete participants</h1>
<?php if (!empty($_GET['updated'])) { ?><div class="alert alert-success">Update saved.</div><?php } ?>
<?php if (!empty($_GET['deleted'])) { ?><div class="alert alert-success">Participant deleted.</div><?php } ?>

<form method="post" class="card card-body mb-3">
    <p class="mb-2">Search by first name, last name, or ID:</p>
    <div class="input-group">
        <input type="text" name="q" class="form-control" value="<?php echo htmlspecialchars($_POST['q'] ?? ''); ?>">
        <button type="submit" name="do_search" value="1" class="btn btn-outline-primary">Search</button>
    </div>
</form>

<?php if ($searched) { ?>
    <?php if (count($rows) === 0) { ?>
        <p>No matches.</p>
    <?php } else { ?>
        <?php foreach ($rows as $row) { ?>
        <form method="post" class="border rounded p-3 mb-3 bg-white">
            <input type="hidden" name="partID" value="<?php echo (int) $row['partID']; ?>">
            <div class="row g-2">
                <div class="col-md-1">
                    <label class="form-label small">ID</label>
                    <input type="text" class="form-control form-control-sm" value="<?php echo (int) $row['partID']; ?>" readonly>
                </div>
                <div class="col-md-3">
                    <label class="form-label small">First name</label>
                    <input type="text" name="partFname" class="form-control form-control-sm" required value="<?php echo htmlspecialchars($row['partFname']); ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Last name</label>
                    <input type="text" name="partLname" class="form-control form-control-sm" required value="<?php echo htmlspecialchars($row['partLname']); ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Discount rate</label>
                    <input type="number" name="partDrate" class="form-control form-control-sm" step="0.01" value="<?php echo htmlspecialchars($row['partDrate']); ?>">
                </div>
            </div>
            <div class="mt-2">
                <button type="submit" name="do_update" value="1" class="btn btn-sm btn-primary">Update this participant</button>
                <a href="participants_delete.php?partID=<?php echo (int) $row['partID']; ?>" class="btn btn-sm btn-outline-danger">Delete</a>
            </div>
        </form>
        <?php } ?>
    <?php } ?>
<?php } ?>

<?php mysqli_close($conn); require_once 'inc/footer.php'; ?>
