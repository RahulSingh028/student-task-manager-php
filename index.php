
<?php

// Database connection
$conn = new mysqli("localhost", "root", "", "tasks_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Add task
if (isset($_POST['add_task'])) {

    $task = trim($_POST['task_name']);

    if ($task !== "") {

        $stmt = $conn->prepare(
            "INSERT INTO tasks (task_name) VALUES (?)"
        );

        $stmt->bind_param("s", $task);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: index.php");
    exit();
}

// Delete task
if (isset($_POST['delete_task'])) {

    $id = (int) $_POST['task_id'];

    $stmt = $conn->prepare(
        "DELETE FROM tasks WHERE id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: index.php");
    exit();
}

// Fetch tasks
$result = $conn->query(
    "SELECT * FROM tasks ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Task Manager</title>

    <!-- Connect CSS -->
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h1>Student Task Manager</h1>

        <p class="subtitle">Organize your daily tasks easily</p>

        <!-- Add Task Form -->
        <form method="POST" class="task-form">

            <input
                type="text"
                name="task_name"
                placeholder="Enter your task"
                required
            >

            <button type="submit" name="add_task" class="add-btn">
                Add Task
            </button>

        </form>

        <h2>My Tasks</h2>

        <ul class="task-list">

            <?php while ($row = $result->fetch_assoc()) { ?>

                <li>

                    <span>
                        <?php echo htmlspecialchars($row['task_name']); ?>
                    </span>

                    <form method="POST">

                        <input
                            type="hidden"
                            name="task_id"
                            value="<?php echo $row['id']; ?>"
                        >

                        <button
                            type="submit"
                            name="delete_task"
                            class="delete-btn"
                        >
                            Delete
                        </button>

                    </form>

                </li>

            <?php } ?>

        </ul>

    </div>
<script src="script.js"></script>
</body>
</html>

<?php
$conn->close();
?>
