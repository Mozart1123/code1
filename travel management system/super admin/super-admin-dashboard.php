<?php
session_start();
if (isset($_GET['logout'])) { session_unset(); session_destroy(); header('Location: ../index.html'); exit; }
if (!isset($_SESSION['super_admin'])) { header('Location: ../index.html'); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>TravelEase — Super Admin Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>html,body{font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto,sans-serif}</style>
</head>
<body class="bg-slate-50 text-slate-900">
  <div class="min-h-screen flex">
    <aside class="fixed lg:static inset-y-0 left-0 z-40 w-72 bg-slate-800 text-white border-r border-slate-700 p-4">
      <div class="h-16 flex items-center gap-2 border-b border-slate-700 mb-4">
        <div class="w-9 h-9 rounded-2xl bg-sky-500 text-white flex items-center justify-center">⁂</div>
        <span class="font-extrabold text-lg">Super Admin</span>
      </div>

      <nav class="space-y-1">
        <a href="super-admin-dashboard.html" class="navlink block px-3 py-2 rounded-xl bg-sky-500/20 text-sky-300 font-semibold border border-sky-600">Dashboard</a>
        <a href="super-admin-users.html" class="navlink block px-3 py-2 rounded-xl hover:bg-slate-700">Manage Admins</a>
        <a href="super-admin-settings.html" class="navlink block px-3 py-2 rounded-xl hover:bg-slate-700">System Config</a>
        <div class="pt-4">
          <button id="logoutBtn" class="w-full text-left px-3 py-2 rounded-xl text-red-400 hover:bg-red-900/50">Logout</button>
        </div>
      </nav>
    </aside>

    <div class="flex-1 lg:ml-72 p-6">
      <h1 class="text-3xl font-bold mb-6">System Overview (Super Admin)</h1>
      
      <div class="mb-8 p-4 bg-red-100 border border-red-400 text-red-800 rounded-lg flex justify-between items-start">
        <p class="text-sm font-medium">
            **CRITICAL ALERT:** Database replication lag detected. Immediate attention required by DevOps team.
        </p>
        <button class="text-red-800 hover:text-red-900 ml-4 font-bold">&times;</button>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
        
        <div class="bg-white p-6 rounded-xl shadow-lg border-t-4 border-sky-500">
          <p class="text-sm font-medium text-slate-500">Active Admin Accounts</p>
          <p class="text-3xl font-bold text-slate-900 mt-1">12</p>
          <p class="text-xs text-sky-600 mt-2">1 Super Admin, 11 Admins</p>
        </div>
        
        <div class="bg-white p-6 rounded-xl shadow-lg border-t-4 border-amber-500">
          <p class="text-sm font-medium text-slate-500">Annual System Uptime</p>
          <p class="text-3xl font-bold text-slate-900 mt-1">99.98%</p>
          <p class="text-xs text-green-600 mt-2">Status: Stable</p>
        </div>
        
        <div class="bg-white p-6 rounded-xl shadow-lg border-t-4 border-red-500">
          <p class="text-sm font-medium text-slate-500">DB Connection Load</p>
          <p class="text-3xl font-bold text-slate-900 mt-1">85%</p>
          <p class="text-xs text-red-600 mt-2">↑ High Traffic Peak</p>
        </div>
      </div>

      <div class="bg-white p-6 rounded-xl shadow-lg border border-slate-200">
        <h2 class="text-xl font-bold mb-4 text-slate-800 border-b border-sky-500 pb-2 inline-block">Recent Admin Activity</h2>
        
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-sky-50 text-sky-700">
              <tr>
                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider">Timestamp</th>
                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider">Admin User</th>
                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider">Action Type</th>
                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider">Details</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700">
              <tr class="hover:bg-slate-50">
                <td class="px-4 py-4 whitespace-nowrap">14:05:22</td>
                <td class="px-4 py-4 whitespace-nowrap font-medium">Alice (Admin)</td>
                <td class="px-4 py-4 whitespace-nowrap text-green-600">Booking Confirmed</td>
                <td class="px-4 py-4">Approved BK-2401 payment.</td>
              </tr>
              <tr class="hover:bg-slate-50">
                <td class="px-4 py-4 whitespace-nowrap">14:02:40</td>
                <td class="px-4 py-4 whitespace-nowrap font-medium">Bob (Admin)</td>
                <td class="px-4 py-4 whitespace-nowrap text-amber-600">User Suspended</td>
                <td class="px-4 py-4">Suspended USR-1002 for 7 days.</td>
              </tr>
              <tr class="hover:bg-slate-50">
                <td class="px-4 py-4 whitespace-nowrap">13:50:11</td>
                <td class="px-4 py-4 whitespace-nowrap font-medium">SUPER ADMIN</td>
                <td class="px-4 py-4 whitespace-nowrap text-red-600">Admin Account Deleted</td>
                <td class="px-4 py-4">Deleted old test account 'Zeta'.</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      
    </div>
  </div>

  <script>
    // ⚠️ ATTENTION : L'authentification Super Admin est désactivée pour la démo.
    // Pour que cela fonctionne, vous devez ouvrir cette page directement.

    // Déconnexion Super Admin — trigger PHP handler which now redirects to ../index.html
    const phpSuper = <?php echo json_encode($_SESSION['super_admin'] ?? null, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE); ?>;
    if (phpSuper) sessionStorage.setItem('te_super_admin_user', JSON.stringify(phpSuper));
    document.getElementById('logoutBtn').addEventListener('click', ()=>{ window.location.href = window.location.pathname + '?logout=1'; });
  </script>
</body>
</html>