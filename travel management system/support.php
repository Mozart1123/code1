<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>TravelEase — Support</title>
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
      <h1 class="text-2xl font-bold mb-4">Contact Support</h1>
      <p class="text-slate-600 mb-6">Describe your issue below and attach any relevant photo evidence for a quicker resolution.</p>
      
      <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-lg max-w-2xl">
        <form id="supportForm" class="space-y-6">
            
            <div>
                <label for="subject" class="block text-sm font-medium text-slate-700 mb-1">Subject</label>
                <input type="text" id="subject" placeholder="E.g., Issue with Booking BK-2401" required
                    class="w-full px-4 py-2.5 rounded-lg border border-slate-300 shadow-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 focus:outline-none">
            </div>

            <div>
                <label for="message" class="block text-sm font-medium text-slate-700 mb-1">Detailed Message</label>
                <textarea id="message" rows="5" placeholder="Please describe your difficulty or question in detail." required
                    class="w-full px-4 py-2.5 rounded-lg border border-slate-300 shadow-sm focus:ring-2 focus:ring-sky-500 focus:border-sky-500 focus:outline-none"></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Attach Photo (Optional)</label>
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
                        <p class="text-xs text-slate-500">Max size 5MB (JPG, PNG)</p>
                    </div>
                </div>
            </div>

            <div class="pt-4 flex justify-end">
                <button type="submit" 
                    class="px-6 py-2.5 bg-sky-500 text-white font-medium rounded-lg hover:bg-sky-600 transition duration-150 shadow-md">
                    Submit Request
                </button>
            </div>
        </form>
      </div>

      <div class="mt-8 p-4 bg-sky-50 border border-sky-200 text-slate-700 rounded-lg max-w-2xl">
          <p class="font-semibold mb-2">Need immediate assistance?</p>
          <p class="text-sm">
            You can also reach us directly via:
            <span class="ml-4 font-medium">Email: <a href="mailto:support@travelease.com" class="text-sky-600 hover:underline">support@travelease.com</a></span>
            <span class="ml-4 font-medium">Phone: <a href="tel:+33123456789" class="text-sky-600 hover:underline">+33 1 23 45 67 89</a></span>
          </p>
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

    // 1. Logique de connexion/déconnexion
    if (!demoUser) { window.location.href = 'index.html'; }
    document.getElementById('logoutBtn').addEventListener('click', ()=>{
      localStorage.removeItem('te_user'); 
      localStorage.removeItem('sr_session'); 
      sessionStorage.removeItem('sr_session');
      window.location.href = 'index.html';
    });

    // 2. Gestion de la soumission du formulaire de support (démo)
    document.getElementById('supportForm').addEventListener('submit', (e) => {
      e.preventDefault();
      // Ici, vous ajouteriez la logique réelle pour envoyer les données au serveur
      alert('Your support request has been submitted successfully! We will contact you soon.');
      
      // Réinitialiser le formulaire après l'envoi
      e.target.reset();
    });

    // 3. Marquer le lien "Support" comme actif (Bleu Ciel)
    document.querySelectorAll('.navlink').forEach(a=>{
      if (a.getAttribute('href') === location.pathname.split('/').pop()) {
        a.classList.add('bg-sky-50','text-sky-700','border','border-sky-200', 'font-semibold');
      }
    });
  </script>
</body>
</html>