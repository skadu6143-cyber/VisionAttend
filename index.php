<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

if(isset($_SESSION['role']) && $_SESSION['role'] === 'teacher'){
    header("Location: view.php");
    exit();
}

include "db.php";

// STATS
$total_students = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM students"))[0];

$total_subjects = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM subjects"))[0];

$total_records = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM attendance"))[0];

$avg_query = mysqli_query($conn, "
SELECT AVG(CASE WHEN status='Present' THEN 1 ELSE 0 END)*100 as avg_att 
FROM attendance
");

$avg = mysqli_fetch_assoc($avg_query)['avg_att'];
$avg = round($avg ?? 0, 2);
?>

<!DOCTYPE html>
<html>
<head>
<title>Attendance System</title>

<?php include "components/head.php"; ?>

</head>

<body>

<?php include "components/layout_start.php"; ?>

<div class="flex items-start justify-between gap-4 mb-6">
  <div>
    <h1 class="text-2xl font-semibold text-gray-900">Dashboard</h1>
    <p class="text-sm text-gray-500 mt-1">Overview of students, subjects, and attendance.</p>
  </div>

  <a href="view.php" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-brand-600 text-white shadow-soft hover:bg-brand-700">
    <i class="fa-solid fa-chart-column"></i>
    <span>View Report</span>
  </a>
</div>

<section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
  <div class="bg-white rounded-2xl shadow-soft border border-gray-100 p-5">
    <div class="text-sm text-gray-500">Total Students</div>
    <div class="mt-2 text-3xl font-semibold text-gray-900"><?php echo $total_students; ?></div>
  </div>

  <div class="bg-white rounded-2xl shadow-soft border border-gray-100 p-5">
    <div class="text-sm text-gray-500">Subjects</div>
    <div class="mt-2 text-3xl font-semibold text-gray-900"><?php echo $total_subjects; ?></div>
  </div>

  <div class="bg-white rounded-2xl shadow-soft border border-gray-100 p-5">
    <div class="text-sm text-gray-500">Records</div>
    <div class="mt-2 text-3xl font-semibold text-gray-900"><?php echo $total_records; ?></div>
  </div>

  <div class="bg-white rounded-2xl shadow-soft border border-gray-100 p-5">
    <div class="text-sm text-gray-500">Avg Attendance</div>
    <div class="mt-2 text-3xl font-semibold text-gray-900"><?php echo $avg; ?>%</div>
    <div class="mt-3 h-2 rounded-full bg-gray-100 overflow-hidden">
      <div class="h-full bg-brand-600" style="width: <?php echo max(0, min(100, $avg)); ?>%"></div>
    </div>
  </div>
</section>

<section class="grid grid-cols-1 md:grid-cols-3 gap-4">
  <?php if($_SESSION['role']=='teacher' || $_SESSION['role']=='admin'){ ?>
    <a href="register.php" class="group bg-white rounded-2xl shadow-soft border border-gray-100 p-6 hover:border-brand-600 transition">
      <div class="h-11 w-11 rounded-xl bg-brand-600/10 text-brand-600 grid place-items-center">
        <i class="fa-solid fa-user-plus"></i>
      </div>
      <div class="mt-4 font-semibold text-gray-900">Add Student</div>
      <div class="mt-1 text-sm text-gray-500">Register new students.</div>
      <div class="mt-4 inline-flex items-center gap-2 text-sm font-medium text-brand-600 group-hover:text-brand-700">
        <span>Open</span><i class="fa-solid fa-arrow-right"></i>
      </div>
    </a>

    <a href="mark.php" class="group bg-white rounded-2xl shadow-soft border border-gray-100 p-6 hover:border-brand-600 transition">
      <div class="h-11 w-11 rounded-xl bg-green-500/10 text-green-600 grid place-items-center">
        <i class="fa-solid fa-clipboard-check"></i>
      </div>
      <div class="mt-4 font-semibold text-gray-900">Mark Attendance</div>
      <div class="mt-1 text-sm text-gray-500">Daily attendance entry.</div>
      <div class="mt-4 inline-flex items-center gap-2 text-sm font-medium text-brand-600 group-hover:text-brand-700">
        <span>Open</span><i class="fa-solid fa-arrow-right"></i>
      </div>
    </a>
  <?php } ?>

  <a href="view.php" class="group bg-white rounded-2xl shadow-soft border border-gray-100 p-6 hover:border-brand-600 transition">
    <div class="h-11 w-11 rounded-xl bg-amber-500/10 text-amber-600 grid place-items-center">
      <i class="fa-solid fa-chart-column"></i>
    </div>
    <div class="mt-4 font-semibold text-gray-900">View Report</div>
    <div class="mt-1 text-sm text-gray-500">Check attendance performance.</div>
    <div class="mt-4 inline-flex items-center gap-2 text-sm font-medium text-brand-600 group-hover:text-brand-700">
      <span>Open</span><i class="fa-solid fa-arrow-right"></i>
    </div>
  </a>
</section>

<?php include "components/layout_end.php"; ?>

<script>
  const params = new URLSearchParams(window.location.search);
  const toast = params.get('toast');
  if(toast){
    showToast(toast);
  }
</script>

</body>
</html>