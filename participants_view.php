<?php
$pageTitle = 'View participants';
require_once 'connect.php';
require_once 'inc/header.php';

$sql = 'SELECT partID, partFname, partLname, partDrate FROM participants ORDER BY partLname, partFname';
$result = mysqli_query($conn, $sql);
?>
<h1 class="h4 mb-3">All participants</h1>
<?php if ($result && mysqli_num_rows($result) > 0) { ?>
<table class="table table-bordered table-sm bg-white">
    <thead class="table-secondary">
        <tr>
            <th>ID</th>
            <th>First name</th>
            <th>Last name</th>
            <th>Discount rate</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo (int) $row['partID']; ?></td>
            <td><?php echo htmlspecialchars($row['partFname']); ?></td>
            <td><?php echo htmlspecialchars($row['partLname']); ?></td>
            <td><?php echo htmlspecialchars($row['partDrate']); ?></td>
        </tr>
        <?php } ?>
    </tbody>
</table>
<?php } else { ?>
<p>No participants yet. <a href="participants_add.php">Add a participant</a>.</p>
<?php } ?>
<?php mysqli_close($conn); require_once 'inc/footer.php'; ?>
