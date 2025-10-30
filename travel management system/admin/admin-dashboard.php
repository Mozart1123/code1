<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>TravelEase — Admin Dashboard</title>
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
        <a href="admin-dashboard.php" class="navlink block px-3 py-2 rounded-xl bg-sky-50 text-sky-700 border border-sky-200 font-semibold">Dashboard</a>
        <a href="admin-bookings.php" class="navlink block px-3 py-2 rounded-xl hover:bg-slate-100">Manage Bookings</a>
        <a href="admin-payments.php" class="navlink block px-3 py-2 rounded-xl hover:bg-slate-100">Process Payments</a>
        <a href="admin-users.php" class="navlink block px-3 py-2 rounded-xl hover:bg-slate-100">User Management</a>
        <a href="admin-support.php" class="navlink block px-3 py-2 rounded-xl hover:bg-slate-100">Support Tickets</a>
        <div class="pt-4">
          <button id="logoutBtn" class="w-full text-left px-3 py-2 rounded-xl text-red-600 hover:bg-red-50">Logout</button>
        </div>
      </nav>
    </aside>

    <div class="flex-1 lg:ml-72 p-6">
      <h1 class="text-3xl font-bold mb-6">Admin Overview</h1>
      
      <div class="mb-8 p-4 bg-amber-50 border border-amber-200 text-amber-800 rounded-lg flex justify-between items-start">
        <p class="text-sm font-medium">
            **Action Required:** You have 5 unreviewed receipts awaiting approval and 3 high-priority support tickets.
        </p>
        <button class="text-amber-800 hover:text-amber-900 ml-4 font-bold">&times;</button>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        
        <div class="bg-white p-6 rounded-xl shadow-lg border-t-4 border-sky-500">
          <p class="text-sm font-medium text-slate-500">Total Bookings</p>
          <p class="text-3xl font-bold text-slate-900 mt-1">1,452</p>
          <p class="text-xs text-green-600 mt-2">↑ 12% vs last month</p>
        </div>
        
        <div class="bg-white p-6 rounded-xl shadow-lg border-t-4 border-amber-500">
          <p class="text-sm font-medium text-slate-500">Total Revenue</p>
          <p class="text-3xl font-bold text-slate-900 mt-1">€425,120</p>
          <p class="text-xs text-green-600 mt-2">↑ 8% vs last month</p>
        </div>
        
        <div class="bg-white p-6 rounded-xl shadow-lg border-t-4 border-amber-500">
          <p class="text-sm font-medium text-slate-500">Pending Payments</p>
          <p class="text-3xl font-bold text-slate-900 mt-1">€18,900</p>
          <p class="text-xs text-red-600 mt-2">↓ 5% vs last month</p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-lg border-t-4 border-sky-500">
          <p class="text-sm font-medium text-slate-500">New Users (30 days)</p>
          <p class="text-3xl font-bold text-slate-900 mt-1">345</p>
          <p class="text-xs text-green-600 mt-2">↑ 20% vs last month</p>
        </div>
      </div>

      <div class="bg-white p-6 rounded-xl shadow-lg border border-slate-200">
        <h2 class="text-xl font-bold mb-4 text-slate-800 border-b border-sky-500 pb-2 inline-block">Recent Bookings</h2>
        
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-slate-200">
            <thead class="bg-sky-50 text-sky-700">
              <tr>
                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider">Ref</th>
                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider">Customer</th>
                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider">Route</th>
                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider">Amount</th>
                <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wider">Status</th>
                <th class="px-4 py-3 text-center text-xs font-bold uppercase tracking-wider">View</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700">
              <tr class="hover:bg-slate-50">
                <td class="px-4 py-4 whitespace-nowrap font-medium">BK-2405</td>
                <td class="px-4 py-4 whitespace-nowrap">A. Dubois</td>
                <td class="px-4 py-4 whitespace-nowrap">CDG → EBB</td>
                <td class="px-4 py-4 whitespace-nowrap">€850</td>
                <td class="px-4 py-4 whitespace-nowrap text-green-600 font-medium">Confirmed</td>
                <td class="px-4 py-4 whitespace-nowrap text-center">
                    <button class="text-sky-500 hover:text-sky-700">Details</button>
                </td>
              </tr>
              <tr class="hover:bg-slate-50">
                <td class="px-4 py-4 whitespace-nowrap font-medium">BK-2406</td>
                <td class="px-4 py-4 whitespace-nowrap">B. Chevalier</td>
                <td class="px-4 py-4 whitespace-nowrap">JFK → DXB</td>
                <td class="px-4 py-4 whitespace-nowrap">€1,230</td>
                <td class="px-4 py-4 whitespace-nowrap text-amber-600 font-medium">Pending</td>
                <td class="px-4 py-4 whitespace-nowrap text-center">
                    <button class="text-sky-500 hover:text-sky-700">Details</button>
                </td>
              </tr>
              <tr class="hover:bg-slate-50">
                <td class="px-4 py-4 whitespace-nowrap font-medium">BK-2407</td>
                <td class="px-4 py-4 whitespace-nowrap">C. Lambert</td>
                <td class="px-4 py-4 whitespace-nowrap">LHR → VIE</td>
                <td class="px-4 py-4 whitespace-nowrap">€320</td>
                <td class="px-4 py-4 whitespace-nowrap text-red-600 font-medium">Cancelled</td>
                <td class="px-4 py-4 whitespace-nowrap text-center">
                    <button class="text-sky-500 hover:text-sky-700">Details</button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      
    </div>
  </div>

  <script>
    // NOTE: Pour cet admin dashboard, nous allons simuler un utilisateur admin
    // et déconnecter si l'utilisateur n'est pas "admin" dans les données.
    
    // Simuler un utilisateur admin pour cette page (stocké en session pour ne pas écraser l'utilisateur "normal")
    const adminUser = { name: 'Admin User', role: 'admin' };
    sessionStorage.setItem('te_admin_user', JSON.stringify(adminUser));
    
    const currentUser = JSON.parse(sessionStorage.getItem('te_admin_user') || 'null');
    
    // Rediriger si pas d'utilisateur admin
    if (!currentUser || currentUser.role !== 'admin') { 
        // Si vous avez une page de login admin, rediriger vers celle-ci :
        // window.location.href = 'admin-login.html'; 
        alert('Access Denied: Admin privileges required.');
        window.location.href = 'index.html'; // Rediriger vers la page d'accueil par défaut
    }
    
    document.getElementById('logoutBtn').addEventListener('click', ()=>{
      sessionStorage.removeItem('te_admin_user');
      // Nettoyer également l'utilisateur client si présent
      localStorage.removeItem('te_user'); 
      window.location.href = 'index.html';
    });

    // Marquer le lien "Dashboard" comme actif (déjà fait dans le HTML ci-dessus, mais on le laisse pour la propreté)
    document.querySelectorAll('.navlink').forEach(a=>{
      if (a.getAttribute('href') === 'admin-dashboard.html') {
        a.classList.add('bg-sky-50','text-sky-700','border','border-sky-200', 'font-semibold');
      } else {
        a.classList.remove('bg-sky-50','text-sky-700','border','border-sky-200', 'font-semibold');
      }
    });
    // Dans admin-dashboard.html, dans la balise <script>

async function loadBookings() {
  try {
    // 1. Appel HTTP GET à votre script PHP (Assurez-vous d'utiliser la bonne URL!)
    const response = await fetch('http://localhost/travel-management-system/admin-bookings.php'); // URL D'EXEMPLE !
    
    // Vérifier si la réponse HTTP est OK (code 200)
    if (!response.ok) {
      throw new Error(`HTTP error! status: ${response.status}`);
    }
    
    // 2. Récupérer les données au format JSON
    const result = await response.json(); 

    if (result.success) {
      const bookingsData = result.data;
      console.log('Bookings successfully loaded from MySQL:', bookingsData);
      
      // 3. Mettre à jour votre tableau HTML avec bookingsData
      // ... (code pour insérer les lignes de tableau ici)
      
    } else {
      console.error('API Error:', result.message);
      // Afficher un message d'erreur à l'utilisateur
    }

  } catch (error) {
    console.error('Fetch operation failed:', error);
  }
}

loadBookings();
  </script>
</body>
</html>