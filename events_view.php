<?php
$pageTitle = 'View events';
require_once 'connect.php';
require_once 'inc/header.php';

$sql = 'SELECT evCode, evName, evDate, evVenue, evRFee FROM events ORDER BY evDate DESC, evName';
$result = mysqli_query($conn, $sql);
?>
<h1 class="h4 mb-3">All events</h1>
<?php if ($result && mysqli_num_rows($result) > 0) { ?>
<table class="table table-bordered table-sm bg-white">
    <thead class="table-secondary">
        <tr>
            <th>Code</th>
            <th>Name</th>
            <th>Date</th>
            <th>Venue</th>
            <th>Registration fee</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo htmlspecialchars($row['evCode']); ?></td>
            <td><?php echo htmlspecialchars($row['evName']); ?></td>
            <td><?php echo htmlspecialchars($row['evDate']); ?></td>
            <td><?php echo htmlspecialchars($row['evVenue']); ?></td>
            <td><?php echo htmlspecialchars($row['evRFee']); ?></td>
        </tr>
        <?php } ?>
    </tbody>
</table>
<?php } else { ?>
<p>No events yet. <a href="events_add.php">Add an event</a>.</p>
<?php } ?>
<?php mysqli_close($conn); require_once 'inc/footer.php'; ?>
