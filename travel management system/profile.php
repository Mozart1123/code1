<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>TravelEase — Profile</title>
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
      <h1 class="text-2xl font-bold mb-4">Profile</h1>
      <p class="text-slate-600 mb-6">Manage your personal information and contact details.</p>
      
      <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-lg max-w-2xl">
        
        <div class="flex items-center mb-6 border-b border-slate-100 pb-6">
            
            <div class="w-20 h-20 rounded-full bg-slate-200 flex items-center justify-center mr-6 border-4 border-sky-500 overflow-hidden">
                <svg class="w-16 h-16 text-slate-500" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 4a4 4 0 100 8 4 4 0 000-8zm0 10c4.42 0 8 1.79 8 4v2H4v-2c0-2.21 3.58-4 8-4z"/>
                </svg>
            </div>
            
            <div>
                <h2 class="text-xl font-bold text-slate-900" id="userNameDisplay">Traveler Name</h2>
                <p class="text-slate-600" id="userEmailDisplay">traveler@example.com</p>
                <button class="mt-2 text-sm text-sky-600 hover:text-sky-700 font-medium">Change Photo</button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-6">
            
            <div>
                <label class="block text-sm font-medium text-slate-700">Full Name</label>
                <p class="mt-1 text-slate-900 font-semibold" id="nameField">John Doe</p>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-slate-700">Email Address</label>
                <p class="mt-1 text-slate-900 font-semibold" id="emailField">john.doe@travelease.com</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700">Phone Number</label>
                <p class="mt-1 text-slate-900 font-semibold" id="phoneField">+1 555 123 4567</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700">Nationality</label>
                <p class="mt-1 text-slate-900 font-semibold" id="nationalityField">French</p>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-slate-700">Date of Birth</label>
                <p class="mt-1 text-slate-900 font-semibold" id="dobField">1985-10-25</p>
            </div>
        </div>
        
        <div class="mt-8 pt-6 border-t border-slate-100 flex justify-end">
            <button class="px-5 py-2 bg-sky-500 text-white font-medium rounded-lg hover:bg-sky-600 transition duration-150 shadow-md">
                Edit Profile
            </button>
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

    const demoUser = JSON.parse(localStorage.getItem('te_user') || 'null');
    
    // 1. Logique de connexion/déconnexion
    if (!demoUser) { window.location.href = 'index.html'; }
    document.getElementById('logoutBtn').addEventListener('click', ()=>{
      localStorage.removeItem('te_user'); 
      localStorage.removeItem('sr_session'); 
      sessionStorage.removeItem('sr_session');
      window.location.href = 'index.html';
    });

    // 2. Population des champs avec des données de démonstration (pour l'affichage)
    const name = demoUser?.name || 'John Doe';
    const email = demoUser?.email || 'john.doe@travelease.com';

    document.getElementById('userNameDisplay').textContent = name;
    document.getElementById('userEmailDisplay').textContent = email;
    document.getElementById('nameField').textContent = name;
    document.getElementById('emailField').textContent = email;
    document.getElementById('phoneField').textContent = demoUser?.phone || '+1 555 123 4567';
    document.getElementById('nationalityField').textContent = demoUser?.nationality || 'French';
    document.getElementById('dobField').textContent = demoUser?.dob || '1985-10-25';


    // 3. Marquer le lien "Profile" comme actif (Bleu Ciel)
    document.querySelectorAll('.navlink').forEach(a=>{
      if (a.getAttribute('href') === location.pathname.split('/').pop()) {
        a.classList.add('bg-sky-50','text-sky-700','border','border-sky-200', 'font-semibold');
      }
    });
  </script>
</body>
</html>