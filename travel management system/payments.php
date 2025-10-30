<?php
session_start();
if (isset($_GET['logout'])) { session_unset(); session_destroy(); header('Location: index.html'); exit; }
if (!isset($_SESSION['user'])) { header('Location: index.html'); exit; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>TravelEase — Payments</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/@supabase/supabase-js@2"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>html,body{font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto,sans-serif}</style>
</head>
<body class="bg-slate-50 text-slate-900">
  <div class="min-h-screen flex">
    <aside class="fixed lg:static inset-y-0 left-0 z-40 w-72 bg-white border-r border-slate-200 p-4">
      <div class="h-16 flex items-center gap-2 border-b border-slate-100 mb-4">
        <div class="w-9 h-9 rounded-2xl bg-sky-500 text-white flex items-center justify-center">≡</div>
        <span class="font-extrabold text-lg">TravelEase</span>
      </div>

     <nav class="space-y-1">
        <a href="dashboard.php" class="navlink block px-3 py-2 rounded-xl hover:bg-slate-100">Dashboard</a>
        <a href="bookings.php" class="navlink block px-3 py-2 rounded-xl hover:bg-slate-100">My Bookings</a>
        <a href="payments.php" class="navlink block px-3 py-2 rounded-xl hover:bg-slate-100">Payments</a>
        <a href="profile.php" class="navlink block px-3 py-2 rounded-xl hover:bg-slate-100">Profile</a>
        <a href="support.php" class="navlink block px-3 py-2 rounded-xl hover:bg-slate-100">Support</a>
        <div class="pt-4">
          <button id="logoutBtn" class="w-full text-left px-3 py-2 rounded-xl text-red-600 hover:bg-red-50">Logout</button>
        </div>
      </nav>
    </aside>

    <div class="flex-1 lg:ml-72 p-6">
      <h1 class="text-2xl font-bold mb-4">Payments & Receipts</h1>
      <p class="text-slate-600 mb-6">Manage your payment receipts and view posted transactions.</p>
      
      <div class="mb-10 bg-white rounded-xl shadow-lg border border-slate-200">
        <div class="flex justify-between items-center p-4 bg-white rounded-t-xl">
            <h2 class="text-xl font-semibold text-slate-800">Receipt List</h2>
            <a href="upload.html" class="px-4 py-2 bg-sky-500 text-white font-medium rounded-lg hover:bg-sky-600 transition duration-150 shadow-md">
                Upload Receipt
            </a>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-sky-700 text-white">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Ref #</th>
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Posting Date</th>
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Bank</th>
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Currency</th>
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-center text-xs font-bold uppercase tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-4 whitespace-nowrap">RT13888</td>
                       
                        <td class="px-6 py-4 whitespace-nowrap">Absa : USD</td>
                        <td class="px-6 py-4 whitespace-nowrap">USD</td>
                        <td class="px-6 py-4 whitespace-nowrap">$0</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sky-600 font-medium">Open</td>
                        <td class="px-6 py-4 whitespace-nowrap text-center space-x-2">
                            <button title="Edit" class="text-sky-500 hover:text-sky-700">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-7-9l4 4m-4-4l-9 9 4 4 9-9-4-4zM15 2l2 2m-2-2l2 2m-4-4l-9 9 4 4 9-9-4-4z"></path></svg>
                            </button>
                        </td>
                    </tr>
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-4 whitespace-nowrap">RT18506</td>
                        <td class="px-6 py-4 whitespace-nowrap">2024-07-24</td>
                        <td class="px-6 py-4 whitespace-nowrap">Absa : USD</td>
                        <td class="px-6 py-4 whitespace-nowrap">USD</td>
                        <td class="px-6 py-4 whitespace-nowrap">$5</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sky-600 font-medium">Open</td>
                        <td class="px-6 py-4 whitespace-nowrap text-center space-x-2">
                            <button title="Edit" class="text-sky-500 hover:text-sky-700">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-7-9l4 4m-4-4l-9 9 4 4 9-9-4-4zM15 2l2 2m-2-2l2 2m-4-4l-9 9 4 4 9-9-4-4z"></path></svg>
                            </button>
                        </td>
                    </tr>
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-4 whitespace-nowrap">RT29741</td>
                        <td class="px-6 py-4 whitespace-nowrap">2024-10-24</td>
                        <td class="px-6 py-4 whitespace-nowrap">Absa : USD</td>
                        <td class="px-6 py-4 whitespace-nowrap">USD</td>
                        <td class="px-6 py-4 whitespace-nowrap">$220</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sky-600 font-medium">Open</td>
                        <td class="px-6 py-4 whitespace-nowrap text-center space-x-2">
                            <button title="Edit" class="text-sky-500 hover:text-sky-700">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-7-9l4 4m-4-4l-9 9 4 4 9-9-4-4zM15 2l2 2m-2-2l2 2m-4-4l-9 9 4 4 9-9-4-4z"></path></svg>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
      </div>

      <div class="bg-white rounded-xl shadow-lg border border-slate-200">
        <div class="p-4 bg-sky-700 text-white rounded-t-xl">
            <h2 class="text-xl font-bold">Posted Receipts</h2>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50 text-slate-500">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Ref #</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Posting Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Bank</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Currency</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-center text-xs font-medium uppercase tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-4 whitespace-nowrap">RT13889</td>
                       
                            <button title="View Details" class="text-sky-500 hover:text-sky-700">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            </button>
                        </td>
                    </tr>
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-4 whitespace-nowrap">RT13903</td>
                        <td class="px-6 py-4 whitespace-nowrap">2024-06-06</td>
                        <td class="px-6 py-4 whitespace-nowrap">Absa : USD</td>
                        <td class="px-6 py-4 whitespace-nowrap">USD</td>
                        <td class="px-6 py-4 whitespace-nowrap">$913</td>
                        <td class="px-6 py-4 whitespace-nowrap text-green-600 font-medium">Released</td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <button title="View Details" class="text-sky-500 hover:text-sky-700">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            </button>
                        </td>
                    </tr>
                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-4 whitespace-nowrap">RT18508</td>
                        <td class="px-6 py-4 whitespace-nowrap">2024-07-24</td>
                        <td class="px-6 py-4 whitespace-nowrap">Absa : USD</td>
                        <td class="px-6 py-4 whitespace-nowrap">USD</td>
                        <td class="px-6 py-4 whitespace-nowrap">$3</td>
                        <td class="px-6 py-4 whitespace-nowrap text-green-600 font-medium">Released</td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <button title="View Details" class="text-sky-500 hover:text-sky-700">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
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
    // Logic for user authentication and logout
    const demoUser = JSON.parse(localStorage.getItem('te_user') || 'null');
    if (!demoUser) { window.location.href = 'index.html'; }
    document.getElementById('logoutBtn').addEventListener('click', ()=>{
      localStorage.removeItem('te_user'); localStorage.removeItem('sr_session'); sessionStorage.removeItem('sr_session');
      window.location.href = 'index.html';
    });

    // Mark active navlink (Payments) using Sky Blue theme
    document.querySelectorAll('.navlink').forEach(a=>{
      if (a.getAttribute('href') === location.pathname.split('/').pop()) {
        a.classList.add('bg-sky-50','text-sky-700','border','border-sky-200','font-semibold');
      }
    });
  </script>
</body>
</html>