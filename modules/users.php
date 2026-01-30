<?php
include("../config.php");
if($_SESSION['role'] != 'admin'){ die("Access Denied."); }

// --- Add User ---
if(isset($_POST['add'])){
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    $stmt=$conn->prepare("INSERT INTO users(username,password,role,created_at) VALUES(?,?,?,NOW())");
    $stmt->bind_param("sss",$username,$password,$role);
    $stmt->execute();
    $stmt->close();
}

// --- Update User ---
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $username = $_POST['username'];
    $role = $_POST['role'];
    $password = $_POST['password'];

    if(!empty($password)){
        $password = password_hash($password, PASSWORD_DEFAULT);
        $stmt=$conn->prepare("UPDATE users SET username=?, role=?, password=? WHERE id=?");
        $stmt->bind_param("sssi",$username,$role,$password,$id);
    } else {
        $stmt=$conn->prepare("UPDATE users SET username=?, role=? WHERE id=?");
        $stmt->bind_param("ssi",$username,$role,$id);
    }
    $stmt->execute();
    $stmt->close();
}

// --- Delete User ---
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM users WHERE id=$id");
}

// --- Fetch Users ---
$users = $conn->query("SELECT * FROM users");
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Management</title>
    <link rel="stylesheet" href="../assets/style.css">
    <style>
        .user-container {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 20px;
            margin-top: 20px;
        }
        .card {
            background: #fff;
            border-radius: 10px;
            padding: 15px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }
        th {
            background: #f4f4f4;
        }
        input, select {
            padding: 6px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }
        .btn {
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
            cursor: pointer;
        }
        .btn.save { background: #3498db; color: #fff; }
        .btn.delete { background: #e74c3c; color: #fff; }
        .btn.add { background: #27ae60; color: #fff; width: 100%; display: block; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="brand">POS System</div>
        <div class="user">
          Hello, <?= $_SESSION['user']; ?> (<?= $_SESSION['role']; ?>) | 
          <a href="../logout.php">Logout</a>
        </div>
    </div>

    <div class="wrapper">
        <div class="sidebar">
            <a href="../dashboard.php">🏠 Dashboard</a>
            <a href="products.php">📦 Products</a>
            <a href="pos.php">🛒 POS</a>
            <a href="sales.php">🧾 Sales</a>
            <a href="users.php" class="active">👥 Manage Users</a>
        </div>

        <main class="content">
            <h2 class="page-title">👥 User Management</h2>

            <div class="user-container">
                <!-- Users Table -->
                <div class="card">
                    <h3>Registered Users</h3>
                    <table>
                        <tr>
                            <th>ID</th><th>Username</th><th>Role</th><th>Created</th><th>Action</th>
                        </tr>
                        <?php while($u=$users->fetch_assoc()){ ?>
                        <tr>
                            <form method="post">
                                <td><?= $u['id'] ?><input type="hidden" name="id" value="<?= $u['id'] ?>"></td>
                                <td><input type="text" name="username" value="<?= $u['username'] ?>"></td>
                                <td>
                                    <select name="role">
                                        <option value="staff" <?= $u['role']=="staff"?"selected":"" ?>>Staff</option>
                                        <option value="admin" <?= $u['role']=="admin"?"selected":"" ?>>Admin</option>
                                    </select>
                                </td>
                                <td><?= $u['created_at'] ?></td>
                                <td>
                                    <input type="password" name="password" placeholder="New Password">
                                    <button type="submit" name="update" class="btn save">💾 Save</button>
                                    <a href="users.php?delete=<?= $u['id'] ?>" class="btn delete" onclick="return confirm('Delete user?')">🗑 Delete</a>
                                </td>
                            </form>
                        </tr>
                        <?php } ?>
                    </table>
                </div>

                <!-- Add User Form -->
                <div class="card">
                    <h3>Add New User</h3>
                    <form method="post">
                        <input type="text" name="username" placeholder="Username" required>
                        <input type="password" name="password" placeholder="Password" required>
                        <select name="role">
                            <option value="staff">Staff</option>
                            <option value="admin">Admin</option>
                        </select>
                        <button type="submit" name="add" class="btn add">➕ Add User</button>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
