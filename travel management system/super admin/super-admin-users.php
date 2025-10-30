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
  <title>TravelEase — Super Admin: Manage Admins</title>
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
        <a href="super-admin-dashboard.html" class="navlink block px-3 py-2 rounded-xl hover:bg-slate-700">Dashboard</a>
        <a href="super-admin-users.html" class="navlink block px-3 py-2 rounded-xl bg-sky-500/20 text-sky-300 font-semibold border border-sky-600">Manage Admins</a>
        <a href="super-admin-settings.html" class="navlink block px-3 py-2 rounded-xl hover:bg-slate-700">System Config</a>
        <div class="pt-4">
          <button id="logoutBtn" class="w-full text-left px-3 py-2 rounded-xl text-red-400 hover:bg-red-900/50">Logout</button>
        </div>
      </nav>
    </aside>

    <div class="flex-1 lg:ml-72 p-6">
      <h1 class="text-3xl font-bold mb-6 border-b border-sky-500 pb-2 inline-block">Manage Admin Accounts</h1>
      
      <div class="bg-white p-6 rounded-xl shadow-lg border border-slate-200">
        <div class="flex justify-between items-center mb-4">
             <p class="text-slate-600">Create, modify, or revoke system administrator privileges.</p>
             <button class="px-4 py-2 bg-sky-500 text-white font-medium rounded-lg hover:bg-sky-600 transition duration-150 shadow-md">
                 Add New Admin
             </button>
        </div>
        
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-sky-50 text-sky-700">
              <tr>
                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider">ID</th>
                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider">Name</th>
                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider">Email</th>
                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider">Role</th>
                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider">Status</th>
                <th class="px-4 py-3 text-center text-xs font-bold uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700">
              
              <tr class="bg-sky-50/50 hover:bg-sky-100">
                <td class="px-4 py-4 whitespace-nowrap font-bold">ADM-0001</td>
                <td class="px-4 py-4 whitespace-nowrap">S. Admin (You)</td>
                <td class="px-4 py-4 whitespace-nowrap">super@travelease.com</td>
                <td class="px-4 py-4 whitespace-nowrap text-sky-700 font-bold">SUPER ADMIN</td>
                <td class="px-4 py-4 whitespace-nowrap text-green-600 font-medium">Active</td>
                <td class="px-4 py-4 whitespace-nowrap text-center space-x-3">
                    <span class="text-slate-400 text-sm">System Root</span>
                </td>
              </tr>
              
              <tr class="hover:bg-slate-50">
                <td class="px-4 py-4 whitespace-nowrap font-medium">ADM-0002</td>
                <td class="px-4 py-4 whitespace-nowrap">Alice Dupont</td>
                <td class="px-4 py-4 whitespace-nowrap">alice@travelease.com</td>
                <td class="px-4 py-4 whitespace-nowrap text-slate-700">Admin</td>
                <td class="px-4 py-4 whitespace-nowrap text-green-600 font-medium">Active</td>
                <td class="px-4 py-4 whitespace-nowrap text-center space-x-3">
                    <button title="Edit Role" class="text-amber-500 hover:text-amber-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                    </button>
                    <button title="Suspend Account" class="text-amber-600 hover:text-amber-800">
                         <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </button>
                    <button title="Delete Account" class="text-red-600 hover:text-red-800">
                         <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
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
    // ⚠️ ATTENTION : L'authentification Super Admin est désactivée pour la démo.
    
    // Déconnexion Super Admin
    document.getElementById('logoutBtn').addEventListener('click', ()=>{
      sessionStorage.removeItem('te_super_admin_user');
      sessionStorage.removeItem('te_admin_user'); 
      localStorage.removeItem('te_user'); 
      window.location.href = 'index.html';
    });
    
    // Mise en surbrillance du lien actif
    document.querySelectorAll('.navlink').forEach(a=>{
      // Le Super Admin a un thème de barre latérale différent (sombre)
      if (a.getAttribute('href') === 'super-admin-users.html') {
        a.classList.add('bg-sky-500/20','text-sky-300','border','border-sky-600', 'font-semibold');
      } else {
         a.classList.remove('bg-sky-500/20','text-sky-300','border','border-sky-600', 'font-semibold');
      }
    });

    const phpSuper = <?php echo json_encode($_SESSION['super_admin'] ?? null, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE); ?>;
    if (phpSuper) sessionStorage.setItem('te_super_admin_user', JSON.stringify(phpSuper));
    document.getElementById('logoutBtn').addEventListener('click', ()=>{ window.location.href = window.location.pathname + '?logout=1'; });
  </script>
</body>
</html>