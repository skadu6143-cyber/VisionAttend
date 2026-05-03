<!DOCTYPE html>
<html>
<head>
<title>Select Role</title>

<?php include "components/head.php"; ?>

</head>

<body class="min-h-screen bg-gradient-to-br from-brand-600 via-indigo-600 to-purple-600">

  <div class="min-h-screen flex items-center justify-center p-6">
    <div class="w-full max-w-md bg-white/95 backdrop-blur rounded-3xl shadow-soft border border-white/40 p-8">
      <div class="rounded-2xl overflow-hidden">
        <div class="relative">
          <img src="collage.png" alt="College" class="w-full h-36 object-cover" />
          <div class="absolute inset-0 bg-gradient-to-t from-black/55 via-black/10 to-transparent"></div>
          <div class="absolute bottom-0 left-0 right-0 p-4">
            <div class="text-white text-sm font-semibold">Ramdeobaba University Nagpur</div>
          </div>
        </div>
      </div>

      <div class="text-center">
        <div class="mx-auto h-12 w-12 rounded-2xl bg-brand-600 text-white grid place-items-center shadow-soft">
          <i class="fa-solid fa-shield-halved"></i>
        </div>
        <h1 class="mt-4 text-2xl font-semibold text-gray-900">Choose your role</h1>
        <p class="mt-1 text-sm text-gray-500">Select how you want to login.</p>
      </div>

      <div class="mt-6 space-y-3">
        <a href="login.php?role=admin" class="w-full inline-flex items-center justify-between px-5 py-3 rounded-2xl bg-gray-900 text-white hover:bg-black transition">
          <span class="inline-flex items-center gap-3">
            <i class="fa-solid fa-user-shield"></i>
            <span class="font-semibold">Admin</span>
          </span>
          <i class="fa-solid fa-arrow-right"></i>
        </a>

        <a href="login.php?role=teacher" class="w-full inline-flex items-center justify-between px-5 py-3 rounded-2xl bg-brand-600 text-white hover:bg-brand-700 transition">
          <span class="inline-flex items-center gap-3">
            <i class="fa-solid fa-chalkboard-user"></i>
            <span class="font-semibold">Teacher</span>
          </span>
          <i class="fa-solid fa-arrow-right"></i>
        </a>

        <a href="login.php?role=student" class="w-full inline-flex items-center justify-between px-5 py-3 rounded-2xl bg-green-600 text-white hover:bg-green-700 transition">
          <span class="inline-flex items-center gap-3">
            <i class="fa-solid fa-user-graduate"></i>
            <span class="font-semibold">Student</span>
          </span>
          <i class="fa-solid fa-arrow-right"></i>
        </a>
      </div>

      <div class="mt-6 text-center text-xs text-gray-500">
        Smart Attendance Management System
      </div>
    </div>
  </div>

</body>
</html>