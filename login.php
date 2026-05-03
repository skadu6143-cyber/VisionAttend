<?php
session_start();
include "db.php";

$selected_role = isset($_GET['role']) ? $_GET['role'] : '';

// FORCE role selection
if(!$selected_role){
    header("Location: choose_role.php");
    exit();
}

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users 
    WHERE username='$username' 
    AND password='$password' 
    AND role='$selected_role'";

    $res = mysqli_query($conn, $query);

    if(mysqli_num_rows($res) == 1){
        $row = mysqli_fetch_assoc($res);

        $_SESSION['user'] = $row['username'];
        $_SESSION['role'] = $row['role'];
        $_SESSION['user_id'] = $row['id'];

        if($row['role'] == 'teacher' || $row['role'] == 'admin'){
            header("Location: index.php");
        } else {
            header("Location: view.php");
        }
        exit();

    } else {
        $error = "Invalid Login or Wrong Role";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<?php include "components/head.php"; ?>
</head>

<body class="min-h-screen bg-gray-50">

  <div class="min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-md">

      <div class="bg-gradient-to-br from-brand-600 via-indigo-600 to-purple-600 rounded-3xl p-[1px] shadow-soft">
        <div class="bg-white rounded-3xl p-8">

          <div class="flex items-center justify-between">
            <div>
              <div class="text-sm text-gray-500">Login as</div>
              <div class="text-xl font-semibold text-gray-900"><?php echo ucfirst($selected_role); ?></div>
            </div>
            <a href="choose_role.php" class="text-sm font-medium text-brand-600 hover:text-brand-700">Change role</a>
          </div>

          <?php if(isset($error)){ ?>
            <div class="mt-5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
              <div class="font-semibold">Login failed</div>
              <div class="mt-0.5"><?php echo $error; ?></div>
            </div>
          <?php } ?>

          <form id="loginForm" method="post" class="mt-5 space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
              <input type="text" name="username" required
                class="w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-600/30 focus:border-brand-600"
                placeholder="Enter username">
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
              <div class="relative">
                <input id="password" type="password" name="password" required
                  class="w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 pr-11 text-sm focus:outline-none focus:ring-2 focus:ring-brand-600/30 focus:border-brand-600"
                  placeholder="Enter password">
                <button type="button" id="togglePass" class="absolute inset-y-0 right-0 px-3 text-gray-500 hover:text-gray-700">
                  <i class="fa-solid fa-eye"></i>
                </button>
              </div>
            </div>

            <button name="login" class="w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-brand-600 text-white font-semibold shadow-soft hover:bg-brand-700">
              <i class="fa-solid fa-right-to-bracket"></i>
              <span>Login</span>
            </button>
          </form>

          <div class="mt-6 text-center text-xs text-gray-500">
            Smart Attendance Management System
          </div>
        </div>
      </div>

    </div>
  </div>

  <script>
    const toggle = document.getElementById('togglePass');
    const pass = document.getElementById('password');
    if(toggle && pass){
      toggle.addEventListener('click', function(){
        const isPassword = pass.getAttribute('type') === 'password';
        pass.setAttribute('type', isPassword ? 'text' : 'password');
        this.innerHTML = isPassword ? '<i class="fa-solid fa-eye-slash"></i>' : '<i class="fa-solid fa-eye"></i>';
      });
    }
    if(window.attachLoading){
      attachLoading('loginForm');
    }
  </script>

</body>
</html>