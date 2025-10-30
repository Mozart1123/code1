<?php
session_start();
if (isset($_GET['logout'])) { session_unset(); session_destroy(); header('Location: ../index.html'); exit; }
if (!isset($_SESSION['admin'])) { header('Location: ../index.html'); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>TravelEase — Admin: User Management</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>html,body{font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto,sans-serif}</style>
</head>
<body class="bg-slate-50 text-slate-900">
  <div class="min-h-screen flex">
    <aside class="fixed lg:static inset-y-0 left-0 z-40 w-72 bg-white border-r border-slate-200 p-4">
      <div class="h-16 flex items-center gap-2 border-b border-slate-100 mb-4">
        <div class="w-9 h-9 rounded-2xl bg-sky-500 text-white flex items-center justify-center">≡</div>
        <span class="font-extrabold text-lg">TravelEase Admin</span>
      </div>

      <nav class="space-y-1">
        <a href="admin-dashboard.php" class="navlink block px-3 py-2 rounded-xl hover:bg-slate-100">Dashboard</a>
        <a href="admin-bookings.php" class="navlink block px-3 py-2 rounded-xl hover:bg-slate-100">Manage Bookings</a>
        <a href="admin-payments.php" class="navlink block px-3 py-2 rounded-xl hover:bg-slate-100">Process Payments</a>
        <a href="admin-users.php" class="navlink block px-3 py-2 rounded-xl bg-sky-50 text-sky-700 border border-sky-200 font-semibold">User Management</a>
        <a href="admin-support.php" class="navlink block px-3 py-2 rounded-xl hover:bg-slate-100">Support Tickets</a>
        <div class="pt-4">
          <button id="logoutBtn" class="w-full text-left px-3 py-2 rounded-xl text-red-600 hover:bg-red-50">Logout</button>
        </div>
      </nav>
    </aside>

    <div class="flex-1 lg:ml-72 p-6">
      <h1 class="text-3xl font-bold mb-6 border-b border-sky-500 pb-2 inline-block">User Management</h1>
      
      <div class="bg-white p-6 rounded-xl shadow-lg border border-slate-200">
        <div class="flex justify-between items-center mb-4">
             <p class="text-slate-600">List of all registered customer accounts.</p>
             <button class="px-4 py-2 bg-sky-500 text-white font-medium rounded-lg hover:bg-sky-600 transition duration-150 shadow-md">
                 Add New User
             </button>
        </div>
        
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-sky-50 text-sky-700">
              <tr>
                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider">ID</th>
                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider">Name</th>
                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider">Email</th>
                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider">Registered</th>
                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider">Status</th>
                <th class="px-4 py-3 text-center text-xs font-bold uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700">
              
              <tr class="hover:bg-slate-50">
                <td class="px-4 py-4 whitespace-nowrap font-medium">USR-1001</td>
                <td class="px-4 py-4 whitespace-nowrap">Mozart (Demo)</td>
                <td class="px-4 py-4 whitespace-nowrap">mozart@demo.com</td>
                <td class="px-4 py-4 whitespace-nowrap">2024-01-10</td>
                <td class="px-4 py-4 whitespace-nowrap text-green-600 font-medium">Active</td>
                <td class="px-4 py-4 whitespace-nowrap text-center space-x-3">
                    <button title="Edit User" class="text-amber-500 hover:text-amber-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                    </button>
                    <button title="Block Account" class="text-red-600 hover:text-red-800">
                         <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 16a2 2 0 10-4 0m8 0a2 2 0 10-4 0M12 3a2 2 0 00-2 2v3h4V5a2 2 0 00-2-2z"></path></svg>
                    </button>
                    <button title="Suspend Account" class="text-amber-600 hover:text-amber-800">
                         <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </button>
                </td>
              </tr>
              
              <tr class="hover:bg-slate-50">
                <td class="px-4 py-4 whitespace-nowrap font-medium">USR-1002</td>
                <td class="px-4 py-4 whitespace-nowrap">Maria Callas</td>
                <td class="px-4 py-4 whitespace-nowrap">maria@opera.com</td>
                <td class="px-4 py-4 whitespace-nowrap">2023-05-20</td>
                <td class="px-4 py-4 whitespace-nowrap text-amber-600 font-medium">Suspended</td>
                <td class="px-4 py-4 whitespace-nowrap text-center space-x-3">
                    <button title="Edit User" class="text-amber-500 hover:text-amber-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                    </button>
                    <button title="Unblock" class="text-green-600 hover:text-green-800">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0v4m-4 5h6m-6 0h.01M16 16v-4m0 0h-6m6 0a3 3 0 100-6 3 3 0 000 6z"></path></svg>
                    </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      
    </div>
  </div>

 <script>
  const phpAdmin = <?php echo json_encode($_SESSION['admin'] ?? null, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE); ?>;
  if (phpAdmin) localStorage.setItem('te_admin_user', JSON.stringify(phpAdmin));
  document.getElementById('logoutBtn').addEventListener('click', ()=>{ window.location.href = window.location.pathname + '?logout=1'; });

    // Mise en surbrillance du lien actif (CONSERVÉ)
    document.querySelectorAll('.navlink').forEach(a=>{
      if (a.getAttribute('href') === 'admin-users.php') {
        a.classList.add('bg-sky-50','text-sky-700','border','border-sky-200', 'font-semibold');
      } else {
         a.classList.remove('bg-sky-50','text-sky-700','border','border-sky-200', 'font-semibold');
      }
    });
  </script>
</body>
</html>