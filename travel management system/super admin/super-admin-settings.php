<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>TravelEase — Super Admin: System Configuration</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    html,body{font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto,sans-serif}
    /* Styles pour l'icône de chargement */
    .spinner {
      border: 4px solid rgba(255, 255, 255, 0.3);
      border-top: 4px solid white;
      border-radius: 50%;
      width: 24px;
      height: 24px;
      animation: spin 1s linear infinite;
    }
    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
    /* Style de l'icône de confirmation */
    .check-icon {
        width: 24px;
        height: 24px;
    }
  </style>
</head>
<body class="bg-slate-50 text-slate-900">
  
  <div id="toast-notification" class="fixed top-5 right-5 z-50 transition-transform duration-300 transform translate-x-full">
    <div class="bg-slate-800 text-white p-4 rounded-xl shadow-2xl flex items-center space-x-3 min-w-[250px]">
      <div id="toast-icon">
        </div>
      <span id="toast-message" class="font-medium">Settings saved successfully.</span>
    </div>
  </div>
  <div class="min-h-screen flex">
    <aside class="fixed lg:static inset-y-0 left-0 z-40 w-72 bg-slate-800 text-white border-r border-slate-700 p-4">
      <div class="h-16 flex items-center gap-2 border-b border-slate-700 mb-4">
        <div class="w-9 h-9 rounded-2xl bg-sky-500 text-white flex items-center justify-center">⁂</div>
        <span class="font-extrabold text-lg">Super Admin</span>
      </div>

      <nav class="space-y-1">
        <a href="super-admin-dashboard.html" class="navlink block px-3 py-2 rounded-xl hover:bg-slate-700">Dashboard</a>
        <a href="super-admin-users.html" class="navlink block px-3 py-2 rounded-xl hover:bg-slate-700">Manage Admins</a>
        <a href="super-admin-settings.html" class="navlink block px-3 py-2 rounded-xl bg-sky-500/20 text-sky-300 font-semibold border border-sky-600">System Config</a>
        <div class="pt-4">
          <button id="logoutBtn" class="w-full text-left px-3 py-2 rounded-xl text-red-400 hover:bg-red-900/50">Logout</button>
        </div>
      </nav>
    </aside>

    <div class="flex-1 lg:ml-72 p-6">
      <h1 class="text-3xl font-bold mb-6 border-b border-sky-500 pb-2 inline-block">System Configuration</h1>
      
      <p class="text-slate-600 mb-8 max-w-3xl">Modify global settings, financial parameters, and application status. Changes here affect all users and transactions.</p>

      <div class="space-y-8 max-w-3xl">
          
          <div class="bg-white p-6 rounded-xl shadow-lg border border-slate-200">
              <h2 class="text-xl font-bold text-slate-800 mb-4 pb-2 border-b border-slate-100">Financial Settings</h2>
              
              <form id="financial-form" class="space-y-4">
                  <div>
                      <label for="primary_currency" class="block text-sm font-medium text-slate-700">Primary Currency</label>
                      <select id="primary_currency" class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:ring-sky-500 focus:border-sky-500">
                          <option>EUR (€) - Euro</option>
                          <option>USD ($) - US Dollar</option>
                          <option>GBP (£) - British Pound</option>
                      </select>
                  </div>

                  <div>
                      <label for="commission_rate" class="block text-sm font-medium text-slate-700">Default Commission Rate (%)</label>
                      <input type="number" id="commission_rate" value="5.00" step="0.01" required
                          class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:ring-sky-500 focus:border-sky-500">
                  </div>
                  
                  <div class="pt-4 border-t border-slate-100 flex justify-end">
                      <button type="submit" class="px-5 py-2 bg-sky-500 text-white font-medium rounded-lg hover:bg-sky-600 transition duration-150">
                          Save Financial Settings
                      </button>
                  </div>
              </form>
          </div>

          <div class="bg-white p-6 rounded-xl shadow-lg border border-slate-200">
              <h2 class="text-xl font-bold text-slate-800 mb-4 pb-2 border-b border-slate-100">Application Status & Maintenance</h2>
              
              <form id="status-form" class="space-y-6">
                  <div>
                      <label for="maintenance_mode" class="block text-sm font-medium text-slate-700 mb-2">Maintenance Mode</label>
                      <div class="flex items-center space-x-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                          <input type="checkbox" id="maintenance_mode" class="h-5 w-5 text-red-600 border-red-300 rounded focus:ring-red-500">
                          <span class="text-sm font-medium text-red-800">Activate Maintenance Mode (Blocks public access)</span>
                      </div>
                      <p class="mt-2 text-xs text-slate-500">Only Super Admins will be able to access the site if this mode is active.</p>
                  </div>

                  <div>
                      <label class="block text-sm font-medium text-slate-700 mb-2">System Cache</label>
                      <button type="button" class="px-5 py-2 border border-amber-500 text-amber-700 font-medium rounded-lg hover:bg-amber-50 transition duration-150">
                          Clear All Caches
                      </button>
                      <p class="mt-2 text-xs text-slate-500">Use this to force all users to fetch fresh data.</p>
                  </div>
                  
                  <div class="pt-4 border-t border-slate-100 flex justify-end">
                      <button type="submit" class="px-5 py-2 bg-sky-500 text-white font-medium rounded-lg hover:bg-sky-600 transition duration-150">
                          Update System Status
                      </button>
                  </div>
              </form>
          </div>
          
      </div>

    </div>
  </div>

  <script>
    // ---------------------------------------------
    // GESTION DES NOTIFICATIONS (TOAST) - NOUVEAU
    // ---------------------------------------------
    const toast = document.getElementById('toast-notification');
    const toastMessage = document.getElementById('toast-message');
    const toastIconContainer = document.getElementById('toast-icon');
    
    // Simule l'envoi des données (délai de 1.5s)
    async function simulateDataSave(message) {
        // 1. Afficher l'état de chargement
        toastMessage.textContent = 'Saving settings...';
        toastIconContainer.innerHTML = '<div class="spinner"></div>';
        toast.classList.remove('translate-x-full'); // Afficher le toast
        
        // Simuler le délai de la requête backend
        await new Promise(resolve => setTimeout(resolve, 1500)); 
        
        // 2. Afficher l'état de succès
        toastMessage.textContent = message;
        // Icône de confirmation (SVG)
        toastIconContainer.innerHTML = `
            <svg class="check-icon text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>`;

        // 3. Masquer le toast après 2.5 secondes
        setTimeout(() => {
            toast.classList.add('translate-x-full'); // Masquer
        }, 2500);
    }

    // ---------------------------------------------
    // GESTION DES FORMULAIRES (MODIFIÉ)
    // ---------------------------------------------
    
    // Gestion du formulaire "Financial Settings"
    document.getElementById('financial-form').addEventListener('submit', (e) => {
        e.preventDefault();
        // Lancer la notification de chargement/succès
        simulateDataSave('Financial Settings updated successfully!');
    });
    
    // Gestion du formulaire "Application Status"
    document.getElementById('status-form').addEventListener('submit', (e) => {
        e.preventDefault();
        // Lancer la notification de chargement/succès
        simulateDataSave('System Status updated successfully!');
    });
    
    // ---------------------------------------------
    // GESTION DU MENU (EXISTANT)
    // ---------------------------------------------
    
    // Déconnexion Super Admin
    document.getElementById('logoutBtn').addEventListener('click', ()=>{
      sessionStorage.removeItem('te_super_admin_user');
      sessionStorage.removeItem('te_admin_user'); 
      localStorage.removeItem('te_user'); 
      // go to root index (one level up)
      window.location.href = '../index.html';
    });
    
    // Mise en surbrillance du lien actif
    document.querySelectorAll('.navlink').forEach(a=>{
      if (a.getAttribute('href') === 'super-admin-settings.html') {
        a.classList.add('bg-sky-500/20','text-sky-300','border','border-sky-600', 'font-semibold');
      } else {
         a.classList.remove('bg-sky-500/20','text-sky-300','border','border-sky-600', 'font-semibold');
      }
    });

  </script>
</body>
</html>