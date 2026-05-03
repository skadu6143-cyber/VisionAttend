<?php
session_start();
include "db.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin'){
    header("Location: view.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Student</title>

<?php include "components/head.php"; ?>

</head>
<body>

<?php
if(isset($_SESSION['user'])){
    include "components/layout_start.php";
}
?>

<div class="max-w-2xl mx-auto">
  <div class="flex items-start justify-between gap-4 mb-6">
    <div>
      <h1 class="text-2xl font-semibold text-gray-900">Add Student</h1>
      <p class="text-sm text-gray-500 mt-1">Create a new student record.</p>
    </div>
    <a href="index.php" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-gray-200 text-gray-700 hover:bg-gray-50">
      <i class="fa-solid fa-arrow-left"></i>
      <span>Back</span>
    </a>
  </div>

  <div class="bg-white rounded-2xl shadow-soft border border-gray-100 p-6">
    <form id="studentForm" method="post" class="space-y-4">

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Student Name</label>
        <input type="text" name="name" required
          class="w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-600/30 focus:border-brand-600">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Class</label>
        <input type="text" name="class" required
          class="w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-600/30 focus:border-brand-600">
      </div>

      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-2">
        <button type="submit" name="submit" value="Add Student"
          class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-brand-600 text-white font-semibold shadow-soft hover:bg-brand-700">
          <i class="fa-solid fa-user-plus"></i>
          <span>Add Student</span>
        </button>

        <a href="index.php" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl border border-gray-200 text-gray-700 hover:bg-gray-50">
          <i class="fa-solid fa-arrow-left"></i>
          <span>Back</span>
        </a>
      </div>

    </form>
  </div>
</div>

<?php
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $class = $_POST['class'];

    mysqli_query($conn, "INSERT INTO students(name,class) VALUES('$name','$class')");
    echo "<script>window.showToast && showToast('Student Added Successfully');</script>";
}
?>

<?php
if(isset($_SESSION['user'])){
    include "components/layout_end.php";
}
?>

</body>
</html>