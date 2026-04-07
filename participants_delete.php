<?php
$pageTitle = 'Delete participant';
require_once 'connect.php';

$partID = (int) ($_GET['partID'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
    $partID = (int) ($_POST['partID'] ?? 0);
    if ($partID > 0) {
        mysqli_query($conn, "DELETE FROM participants WHERE partID=$partID");
    }
    mysqli_close($conn);
    header('Location: participants_search.php?deleted=1');
    exit;
}

require_once 'inc/header.php';
?>
<h1 class="h4 mb-3">Delete participant</h1>
<?php if ($partID <= 0) { ?>
    <p>Missing ID. <a href="participants_search.php">Go to search</a>.</p>
<?php } else { ?>
    <p>Delete participant ID <strong><?php echo $partID; ?></strong>?</p>
    <p class="small text-muted">Registration rows for this person may be deleted if your database uses ON DELETE CASCADE.</p>
    <form method="post" action="participants_delete.php">
        <input type="hidden" name="partID" value="<?php echo $partID; ?>">
        <button type="submit" name="confirm_delete" value="1" class="btn btn-danger">Yes, delete</button>
        <a href="participants_search.php" class="btn btn-secondary">Cancel</a>
    </form>
<?php } ?>
<?php mysqli_close($conn); require_once 'inc/footer.php'; ?>
