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
  <title>TravelEase — Admin: Support Tickets</title>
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
        <a href="admin-users.php" class="navlink block px-3 py-2 rounded-xl hover:bg-slate-100">User Management</a>
        <a href="admin-support.php" class="navlink block px-3 py-2 rounded-xl bg-sky-50 text-sky-700 border border-sky-200 font-semibold">Support Tickets</a>
        <div class="pt-4">
          <button id="logoutBtn" class="w-full text-left px-3 py-2 rounded-xl text-red-600 hover:bg-red-50">Logout</button>
        </div>
      </nav>
    </aside>

    <div class="flex-1 lg:ml-72 p-6">
      <h1 class="text-3xl font-bold mb-6 border-b border-sky-500 pb-2 inline-block">Support Tickets</h1>
      
      <div class="bg-white p-6 rounded-xl shadow-lg border border-slate-200">
        <div class="flex justify-between items-center mb-4">
             <p class="text-slate-600">Review all messages and attachments sent by users.</p>
             <button class="px-4 py-2 bg-amber-500 text-white font-medium rounded-lg hover:bg-amber-600 transition duration-150 shadow-md">
                 5 High Priority
             </button>
        </div>
        
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-sky-50 text-sky-700">
              <tr>
                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider">ID</th>
                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider">Subject</th>
                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider">User</th>
                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider">Priority</th>
                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider">Attachment</th>
                <th class="px-4 py-3 text-center text-xs font-bold uppercase tracking-wider">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700">
              
              <tr class="hover:bg-amber-50">
                <td class="px-4 py-4 whitespace-nowrap font-medium">TKT-0010</td>
                <td class="px-4 py-4 whitespace-nowrap">Payment error on BK-2402</td>
                <td class="px-4 py-4 whitespace-nowrap">Sophie Dubois</td>
                <td class="px-4 py-4 whitespace-nowrap text-red-600 font-medium">High</td>
                <td class="px-4 py-4 whitespace-nowrap text-green-600 font-medium">Yes</td>
                <td class="px-4 py-4 whitespace-nowrap text-center space-x-3">
                    <button title="View Message/Photo" class="text-sky-500 hover:text-sky-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                    </button>
                    <button title="Mark as Resolved" class="text-green-600 hover:text-green-800">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </button>
                </td>
              </tr>
              
              <tr class="hover:bg-slate-50">
                <td class="px-4 py-4 whitespace-nowrap font-medium">TKT-0011</td>
                <td class="px-4 py-4 whitespace-nowrap">Question about luggage policy</td>
                <td class="px-4 py-4 whitespace-nowrap">Jean Martin</td>
                <td class="px-4 py-4 whitespace-nowrap text-sky-600 font-medium">Low</td>
                <td class="px-4 py-4 whitespace-nowrap text-red-600 font-medium">No</td>
                <td class="px-4 py-4 whitespace-nowrap text-center space-x-3">
                    <button title="View Message/Photo" class="text-sky-500 hover:text-sky-700">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                    </button>
                    <button title="Mark as Resolved" class="text-green-600 hover:text-green-800">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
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

    // NOTE: L'AUTH EST DÉSACTIVÉE POUR LA DÉMO.

    document.getElementById('logoutBtn').addEventListener('click', ()=>{
      sessionStorage.removeItem('te_admin_user');
      localStorage.removeItem('te_user'); 
      window.location.href = 'index.html';
    });
    
    // Mise en surbrillance du lien actif (CONSERVÉ)
    document.querySelectorAll('.navlink').forEach(a=>{
      if (a.getAttribute('href') === 'admin-bookings.html') {
        a.classList.add('bg-sky-50','text-sky-700','border','border-sky-200', 'font-semibold');
      } else {
         a.classList.remove('bg-sky-50','text-sky-700','border','border-sky-200', 'font-semibold');
      }
    });
  </script>
  </script>
</body>
</html>