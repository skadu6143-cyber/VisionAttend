<?php
$user = $_SESSION['user'] ?? 'User';
$role = $_SESSION['role'] ?? '';
$isStudentUi = ($role === 'student');
?>
<header class="h-16 <?php echo $isStudentUi ? 'bg-gray-950 border-gray-800' : 'bg-white border-gray-200'; ?> border-b flex items-center px-4 md:px-8">
  <div class="flex-1">
    <div class="text-sm <?php echo $isStudentUi ? 'text-white/60' : 'text-gray-500'; ?>">Welcome back</div>
    <div class="font-semibold <?php echo $isStudentUi ? 'text-white' : 'text-gray-900'; ?>">
      <?php echo htmlspecialchars($user); ?>
      <span class="font-medium text-sm <?php echo $isStudentUi ? 'text-white/50' : 'text-gray-400'; ?>">(<?php echo htmlspecialchars($role); ?>)</span>
    </div>
  </div>

  <a href="logout.php" class="hidden sm:inline-flex items-center gap-2 px-3 py-2 rounded-xl border <?php echo $isStudentUi ? 'border-gray-800 text-white/80 hover:bg-white/5' : 'border-gray-200 text-gray-700 hover:bg-gray-50'; ?>">
    <i class="fa-solid fa-right-from-bracket"></i>
    <span>Logout</span>
  </a>
</header>
