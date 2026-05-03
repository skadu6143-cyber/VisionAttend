<?php
$role = $_SESSION['role'] ?? null;
$current = basename($_SERVER['PHP_SELF'] ?? '');
$isStudentUi = ($role === 'student');

function isActive($file, $current) {
    return $file === $current;
}
?>
<aside class="hidden md:flex md:flex-col md:fixed md:inset-y-0 md:w-64 <?php echo $isStudentUi ? 'bg-gray-950 border-gray-800' : 'bg-white border-gray-200'; ?> border-r">
  <div class="h-16 px-6 flex items-center gap-3 border-b <?php echo $isStudentUi ? 'border-gray-800' : 'border-gray-200'; ?>">
    <div class="h-9 w-9 rounded-xl bg-brand-600 text-white grid place-items-center shadow-soft">
      <i class="fa-solid fa-check"></i>
    </div>
    <div class="leading-tight">
      <div class="font-semibold <?php echo $isStudentUi ? 'text-white' : 'text-gray-900'; ?>">Smart AMS</div>
      <div class="text-xs <?php echo $isStudentUi ? 'text-white/60' : 'text-gray-500'; ?>">Attendance</div>
    </div>
  </div>

  <nav class="p-4 space-y-1 text-sm">
    <?php if ($role === 'admin') { ?>
      <a href="index.php"
         class="<?php echo isActive('index.php', $current) ? 'bg-brand-600 text-white' : 'text-gray-700 hover:bg-gray-50'; ?> flex items-center gap-3 px-3 py-2 rounded-xl">
        <i class="fa-solid fa-gauge"></i><span>Dashboard</span>
      </a>
    <?php } ?>

    <?php if ($role === 'admin') { ?>
      <a href="register.php"
         class="<?php echo isActive('register.php', $current) ? 'bg-brand-600 text-white' : 'text-gray-700 hover:bg-gray-50'; ?> flex items-center gap-3 px-3 py-2 rounded-xl">
        <i class="fa-solid fa-user-plus"></i><span>Add Student</span>
      </a>
    <?php } ?>

    <?php if ($role === 'teacher' || $role === 'admin') { ?>
      <a href="mark.php"
         class="<?php echo isActive('mark.php', $current) ? 'bg-brand-600 text-white' : 'text-gray-700 hover:bg-gray-50'; ?> flex items-center gap-3 px-3 py-2 rounded-xl">
        <i class="fa-solid fa-clipboard-check"></i><span>Mark Attendance</span>
      </a>
    <?php } ?>

    <a href="view.php"
       class="<?php echo isActive('view.php', $current) ? 'bg-brand-600 text-white' : ($isStudentUi ? 'text-white/80 hover:bg-white/5' : 'text-gray-700 hover:bg-gray-50'); ?> flex items-center gap-3 px-3 py-2 rounded-xl">
      <i class="fa-solid fa-chart-column"></i><span>Reports</span>
    </a>
  </nav>

  <div class="mt-auto p-4 border-t <?php echo $isStudentUi ? 'border-gray-800' : 'border-gray-200'; ?>">
    <a href="logout.php" class="w-full inline-flex items-center justify-center gap-2 px-3 py-2 rounded-xl <?php echo $isStudentUi ? 'bg-white/10 text-white hover:bg-white/15' : 'bg-gray-900 text-white hover:bg-black'; ?>">
      <i class="fa-solid fa-right-from-bracket"></i><span>Logout</span>
    </a>
  </div>
</aside>
