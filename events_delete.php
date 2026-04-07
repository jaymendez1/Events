<?php
$pageTitle = 'Delete event';
require_once 'connect.php';

$evCode = trim($_GET['evCode'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'])) {
    $evCode = trim($_POST['evCode'] ?? '');
    if ($evCode !== '') {
        $evCodeEsc = mysqli_real_escape_string($conn, $evCode);
        mysqli_query($conn, "DELETE FROM events WHERE evCode='$evCodeEsc'");
    }
    mysqli_close($conn);
    header('Location: events_search.php?deleted=1');
    exit;
}

require_once 'inc/header.php';
?>
<h1 class="h4 mb-3">Delete event</h1>
<?php if ($evCode === '') { ?>
    <p>Missing event code. <a href="events_search.php">Go to search</a>.</p>
<?php } else { ?>
    <p>Delete event <strong><?php echo htmlspecialchars($evCode); ?></strong>?</p>
    <p class="small text-muted">If other tables use this code, the database may block delete until those rows are removed.</p>
    <form method="post" action="events_delete.php">
        <input type="hidden" name="evCode" value="<?php echo htmlspecialchars($evCode); ?>">
        <button type="submit" name="confirm_delete" value="1" class="btn btn-danger">Yes, delete</button>
        <a href="events_search.php" class="btn btn-secondary">Cancel</a>
    </form>
<?php } ?>
<?php mysqli_close($conn); require_once 'inc/footer.php'; ?>
