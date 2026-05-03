<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

include "db.php";

$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];

$names = [];
$percentages = [];
?>

<!DOCTYPE html>
<html>
<head>
<title>Attendance Report</title>

<?php include "components/head.php"; ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>

<?php include "components/layout_start.php"; ?>

<?php if($role === 'student'){ ?>
  <div class="mb-6">
    <div class="rounded-3xl border border-white/10 bg-gradient-to-br from-white/10 via-white/5 to-transparent p-5 md:p-6 shadow-soft">
      <div class="flex items-start justify-between gap-4">
        <div>
          <h1 class="text-2xl md:text-3xl font-semibold text-white tracking-tight">Your Attendance</h1>
          <p class="text-sm text-white/70 mt-1">Track overall and subject-wise performance.</p>
        </div>
        <span class="shrink-0 inline-flex items-center px-3 py-1.5 rounded-2xl bg-white/10 text-white text-xs font-semibold tracking-wide border border-white/10">
          STUDENT
        </span>
      </div>
    </div>
  </div>
<?php } else { ?>
  <div class="flex items-start justify-between gap-4 mb-6">
    <div>
      <h1 class="text-2xl font-semibold text-gray-900">Attendance Report</h1>
      <p class="text-sm text-gray-500 mt-1">Subject-wise attendance summary.</p>
    </div>
    <span class="inline-flex items-center px-3 py-1.5 rounded-xl bg-gray-900 text-white text-xs font-semibold tracking-wide">
      <?php echo strtoupper($role); ?>
    </span>
  </div>
<?php } ?>


<?php
if($role === 'teacher'){
    $subjects_res = mysqli_query($conn, "SELECT subject_id, subject_name FROM subjects WHERE teacher_id = $user_id");
    $subjects = [];
    while($srow = mysqli_fetch_assoc($subjects_res)){
        $subjects[] = $srow;
    }

    $selected_subject_id = isset($_GET['subject_id']) ? (int)$_GET['subject_id'] : 0;
    if($selected_subject_id === 0 && count($subjects) > 0){
        $selected_subject_id = (int)$subjects[0]['subject_id'];
    }

    $selected_subject_name = '';
    foreach($subjects as $s){
        if((int)$s['subject_id'] === (int)$selected_subject_id){
            $selected_subject_name = $s['subject_name'];
            break;
        }
    }

    $date_res = null;
    $students_res = null;
    if($selected_subject_id){
        $date_res = mysqli_query($conn, "
            SELECT a.date,
                   COUNT(a.attendance_id) total,
                   SUM(CASE WHEN a.status='Present' THEN 1 ELSE 0 END) present_count
            FROM attendance a
            WHERE a.subject_id = $selected_subject_id
            GROUP BY a.date
            ORDER BY a.date DESC
        ");

        $students_res = mysqli_query($conn, "
            SELECT s.student_id, s.name,
                   COUNT(a.attendance_id) total,
                   SUM(CASE WHEN a.status='Present' THEN 1 ELSE 0 END) present_count
            FROM students s
            JOIN student_subjects ss ON s.student_id = ss.student_id
            LEFT JOIN attendance a
              ON a.student_id = s.student_id
             AND a.subject_id = ss.subject_id
            WHERE ss.subject_id = $selected_subject_id
            GROUP BY s.student_id
            ORDER BY s.name
        ");
    }
?>

<div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
  <div class="bg-white rounded-2xl shadow-soft border border-gray-100 p-5">
    <div class="flex items-center justify-between gap-4">
      <div>
        <div class="font-semibold text-gray-900">Date-wise present count</div>
        <div class="text-sm text-gray-500">Present / Total for each date</div>
      </div>

      <form method="get" class="min-w-[220px]">
        <select name="subject_id" onchange="this.form.submit()"
          class="w-full rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-brand-600/30 focus:border-brand-600">
          <?php foreach($subjects as $s){ ?>
            <option value="<?php echo (int)$s['subject_id']; ?>" <?php echo ((int)$s['subject_id'] === (int)$selected_subject_id) ? 'selected' : ''; ?>>
              <?php echo htmlspecialchars($s['subject_name']); ?>
            </option>
          <?php } ?>
        </select>
      </form>
    </div>

    <?php if(!$selected_subject_id){ ?>
      <div class="mt-4 text-sm text-gray-500">No subject assigned.</div>
    <?php } else { ?>
      <div class="mt-4 overflow-x-auto rounded-2xl border border-gray-100">
        <table class="min-w-full text-sm">
          <thead class="bg-gray-50 text-gray-600">
            <tr>
              <th class="text-left font-semibold px-5 py-3">Date</th>
              <th class="text-center font-semibold px-5 py-3">Present / Total</th>
              <th class="text-left font-semibold px-5 py-3">%</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            <?php if(!$date_res || mysqli_num_rows($date_res) === 0){ ?>
              <tr>
                <td colspan="3" class="px-5 py-8 text-center text-sm text-gray-500">No attendance marked yet.</td>
              </tr>
            <?php } else { ?>
              <?php while($d = mysqli_fetch_assoc($date_res)){ ?>
                <?php
                  $total = (int)$d['total'];
                  $present = (int)$d['present_count'];
                  $percent = $total > 0 ? ($present / $total) * 100 : 0;
                  $bar = ($percent < 75) ? 'bg-red-500' : 'bg-green-500';
                ?>
                <tr class="hover:bg-gray-50">
                  <td class="px-5 py-4 font-medium text-gray-900"><?php echo htmlspecialchars($d['date']); ?></td>
                  <td class="px-5 py-4 text-center text-gray-700"><?php echo $present . ' / ' . $total; ?></td>
                  <td class="px-5 py-4">
                    <div class="flex items-center gap-3">
                      <div class="w-40 max-w-[10rem] h-2 rounded-full bg-gray-100 overflow-hidden">
                        <div class="h-full <?php echo $bar; ?>" style="width: <?php echo max(0, min(100, $percent)); ?>%"></div>
                      </div>
                      <div class="text-sm font-semibold text-gray-900 whitespace-nowrap"><?php echo round($percent,2); ?>%</div>
                    </div>
                  </td>
                </tr>
              <?php } ?>
            <?php } ?>
          </tbody>
        </table>
      </div>
    <?php } ?>
  </div>

  <div class="bg-white rounded-2xl shadow-soft border border-gray-100 p-5">
    <div class="font-semibold text-gray-900">Student attendance %</div>
    <div class="text-sm text-gray-500">Overall percentage for selected subject</div>

    <?php if(!$selected_subject_id){ ?>
      <div class="mt-4 text-sm text-gray-500">No subject assigned.</div>
    <?php } else { ?>
      <div class="mt-4 overflow-x-auto rounded-2xl border border-gray-100">
        <table class="min-w-full text-sm">
          <thead class="bg-gray-50 text-gray-600">
            <tr>
              <th class="text-left font-semibold px-5 py-3">Student</th>
              <th class="text-center font-semibold px-5 py-3">Present / Total</th>
              <th class="text-left font-semibold px-5 py-3">Attendance</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            <?php if(!$students_res || mysqli_num_rows($students_res) === 0){ ?>
              <tr>
                <td colspan="3" class="px-5 py-8 text-center text-sm text-gray-500">No students found for this subject.</td>
              </tr>
            <?php } else { ?>
              <?php while($s = mysqli_fetch_assoc($students_res)){ ?>
                <?php
                  $total2 = (int)$s['total'];
                  $present2 = (int)$s['present_count'];
                  $percent2 = $total2 > 0 ? ($present2 / $total2) * 100 : 0;
                  $bar2 = ($percent2 < 75) ? 'bg-red-500' : 'bg-green-500';
                ?>
                <tr class="hover:bg-gray-50">
                  <td class="px-5 py-4 font-medium text-gray-900"><?php echo htmlspecialchars($s['name']); ?></td>
                  <td class="px-5 py-4 text-center text-gray-700"><?php echo $present2 . ' / ' . $total2; ?></td>
                  <td class="px-5 py-4">
                    <div class="flex items-center gap-3">
                      <div class="w-40 max-w-[10rem] h-2 rounded-full bg-gray-100 overflow-hidden">
                        <div class="h-full <?php echo $bar2; ?>" style="width: <?php echo max(0, min(100, $percent2)); ?>%"></div>
                      </div>
                      <div class="text-sm font-semibold text-gray-900 whitespace-nowrap"><?php echo round($percent2,2); ?>%</div>
                    </div>
                  </td>
                </tr>
              <?php } ?>
            <?php } ?>
          </tbody>
        </table>
      </div>
    <?php } ?>
  </div>
</div>

<?php include "components/layout_end.php"; ?>

<?php
    exit();
}
?>

<?php
if($role === 'student'){
    $student_name = $_SESSION['user'];
    $student_id_row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT student_id FROM students WHERE name = '" . mysqli_real_escape_string($conn, $student_name) . "' LIMIT 1"));
    $student_id = $student_id_row['student_id'] ?? 0;

    $detail_subject_id = isset($_GET['subject_id']) ? (int)$_GET['subject_id'] : 0;

    $overall_res = null;
    if($student_id){
        $overall_res = mysqli_fetch_assoc(mysqli_query($conn, "
            SELECT COUNT(*) total,
                   SUM(CASE WHEN status='Present' THEN 1 ELSE 0 END) present_count
            FROM attendance
            WHERE student_id = $student_id
        "));
    }
    $overall_total = (int)($overall_res['total'] ?? 0);
    $overall_present = (int)($overall_res['present_count'] ?? 0);
    $overall_percent = $overall_total > 0 ? round(($overall_present / $overall_total) * 100, 2) : 0;

    if($detail_subject_id && $student_id){
        $sub = mysqli_fetch_assoc(mysqli_query($conn, "SELECT subject_name FROM subjects WHERE subject_id = $detail_subject_id LIMIT 1"));
        $subject_title = $sub['subject_name'] ?? 'Attendance';

        $sessions_res = mysqli_query($conn, "
            SELECT date, status
            FROM attendance
            WHERE student_id = $student_id
              AND subject_id = $detail_subject_id
            ORDER BY date DESC
        ");
?>

<div class="max-w-3xl mx-auto">
<div class="p-0 min-h-[calc(100vh-4rem)] rounded-2xl">
  <div class="flex items-center gap-3 mb-5">
    <a href="view.php" class="inline-flex items-center justify-center h-10 w-10 rounded-xl bg-white/10 text-white hover:bg-white/15">
      <i class="fa-solid fa-arrow-left"></i>
    </a>
    <div>
      <div class="text-xl font-semibold text-white">Attendance</div>
      <div class="text-sm text-white/70"><?php echo htmlspecialchars($subject_title); ?></div>
    </div>
  </div>

  <div class="space-y-3">
    <?php if(!$sessions_res || mysqli_num_rows($sessions_res) === 0){ ?>
      <div class="rounded-2xl bg-white/5 border border-white/10 p-5 text-white/70 text-sm">No attendance records found.</div>
    <?php } else { ?>
      <?php while($sess = mysqli_fetch_assoc($sessions_res)){ ?>
        <?php
          $isPresent = ($sess['status'] === 'Present');
          $badge = $isPresent ? 'P' : 'A';
          $badgeBg = $isPresent ? 'bg-emerald-600' : 'bg-rose-600';
          $dateLabel = htmlspecialchars($sess['date']);
        ?>

        <div class="flex gap-3">
          <div class="w-28 shrink-0 text-white/70 text-sm pt-2">
            <?php echo $dateLabel; ?>
          </div>
          <div class="flex-1 rounded-2xl border border-white/10 bg-gradient-to-br from-white/10 via-white/5 to-transparent p-4">
            <div class="flex items-center justify-between">
              <div class="text-sm font-semibold text-white">Session</div>
              <div class="h-8 w-8 rounded-xl text-white grid place-items-center <?php echo $badgeBg; ?> font-bold"><?php echo $badge; ?></div>
            </div>
            <div class="mt-2 text-xs text-white/60">Status</div>
            <div class="text-sm font-medium text-white"><?php echo htmlspecialchars($sess['status']); ?></div>
          </div>
        </div>
      <?php } ?>
    <?php } ?>
  </div>
</div>

</div>

<?php include "components/layout_end.php"; ?>

<?php
        exit();
    }

    $subjects_res = null;
    if($student_id){
        $subjects_res = mysqli_query($conn, "
            SELECT sub.subject_id, sub.subject_name,
                   COUNT(a.attendance_id) total,
                   SUM(CASE WHEN a.status='Present' THEN 1 ELSE 0 END) present_count
            FROM subjects sub
            JOIN attendance a ON a.subject_id = sub.subject_id
            WHERE a.student_id = $student_id
            GROUP BY sub.subject_id
            ORDER BY sub.subject_name
        ");
    }
?>

<div class="max-w-3xl mx-auto">
  <div class="rounded-3xl border border-white/10 bg-gradient-to-br from-white/10 via-white/5 to-transparent p-5 md:p-6 shadow-soft">
    <div class="flex items-start justify-between gap-4">
      <div>
        <div class="text-white/70 text-sm">Overall attendance</div>
        <div class="mt-2 text-white font-semibold text-2xl tracking-tight">
          <?php echo $overall_percent; ?>%
        </div>
        <div class="mt-1 text-sm text-white/60"><?php echo $overall_present . ' / ' . $overall_total; ?> sessions present</div>
      </div>
      <div class="shrink-0 h-12 w-12 rounded-2xl bg-brand-600/20 border border-brand-600/30 text-brand-200 grid place-items-center">
        <i class="fa-solid fa-chart-line"></i>
      </div>
    </div>
    <div class="mt-5 h-2.5 rounded-full bg-white/10 overflow-hidden">
      <div class="h-full bg-gradient-to-r from-brand-500 to-indigo-400" style="width: <?php echo max(0, min(100, $overall_percent)); ?>%"></div>
    </div>
  </div>

  <div class="mt-6">
    <div class="flex items-center justify-between">
      <div>
        <div class="text-white font-semibold">Subjects</div>
        <div class="text-sm text-white/60">Tap a subject to see session timeline</div>
      </div>
    </div>

    <div class="mt-3 space-y-3">
    <?php if(!$student_id){ ?>
      <div class="rounded-2xl bg-white/5 border border-white/10 p-5 text-white/70 text-sm">Student record not found.</div>
    <?php } else if(!$subjects_res || mysqli_num_rows($subjects_res) === 0){ ?>
      <div class="rounded-2xl bg-white/5 border border-white/10 p-5 text-white/70 text-sm">No subjects found.</div>
    <?php } else { ?>
      <?php while($subj = mysqli_fetch_assoc($subjects_res)){ ?>
        <?php
          $total = (int)$subj['total'];
          $present = (int)$subj['present_count'];
          $percent = $total > 0 ? round(($present / $total) * 100, 2) : 0;
          $bar = ($percent < 75) ? 'bg-rose-500' : 'bg-emerald-500';
        ?>
        <a href="view.php?subject_id=<?php echo (int)$subj['subject_id']; ?>" class="block rounded-3xl border border-white/10 bg-gradient-to-br from-white/10 via-white/5 to-transparent p-5 hover:from-white/15 hover:via-white/10 transition shadow-soft">
          <div class="flex items-center justify-between gap-4">
            <div>
              <div class="text-white font-semibold text-base"><?php echo htmlspecialchars($subj['subject_name']); ?></div>
              <div class="mt-1 text-sm text-white/60"><?php echo $present . ' / ' . $total; ?> present</div>
            </div>
            <div class="text-white/60">
              <i class="fa-solid fa-chevron-right"></i>
            </div>
          </div>

          <div class="mt-4 flex items-center gap-3">
            <div class="flex-1 h-2.5 rounded-full bg-white/10 overflow-hidden">
              <div class="h-full <?php echo $bar; ?>" style="width: <?php echo max(0, min(100, $percent)); ?>%"></div>
            </div>
            <div class="text-sm font-semibold text-white"><?php echo $percent; ?>%</div>
          </div>
        </a>
      <?php } ?>
    <?php } ?>
    </div>
  </div>
</div>

<?php include "components/layout_end.php"; ?>


<?php
    exit();
}
?>

<div class="bg-white rounded-2xl shadow-soft border border-gray-100 overflow-hidden">
  <div class="overflow-x-auto">
    <table class="min-w-full text-sm">
      <thead class="bg-gray-50 text-gray-600">
        <tr>
          <th class="text-left font-semibold px-5 py-3">Subject</th>
          <th class="text-left font-semibold px-5 py-3">Teacher</th>
          <th class="text-center font-semibold px-5 py-3">Present / Total</th>
          <th class="text-left font-semibold px-5 py-3">Attendance</th>
          <th class="text-center font-semibold px-5 py-3">Status</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100">

<?php

if($role == 'admin'){
    $query = "
    SELECT s.name, sub.subject_name, t.name as teacher_name,
    COUNT(a.attendance_id) total,
    SUM(CASE WHEN a.status='Present' THEN 1 ELSE 0 END) present_count
    FROM attendance a
    JOIN students s ON s.student_id = a.student_id
    JOIN subjects sub ON sub.subject_id = a.subject_id
    JOIN teachers t ON sub.teacher_id = t.teacher_id
    GROUP BY s.student_id, sub.subject_id
    ";
}
else if($role == 'teacher'){
    $query = "
    SELECT s.name, sub.subject_name, t.name as teacher_name,
    COUNT(a.attendance_id) total,
    SUM(CASE WHEN a.status='Present' THEN 1 ELSE 0 END) present_count
    FROM attendance a
    JOIN students s ON s.student_id = a.student_id
    JOIN subjects sub ON sub.subject_id = a.subject_id
    JOIN teachers t ON sub.teacher_id = t.teacher_id
    WHERE sub.teacher_id = $user_id
    GROUP BY s.student_id, sub.subject_id
    ";
}
else {
    $query = "
    SELECT sub.subject_name, t.name as teacher_name,
    COUNT(a.attendance_id) total,
    SUM(CASE WHEN a.status='Present' THEN 1 ELSE 0 END) present_count
    FROM attendance a
    JOIN students s ON s.student_id = a.student_id
    JOIN subjects sub ON sub.subject_id = a.subject_id
    JOIN teachers t ON sub.teacher_id = t.teacher_id
    WHERE s.name = '{$_SESSION['user']}'
    GROUP BY sub.subject_id
    ";
}

$res = mysqli_query($conn, $query);

while($row = mysqli_fetch_assoc($res)) {

$total = $row['total'];
$present = $row['present_count'];
$percent = ($total > 0) ? ($present / $total) * 100 : 0;
$status = ($percent < 75) ? 'Low' : 'Safe';
$badge = ($percent < 75) ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700';
$bar = ($percent < 75) ? 'bg-red-500' : 'bg-green-500';

// Chart (limit 8)
if(count($names) < 8){
    $names[] = $row['subject_name'];
    $percentages[] = round($percent,2);
}
?>

        <tr class="hover:bg-gray-50">
          <td class="px-5 py-4 font-medium text-gray-900"><?php echo $row['subject_name']; ?></td>
          <td class="px-5 py-4 text-gray-700"><?php echo $row['teacher_name']; ?></td>
          <td class="px-5 py-4 text-center text-gray-700"><?php echo $present . " / " . $total; ?></td>
          <td class="px-5 py-4">
            <div class="flex items-center gap-3">
              <div class="w-40 max-w-[10rem] h-2 rounded-full bg-gray-100 overflow-hidden">
                <div class="h-full <?php echo $bar; ?>" style="width: <?php echo max(0, min(100, $percent)); ?>%"></div>
              </div>
              <div class="text-sm font-semibold text-gray-900 whitespace-nowrap"><?php echo round($percent,2); ?>%</div>
            </div>
          </td>
          <td class="px-5 py-4 text-center">
            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold <?php echo $badge; ?>">
              <?php echo $status; ?>
            </span>
          </td>
        </tr>

<?php } ?>

      </tbody>
    </table>
  </div>
</div>

<div class="mt-6 bg-white rounded-2xl shadow-soft border border-gray-100 p-5">
  <div class="flex items-center justify-between">
    <div>
      <div class="font-semibold text-gray-900">Top subjects</div>
      <div class="text-sm text-gray-500">(Showing up to 8)</div>
    </div>
    <a href="index.php" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-gray-200 text-gray-700 hover:bg-gray-50">
      <i class="fa-solid fa-arrow-left"></i>
      <span>Back</span>
    </a>
  </div>

  <div class="mt-4">
    <canvas id="attendanceChart" height="120"></canvas>
  </div>
</div>

<?php include "components/layout_end.php"; ?>


<script>
const ctx = document.getElementById('attendanceChart');

const dataValues = <?php echo json_encode($percentages); ?>;
const colors = dataValues.map(val => val < 75 ? '#ef4444' : '#22c55e');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($names); ?>,
        datasets: [{
            data: dataValues,
            backgroundColor: colors,
            borderRadius: 12,
            barThickness: 30
        }]
    },
    options: {
        plugins: {
            legend: { display: false }
        },
        scales: {
            x: {
                grid: { display: false }
            },
            y: {
                beginAtZero: true,
                max: 100
            }
        }
    }
});
</script>

</body>
</html>