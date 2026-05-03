<?php include __DIR__ . '/sidebar.php'; ?>
<?php $isStudentUi = (($_SESSION['role'] ?? '') === 'student'); ?>
<div class="min-h-screen <?php echo $isStudentUi ? 'bg-gradient-to-b from-gray-950 via-gray-950 to-black text-white' : 'bg-gray-50'; ?> md:pl-64">
  <?php include __DIR__ . '/topbar.php'; ?>
  <main class="p-4 md:p-8">
