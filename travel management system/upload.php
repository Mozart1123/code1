<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>TravelEase — Upload Receipt</title>
  <script src="https://cdn.tailwindcss.com"></script>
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
        
      <div class="flex items-center justify-end mb-6">
        <a href="payments.html" class="text-sky-600 hover:text-sky-700 font-medium">
          ← Back to Payments
        </a>
      </div>
      
      <div class="flex justify-center w-full">
        <div class="max-w-md w-full bg-white rounded-xl shadow-xl border border-slate-200 p-8">
            <h1 class="text-2xl font-bold mb-6 text-slate-900">Upload Receipt</h1>
            
            <form id="uploadForm" class="space-y-6">
                
                <div>
                    <label for="reference" class="block text-sm font-medium text-slate-700 mb-1">Receipt Reference</label>
                    <input type="text" id="reference" placeholder="Enter reference number" required
                        class="w-full px-4 py-2.5 rounded-lg border border-slate-300 shadow-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Amount</label>
                    <div class="flex gap-2">
                        <select class="px-3 py-2.5 rounded-lg border border-slate-300 shadow-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 focus:outline-none">
                            <option>USD</option>
                            <option>EUR</option>
                            <option>GBP</option>
                        </select>
                        <input type="number" step="0.01" placeholder="0.00" required
                            class="flex-1 px-4 py-2.5 rounded-lg border border-slate-300 shadow-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label for="date" class="block text-sm font-medium text-slate-700 mb-1">Receipt Date</label>
                    <div class="relative">
                        <input type="text" id="date" placeholder="dd/mm/yyyy" required
                            class="w-full px-4 py-2.5 rounded-lg border border-slate-300 shadow-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 focus:outline-none">
                        <svg class="w-5 h-5 absolute right-3 top-1/2 transform -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Upload Receipt Image</label>
                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-slate-300 border-dashed rounded-lg">
                        <div class="space-y-1 text-center">
                            <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <div class="flex text-sm text-slate-600">
                                <label class="relative cursor-pointer rounded-md font-medium text-sky-600 hover:text-sky-500">
                                    <span>Upload a file</span>
                                    <input type="file" class="sr-only" accept="image/*">
                                </label>
                                <p class="pl-1">or drag and drop</p>
                            </div>
                            <p class="text-xs text-slate-500">PNG, JPG, GIF up to 10MB</p>
                        </div>
                    </div>
                </div>

                <div class="pt-2 flex justify-end gap-3">
                    <a href="payments.html" 
                        class="px-5 py-2.5 rounded-lg border border-slate-300 text-slate-700 font-medium hover:bg-slate-50 transition">
                        Cancel
                    </a>
                    <button type="submit" 
                        class="px-5 py-2.5 bg-sky-500 text-white font-medium rounded-lg hover:bg-sky-600 transition duration-150 shadow-md">
                        Upload Receipt
                    </button>
                </div>
            </form>
        </div>
      </div>
    </div>
  </div>

  <?php
session_start();
if (isset($_GET['logout'])) { session_unset(); session_destroy(); header('Location: index.html'); exit; }
if (!isset($_SESSION['user'])) { header('Location: index.html'); exit; }
?>
  <script>
    const phpUser = <?php echo json_encode($_SESSION['user'] ?? null, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE); ?>;
    if (phpUser) localStorage.setItem('te_user', JSON.stringify(phpUser));
    document.getElementById('logoutBtn').addEventListener('click', ()=>{ window.location.href = window.location.pathname + '?logout=1'; });

    // Logic for user authentication and logout (Kept intact)
    const demoUser = JSON.parse(localStorage.getItem('te_user') || 'null');
    if (!demoUser) { window.location.href = 'index.html'; }
    document.getElementById('logoutBtn').addEventListener('click', ()=>{
      localStorage.removeItem('te_user');
      localStorage.removeItem('sr_session');
      sessionStorage.removeItem('sr_session');
      window.location.href = 'index.html';
    });

    // Simple demo form submission handler
    document.getElementById('uploadForm').addEventListener('submit', (e) => {
      e.preventDefault();
      alert('Receipt upload simulation complete!');
      // Redirection vers la page Payments après l'upload
      window.location.href = 'payments.html';
    });
    
    // NOTE: Le lien 'Payments' dans la barre latérale NE SERA PAS marqué comme actif sur cette page, 
    // car le script ne vérifie que 'payments.html'. C'est le comportement attendu pour un sous-écran.
  </script>
</body>
</html>