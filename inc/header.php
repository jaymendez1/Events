<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) : 'Event System'; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="bg-primary text-white p-3 rounded mb-4">
        <p class="mb-2 fw-bold"><a href="index.php" class="text-white text-decoration-none">Home</a></p>
        <p class="mb-1 small">Events:
            <a href="events_view.php" class="text-white">View</a> |
            <a href="events_add.php" class="text-white">Add</a> |
            <a href="events_search.php" class="text-white">Search / Update / Delete</a>
        </p>
        <p class="mb-1 small">Participants:
            <a href="participants_view.php" class="text-white">View</a> |
            <a href="participants_add.php" class="text-white">Add</a> |
            <a href="participants_search.php" class="text-white">Search / Update / Delete</a>
        </p>
        <p class="mb-1 small">Registration:
            <a href="registration_register.php" class="text-white">Register</a> |
            <a href="registration_list.php" class="text-white">List</a>
        </p>
    </div>
