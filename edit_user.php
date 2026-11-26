<?php
session_start();
include('includes/db.php');

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'] ?? null;

if (!$id) {
    echo "User ID is missing.";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $course = $_POST['course'];
    $phone = $_POST['phone'];
    $year = $_POST['year'];
    $parent_name = $_POST['parent_name'];
    $parent_phone = $_POST['parent_phone'];
    $guardian = $_POST['guardian'];
    $guardian_phone = $_POST['guardian_phone'];
    $relationship = $_POST['relationship'];
    $address = $_POST['address'];

    $stmt = $conn->prepare("UPDATE users SET name = ?, course = ?, phone = ?, year = ?, parent_name = ?, parent_phone = ?, guardian = ?, guardian_phone = ?, relationship = ?, address = ? WHERE id = ?");
    $stmt->bind_param("ssssssssssi", $name, $course, $phone, $year, $parent_name, $parent_phone, $guardian, $guardian_phone, $relationship, $address, $id);
    $stmt->execute();

    header("Location: manage_users.php");
    exit();
} else {
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    if (!$user) {
        echo "User not found.";
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 700px;
            margin: 50px auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }
        h2 {
            text-align: center;
            color: #4B0082;
            margin-bottom: 25px;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        label {
            margin-top: 12px;
            font-weight: bold;
        }
        input[type="text"], input[type="number"] {
            padding: 10px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
        }
        input[type="submit"] {
            background-color: #4B0082;
            color: white;
            padding: 12px;
            margin-top: 25px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #3a006b;
        }
        .back-link {
            text-align: center;
            margin-top: 20px;
        }
        .back-link a {
            color: #4B0082;
            text-decoration: none;
        }
        .back-link a:hover {
            text-decoration: underline;
        }
        .error {
            color: red;
            font-size: 14px;
        }
    </style>
    <script>
        function validateForm() {
            const namePattern = /^[A-Za-z\s]+$/;
            const phonePattern = /^\d{10}$/;

            const fields = [
                { id: 'name', label: 'Name', pattern: namePattern },
                { id: 'course', label: 'Course', pattern: namePattern },
                { id: 'parent_name', label: 'Parent Name', pattern: namePattern },
                { id: 'guardian', label: 'Guardian', pattern: namePattern },
                { id: 'relationship', label: 'Relationship', pattern: namePattern },
                { id: 'phone', label: 'Phone', pattern: phonePattern },
                { id: 'parent_phone', label: 'Parent Phone', pattern: phonePattern },
                { id: 'guardian_phone', label: 'Guardian Phone', pattern: phonePattern }
            ];

            for (const field of fields) {
                const value = document.getElementById(field.id).value.trim();
                if (!field.pattern.test(value)) {
                    alert(`${field.label} is invalid.`);
                    document.getElementById(field.id).focus();
                    return false;
                }
            }

            return true;
        }
    </script>
</head>
<body>
    <div class="container">
        <h2>Edit User Details</h2>
        <form method="post" onsubmit="return validateForm();">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>

            <label for="phone">Phone:</label>
            <input type="text" id="phone" name="phone" value="<?= htmlspecialchars($user['phone']) ?>" required>

            <label for="course">Course:</label>
            <input type="text" id="course" name="course" value="<?= htmlspecialchars($user['course']) ?>" required>

            <label for="year">Year:</label>
            <input type="text" id="year" name="year" value="<?= htmlspecialchars($user['year']) ?>" required>

            <label for="parent_name">Parent Name:</label>
            <input type="text" id="parent_name" name="parent_name" value="<?= htmlspecialchars($user['parent_name']) ?>">

            <label for="parent_phone">Parent Phone:</label>
            <input type="text" id="parent_phone" name="parent_phone" value="<?= htmlspecialchars($user['parent_phone']) ?>">

            <label for="guardian">Guardian Name:</label>
            <input type="text" id="guardian" name="guardian" value="<?= htmlspecialchars($user['guardian']) ?>">

            <label for="guardian_phone">Guardian Phone:</label>
            <input type="text" id="guardian_phone" name="guardian_phone" value="<?= htmlspecialchars($user['guardian_phone']) ?>">

            <label for="relationship">Relationship:</label>
            <input type="text" id="relationship" name="relationship" value="<?= htmlspecialchars($user['relationship']) ?>">

            <label for="address">Address:</label>
            <input type="text" id="address" name="address" value="<?= htmlspecialchars($user['address']) ?>">

            <input type="submit" value="Update User">
        </form>
        <div class="back-link">
            <a href="manage_users.php">← Back to Manage Users</a>
        </div>
    </div>
</body>
</html>
