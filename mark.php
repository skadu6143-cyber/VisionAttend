<?php
session_start();

if(!isset($_SESSION['user']) || $_SESSION['role'] != 'teacher'){
    header("Location: login.php");
    exit();
}

include "db.php";

$teacher_id = $_SESSION['user_id'];

$subject_query = mysqli_query($conn, "
SELECT * FROM subjects 
WHERE teacher_id = $teacher_id
");

$subject = mysqli_fetch_assoc($subject_query);

if(!$subject){
    die("No subject assigned to this teacher");
}

$selected_subject = $subject['subject_id'];
$subject_name = $subject['subject_name'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Mark Attendance</title>

<?php include "components/head.php"; ?>

</head>

<body>

<?php include "components/layout_start.php"; ?>

<div class="flex items-start justify-between gap-4 mb-6">
  <div>
    <h1 class="text-2xl font-semibold text-gray-900">Mark Attendance</h1>
    <p class="text-sm text-gray-500 mt-1">Set daily attendance for your assigned subject.</p>
  </div>
  <span class="inline-flex items-center px-3 py-1.5 rounded-xl bg-gray-900 text-white text-xs font-semibold tracking-wide">
    <?php echo htmlspecialchars($subject_name); ?>
  </span>
</div>

<div class="bg-white rounded-2xl shadow-soft border border-gray-100 p-5">

<form id="attendanceForm" action="save_attendance.php" method="post" class="space-y-4">

<input type="hidden" name="subject_id" value="<?php echo $selected_subject; ?>">

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
  <div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Date</label>
    <input type="date" name="date" value="<?php echo date('Y-m-d'); ?>" required
      class="w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-600/30 focus:border-brand-600">
  </div>
  <div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
    <input type="text" id="search" placeholder="Search student..."
      class="w-full rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-600/30 focus:border-brand-600">
  </div>
</div>

<div class="overflow-x-auto rounded-2xl border border-gray-100">
  <table class="min-w-full text-sm">
    <thead class="bg-gray-50 text-gray-600">
      <tr>
        <th class="text-left font-semibold px-5 py-3">Name</th>
        <th class="text-center font-semibold px-5 py-3">Status</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-gray-100">

<?php
$result = mysqli_query($conn, "
SELECT s.* FROM students s
JOIN student_subjects ss ON s.student_id = ss.student_id
WHERE ss.subject_id = $selected_subject
");

while($row = mysqli_fetch_assoc($result)){
?>

      <tr class="hover:bg-gray-50">
        <td class="px-5 py-4 font-medium text-gray-900"><?php echo $row['name']; ?></td>
        <td class="px-5 py-4 text-center">
          <input type="hidden" name="status[<?php echo $row['student_id']; ?>]" value="Absent">
          <button type="button"
            class="toggle-btn inline-flex items-center justify-center min-w-[120px] px-4 py-2 rounded-full text-white text-sm font-semibold bg-red-500 hover:bg-red-600 transition"
            onclick="toggleStatus(this)">
            Absent
          </button>
        </td>
      </tr>

<?php } ?>

    </tbody>
  </table>
</div>

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pt-2">
  <button type="submit" id="saveBtn" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-green-600 text-white font-semibold shadow-soft hover:bg-green-700">
    <i class="fa-solid fa-floppy-disk"></i>
    <span>Save Attendance</span>
  </button>

  <a href="index.php" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl border border-gray-200 text-gray-700 hover:bg-gray-50">
    <i class="fa-solid fa-arrow-left"></i>
    <span>Back</span>
  </a>
</div>

</form>

</div>

<?php include "components/layout_end.php"; ?>


<script>
// TOGGLE
function toggleStatus(btn){
    let input = btn.previousElementSibling;

    if(input.value === "Absent"){
        input.value = "Present";
        btn.innerText = "Present";
        btn.classList.remove('bg-red-500','hover:bg-red-600');
        btn.classList.add('bg-green-600','hover:bg-green-700');
    } else {
        input.value = "Absent";
        btn.innerText = "Absent";
        btn.classList.remove('bg-green-600','hover:bg-green-700');
        btn.classList.add('bg-red-500','hover:bg-red-600');
    }
}

// SEARCH
document.getElementById("search").addEventListener("keyup", function(){
    let val = this.value.toLowerCase();
    document.querySelectorAll("table tbody tr").forEach(row=>{
        row.style.display = row.innerText.toLowerCase().includes(val) ? "" : "none";
    });
});

attachLoading('attendanceForm');
</script>

</body>
</html>