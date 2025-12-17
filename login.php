<?php
session_start();
include("conn.php");

$message = "";

// ✅ Auto-fill from cookies if available
$cookie_email = $_COOKIE['email'] ?? "";
$cookie_role  = $_COOKIE['role'] ?? "";
$cookie_name  = $_COOKIE['name'] ?? "";
$remember_checked = ($cookie_email || $cookie_name || $cookie_role) ? true : false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role     = $_POST['role'];
    $email    = trim($_POST['email']);
    $name     = trim($_POST['name']);
    $password = $_POST['password'];
    $remember = isset($_POST['remember']);

    // Basic Validation
    if (empty($role) || empty($email) || empty($password) || empty($name)) {
        $message = "⚠️ All fields are required.";
    } else {

        // Role-based Table
        if ($role === "student") {
            $table = "student";
        } elseif ($role === "faculty") {
            $table = "faculty";
        } elseif ($role === "admin") {
            $table = "admin";
        } else {
            $message = "❌ Invalid role selected.";
            $table = "";
        }

        if ($table) {
            // ✅ Check if User Exists
            $stmt = $conn->prepare("SELECT * FROM $table WHERE email=? LIMIT 1");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();
            $stmt->close();

            // 🚀 Auto Register if not found
            if (!$user) {

                if ($role === "faculty") {
                    // ✅ Insert with empty default fields (Faculty)
                    $stmt = $conn->prepare("
                        INSERT INTO faculty (name, email, password, phone, qualification, designation, department, profile_image)
                        VALUES (?, ?, ?, '', '', '', '', '')
                    ");
                    $stmt->bind_param("sss", $name, $email, $password);
                } else {
                    // 🧍 Student/Admin basic insert
                    $stmt = $conn->prepare("INSERT INTO $table (name, email, password) VALUES (?, ?, ?)");
                    $stmt->bind_param("sss", $name, $email, $password);
                }

                $stmt->execute();
                $user_id = $stmt->insert_id;
                $stmt->close();

                // Create user array manually after insert
                $user = [
                    'id' => $user_id,
                    'name' => $name,
                    'email' => $email,
                    'phone' => '',
                    'qualification' => '',
                    'designation' => '',
                    'department' => '',
                    'profile_image' => ''
                ];
            }

            // ================== SESSION SET ==================
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['role']      = $role;
            $_SESSION['email']     = $user['email'];
            $_SESSION['phone']     = $user['phone'] ?? null;
            $_SESSION['image']     = $user['profile_image'] ?? null;
            $_SESSION['name']      = $user['name'];

            if ($role === "faculty") {
                $_SESSION['qualification'] = $user['qualification'] ?? null;
                $_SESSION['designation']   = $user['designation'] ?? null;
                $_SESSION['department']    = $user['department'] ?? null;
            }

            // ✅ Remember Me Cookies
            if ($remember) {
                setcookie("email", $email, time() + (86400 * 7), "/");
                setcookie("role", $role, time() + (86400 * 7), "/");
                setcookie("name", $name, time() + (86400 * 7), "/");
            } else {
                setcookie("email", "", time() - 3600, "/");
                setcookie("role", "", time() - 3600, "/");
                setcookie("name", "", time() - 3600, "/");
            }

            // ✅ Redirect By Role
            if ($role === "admin") {
                header("Location: admin/dashboard.php");
            } elseif ($role === "faculty") {
                header("Location: faculty/dashboard.php?id=" . $user['id']);
            } else {
                header("Location: student/dashboard.php");
            }
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
  <div class="w-full max-w-md bg-white p-8 rounded-2xl shadow-lg relative">

    <!-- Home Button -->
    <a href="index.php" class="absolute top-4 left-4 flex items-center text-gray-700 hover:text-blue-600">
      <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2h-4a2 2 0 0 1-2-2v-6H9v6a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V9z"/>
      </svg>
      Home
    </a>

    <h2 class="text-2xl font-bold text-center mb-6">Login</h2>

    <?php if (!empty($message)): ?>
      <div class="mb-4 p-3 text-sm text-white rounded bg-red-500">
        <?= $message ?>
      </div>
    <?php endif; ?>

    <form method="POST" class="space-y-4">
      <div>
        <label class="block text-gray-700">Role</label>
        <select name="role" required class="w-full p-2 border rounded focus:ring-2 focus:ring-blue-500">
          <option value="">-- Select Role --</option>
          <option value="admin" <?= ($cookie_role === "admin") ? "selected" : "" ?>>Admin</option>
          <option value="faculty" <?= ($cookie_role === "faculty") ? "selected" : "" ?>>Faculty</option>
          <option value="student" <?= ($cookie_role === "student") ? "selected" : "" ?>>Student</option>
        </select>
      </div>

      <div>
        <label class="block text-gray-700">Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($cookie_name) ?>" required class="w-full p-2 border rounded focus:ring-2 focus:ring-blue-500">
      </div>

      <div>
        <label class="block text-gray-700">Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($cookie_email) ?>" required class="w-full p-2 border rounded focus:ring-2 focus:ring-blue-500">
      </div>

      <div>
        <label class="block text-gray-700">Password</label>
        <input type="password" name="password" required class="w-full p-2 border rounded focus:ring-2 focus:ring-blue-500">
      </div>

      <div class="flex items-center">
        <input type="checkbox" name="remember" id="remember" class="mr-2" <?= $remember_checked ? "checked" : "" ?>>
        <label for="remember" class="text-gray-700">Remember Me</label>
      </div>

      <button type="submit" class="w-full bg-blue-600 text-white p-2 rounded-lg hover:bg-blue-700 transition">Login</button>
    </form>

    <p class="mt-4 text-center text-gray-600">
      Don’t have an account? <a href="register.php" class="text-blue-600 hover:underline">Register</a>
    </p>
  </div>
</body>
</html>