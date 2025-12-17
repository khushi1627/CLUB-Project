<?php
session_start();
include("./conn.php"); // Database connection

$message = "";
$success = false; // To track success

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = $_POST['role'];
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Role-specific fields
    $phone = $_POST['phone'] ?? null;
    $designation = $_POST['designation'] ?? null;
    $qualification = $_POST['qualification'] ?? null;
    $department = $_POST['department'] ?? null;
    $year = $_POST['year'] ?? null;
    $class = $_POST['class'] ?? null;
    $roll = $_POST['roll'] ?? null;

    // === Validation ===
    if (empty($role) || empty($name) || empty($email) || empty($password)) {
        $message = "⚠ All required fields must be filled.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "⚠ Invalid email format.";
    } elseif ($password !== $confirm_password) {
        $message = "⚠ Passwords do not match.";
    } elseif (!empty($phone) && !preg_match("/^[0-9]{10}$/", $phone)) {
        $message = "⚠ Phone must be 10 digits.";
    } else {
        // Handle Image Upload (optional)
        $imagePath = null;
        if (!empty($_FILES['image']['name'])) {
            $uploadDir = "uploads/";
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $allowedTypes = ['jpg','jpeg','png','gif'];
            $fileExt = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            if(!in_array($fileExt, $allowedTypes)){
                $message = "⚠ Only JPG, JPEG, PNG, GIF allowed for image.";
            } elseif($_FILES['image']['size'] > 2*1024*1024) {
                $message = "⚠ Image must be less than 2MB.";
            } else {
                $fileName = time() . "_" . basename($_FILES["image"]["name"]);
                $targetFile = $uploadDir . $fileName;

                if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
                    $imagePath = $targetFile;
                } else {
                    $message = "❌ Failed to upload image.";
                }
            }
        }

        if(empty($message)) {
            // Select correct table
            if ($role === "admin") {
                $table = "admin";
                $check = $conn->prepare("SELECT id FROM admin WHERE email=? LIMIT 1");
                $check->bind_param("s",$email);
            } elseif ($role === "faculty") {
                $table = "faculty";
                $check = $conn->prepare("SELECT id FROM faculty WHERE email=? LIMIT 1");
                $check->bind_param("s",$email);
            } else { // student
                $table = "student";
                $check = $conn->prepare("SELECT id FROM student WHERE email=? LIMIT 1");
                $check->bind_param("s",$email);
            }

            $check->execute();
            $check->store_result();
            if($check->num_rows > 0){
                $message = "⚠ Email already registered in $role.";
            } else {
                // Insert user (plain password)
                if ($role === "admin") {
                    $stmt = $conn->prepare("INSERT INTO admin (name,email,phone,designation,password,profile_image) VALUES (?,?,?,?,?,?)");
                    $stmt->bind_param("ssssss",$name,$email,$phone,$designation,$password,$imagePath);
                } elseif ($role === "faculty") {
                    $stmt = $conn->prepare("INSERT INTO faculty (name,email,phone,qualification,designation,department,password,profile_image) VALUES (?,?,?,?,?,?,?,?)");
                    $stmt->bind_param("ssssssss",$name,$email,$phone,$qualification,$designation,$department,$password,$imagePath);
                } else {
                    $stmt = $conn->prepare("INSERT INTO student (name,roll,email,phone,department,year,class,password,profile_image) VALUES (?,?,?,?,?,?,?,?,?)");
                    $stmt->bind_param("sssssssss",$name,$roll,$email,$phone,$department,$year,$class,$password,$imagePath);
                }

                if($stmt->execute()){
                    $success = true;
                    $message = "🎉 Registration successful! Redirecting to login...";
                } else {
                    $message = "❌ Error while registering. Try again.";
                }
                $stmt->close();
            }
            $check->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registration</title>
<script src="https://cdn.tailwindcss.com"></script>
<script>
function toggleFields() {
    let role = document.getElementById("role").value;
    document.querySelectorAll(".role-specific").forEach(el => el.style.display="none");
    if(role){
        document.querySelectorAll(".role-"+role).forEach(el => el.style.display="block");
    }
}
</script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen" onload="toggleFields()">

<div class="w-full max-w-lg bg-white p-8 rounded-2xl shadow-lg">
<h2 class="text-2xl font-bold text-center mb-6">Register</h2>

<?php if(!empty($message)): ?>
<div class="mb-4 p-3 text-sm text-white rounded <?= $success?'bg-green-500':'bg-red-500' ?>">
<?= $message ?>
</div>
<?php if($success): ?>
<script>setTimeout(function(){ window.location.href='login.php'; },2000);</script>
<?php endif; ?>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" class="space-y-4">
<div>
<label class="block text-gray-700">Role <span class="text-red-500">*</span></label>
<select name="role" id="role" onchange="toggleFields()" required class="w-full p-2 border rounded focus:ring-2 focus:ring-blue-500">
<option value="">-- Select Role --</option>
<option value="admin">Admin</option>
<option value="faculty">Faculty</option>
<option value="student">Student</option>
</select>
</div>

<div>
<label class="block text-gray-700">Full Name <span class="text-red-500">*</span></label>
<input type="text" name="name" required class="w-full p-2 border rounded">
</div>

<div class="role-specific role-student" style="display:none;">
<label class="block text-gray-700">Roll Number <span class="text-red-500">*</span></label>
<input type="text" name="roll" class="w-full p-2 border rounded">
</div>

<div>
<label class="block text-gray-700">Email <span class="text-red-500">*</span></label>
<input type="email" name="email" required class="w-full p-2 border rounded">
</div>

<div>
<label class="block text-gray-700">Phone <span class="text-red-500">*</span></label>
<input type="text" name="phone" pattern="[0-9]{10}" title="Enter 10 digit phone number" class="w-full p-2 border rounded">
</div>

<div class="role-specific role-admin role-faculty" style="display:none;">
<label class="block text-gray-700">Designation <span class="text-red-500">*</span></label>
<select name="designation" class="w-full p-2 border rounded">
<option value="">-- Select Designation --</option>
<option value="Principal">Principal</option>
<option value="Head of Department">Head of Department</option>
<option value="Professor">Professor</option>
<option value="Assistant Professor">Assistant Professor</option>
<option value="Lecturer">Lecturer</option>
<option value="Staff">Staff</option>
</select>
</div>

<div class="role-specific role-faculty" style="display:none;">
<label class="block text-gray-700">Qualification <span class="text-red-500">*</span></label>
<input type="text" name="qualification" class="w-full p-2 border rounded">
</div>

<div class="role-specific role-faculty role-student" style="display:none;">
<label class="block text-gray-700">Department <span class="text-red-500">*</span></label>
<select name="department" class="w-full p-2 border rounded">
<option value="">-- Select Department --</option>
<option value="Computer Science">Computer Science</option>
<option value="Information Technology">Information Technology</option>
<option value="Electronics">Electronics</option>
<option value="Electrical">Electrical</option>
<option value="Mechanical">Mechanical</option>
<option value="Civil">Civil</option>
<option value="Management">Management</option>
</select>
</div>

<div class="role-specific role-student" style="display:none;">
<label class="block text-gray-700">Year <span class="text-red-500">*</span></label>
<select name="year" class="w-full p-2 border rounded">
<option value="">-- Select Year --</option>
<option value="1st Year">1st</option>
<option value="2nd Year">2nd</option>
<option value="3rd Year">3rd</option>
<option value="4th Year">4th</option>
</select>
</div>

<div class="role-specific role-student" style="display:none;">
<label class="block text-gray-700">Class <span class="text-red-500">*</span></label>
<input type="text" name="class" class="w-full p-2 border rounded">
</div>

<div>
<label class="block text-gray-700">Password <span class="text-red-500">*</span></label>
<input type="password" name="password" id="password" minlength="8" required class="w-full p-2 border rounded">
</div>

<div>
<label class="block text-gray-700">Confirm Password <span class="text-red-500">*</span></label>
<input type="password" name="confirm_password" required class="w-full p-2 border rounded">
</div>

<div>
<label class="block text-gray-700">Profile Image (optional)</label>
<input type="file" name="image" accept="image/*" class="w-full p-2 border rounded">
</div>

<button type="submit" class="w-full bg-blue-600 text-white p-2 rounded-lg hover:bg-blue-700 transition">Register</button>
</form>

<p class="mt-4 text-center text-gray-600">
Already have an account? <a href="login.php" class="text-blue-600 hover:underline">Login</a>
</p>
</div>
</body>
</html>
