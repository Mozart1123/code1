<?php
session_start();
// logout via ?logout=1
if (isset($_GET['logout'])) {
  session_unset();
  session_destroy();
  header('Location: index.html');
  exit;
}
// require login
if (!isset($_SESSION['user'])) {
  header('Location: index.html'); exit;
}
$phpUser = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>TravelEase — User Dashboard</title>
  <meta name="theme-color" content="#0EA5E9" />
  <!-- Tailwind -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: { 50:'#eff8ff', 100:'#dff1ff', 200:'#bfe3ff', 300:'#9fd5ff', 400:'#60bbff', 500:'#0ea5e9', 600:'#0784bf', 700:'#066a99', 800:'#074f73', 900:'#083e59' }
          },
          boxShadow: {
            soft: '0 12px 40px rgba(2,6,23,.08)'
          },
          borderRadius: { '2.5xl': '1.25rem' }
        }
      }
    }
  </script>
  <!-- Icons -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
    html,body{font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto,"Helvetica Neue",Arial,"Noto Sans","Apple Color Emoji","Segoe UI Emoji",sans-serif}
    .no-scroll{overflow:hidden}
  </style>
  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
</head>
<body class="bg-slate-50 text-slate-900">
  <!-- Root -->
  <div class="min-h-screen flex">
    <!-- Sidebar -->
    <aside id="sidebar" class="fixed lg:static inset-y-0 left-0 z-40 w-72 -translate-x-full lg:translate-x-0 transition-transform bg-white border-r border-slate-200 shadow-soft lg:shadow-none">
      <div class="h-16 px-5 flex items-center gap-2 border-b border-slate-100">
        <div class="w-9 h-9 rounded-2xl bg-sky-500 text-white flex items-center justify-center">
          <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none"><path d="M17.5 6.5L3 12l4 1.5L10 21l2-4.5L17.5 6.5ZM22 3 11 14" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </div>
        <span class="font-extrabold text-lg tracking-tight">TravelEase</span>
      </div>

      <nav class="p-4 space-y-1">
        <p class="px-3 mt-2 mb-1 text-xs font-semibold uppercase tracking-wider text-slate-500">Main</p>

        <!-- changed: use anchor links to separate pages -->
        <a href="dashboard.php" class="navlink w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-700 hover:bg-slate-100">
          <svg class="w-5 h-5 text-sky-600" viewBox="0 0 24 24" fill="none"><path d="M3 12l9-9 9 9" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><path d="M9 21V9h6v12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
          <span>Dashboard</span>
        </a>

        <a href="bookings.php" class="navlink w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-700 hover:bg-slate-100">
          <svg class="w-5 h-5 text-sky-600" viewBox="0 0 24 24" fill="none"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="2"/><path d="M3 9h18" stroke="currentColor" stroke-width="2"/></svg>
          <span>My Bookings</span>
        </a>

        <a href="payments.php" class="navlink w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-700 hover:bg-slate-100">
          <svg class="w-5 h-5 text-sky-600" viewBox="0 0 24 24" fill="none"><rect x="2.5" y="5" width="19" height="14" rx="2" stroke="currentColor" stroke-width="2"/><path d="M2.5 9h19" stroke="currentColor" stroke-width="2"/></svg>
          <span>Payments</span>
        </a>

        <a href="profile.php" class="navlink w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-700 hover:bg-slate-100">
          <svg class="w-5 h-5 text-sky-600" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="7" r="3.2" stroke="currentColor" stroke-width="2"/><path d="M4 20a7.5 7.5 0 0 1 16 0" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
          <span>Profile</span>
        </a>

        <a href="support.php" class="navlink w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-700 hover:bg-slate-100">
          <svg class="w-5 h-5 text-sky-600" viewBox="0 0 24 24" fill="none"><path d="M20 7v4a8 8 0 1 1-8-8h4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
          <span>Support</span>
        </a>

        <div class="pt-4">
          <button id="logoutBtn" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-red-600 hover:bg-red-50">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" stroke="currentColor" stroke-width="2"/><path d="M16 17l5-5-5-5M21 12H9" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            <span>Logout</span>
          </button>
        </div>
      </nav>
    </aside>

    <!-- Main -->
    <div class="flex-1 lg:ml-0">
      <!-- Topbar -->
      <header class="sticky top-0 z-30 bg-white/80 backdrop-blur border-b border-slate-200">
        <div class="h-16 px-4 sm:px-6 flex items-center justify-between">
          <div class="flex items-center gap-3">
            <button id="openSidebar" class="lg:hidden p-2 rounded-lg border border-slate-300" aria-label="Open menu">
              <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none"><path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            </button>
            <div class="hidden md:flex items-center gap-2 px-3 py-2 rounded-xl border border-slate-200">
              <svg class="w-5 h-5 text-slate-400" viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2"/><path d="M20 20l-3.5-3.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
              <input id="globalSearch" type="text" placeholder="Search trips, bookings, payments…" class="w-72 outline-none text-sm bg-transparent">
            </div>
          </div>

          <div class="flex items-center gap-3">
            <button id="notifBtn" class="relative p-2 rounded-xl border border-slate-200 hover:bg-slate-50">
              <svg class="w-5 h-5 text-slate-600" viewBox="0 0 24 24" fill="none"><path d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 0 0-12 0v3.2a2 2 0 0 1-.6 1.4L4 17h5" stroke="currentColor" stroke-width="2"/><path d="M10 21a2 2 0 0 0 4 0" stroke="currentColor" stroke-width="2"/></svg>
              <span id="notifDot" class="absolute -top-0.5 -right-0.5 w-2 h-2 bg-rose-500 rounded-full"></span>
            </button>
            <div class="h-8 w-px bg-slate-200"></div>
            <button id="userMenuBtn" class="flex items-center gap-3 px-2 py-1.5 rounded-xl hover:bg-slate-50 border border-transparent hover:border-slate-200">
              <img id="avatar" class="w-8 h-8 rounded-full object-cover" src="https://i.pravatar.cc/80?img=13" alt="User avatar">
              <div class="text-left">
                <div id="userName" class="text-sm font-semibold">Traveler</div>
                <div class="text-xs text-slate-500">Premium Member</div>
              </div>
              <svg class="w-4 h-4 text-slate-500" viewBox="0 0 24 24" fill="none"><path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            </button>
          </div>
        </div>
      </header>

      <!-- Content -->
      <main id="view" class="p-4 sm:p-6 space-y-6">
        <!-- Auth banner (hidden when logged) -->
        <div id="authBanner" class="hidden p-4 rounded-2xl border border-amber-200 bg-amber-50 text-amber-800">
          <div class="flex items-start gap-3">
            <svg class="w-5 h-5 mt-0.5" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/><path d="M12 8v5M12 16v.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
            <div>
              <p class="font-semibold">You’re not signed in.</p>
              <p class="text-sm">This is a preview with demo data. Implement your backend or set a user in <code>localStorage</code> with key <code>te_user</code>.</p>
            </div>
          </div>
        </div>

        <!-- DASHBOARD ROUTE -->
        <section data-section="dashboard" class="route space-y-6">
          <!-- Greeting -->
          <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4">
            <div>
              <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Welcome back, <span id="greetName" class="text-sky-600">Traveler</span> 👋</h1>
              <p class="text-slate-600 mt-1">Here’s an overview of your travel activity.</p>
            </div>
            <div class="flex items-center gap-3">
              <button id="newBooking" class="px-4 py-2 rounded-xl bg-sky-500 text-white font-semibold hover:bg-sky-600 shadow">New Booking</button>
              <button id="exportBtn" class="px-4 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50">Export CSV</button>
            </div>
          </div>

          <!-- KPI Cards -->
          <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-soft">
              <div class="text-slate-500 text-sm">Total Trips</div>
              <div id="kpiTrips" class="mt-2 text-3xl font-extrabold text-sky-600">0</div>
              <div class="mt-1 text-xs text-slate-500">All-time</div>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-soft">
              <div class="text-slate-500 text-sm">Upcoming</div>
              <div id="kpiUpcoming" class="mt-2 text-3xl font-extrabold text-emerald-600">0</div>
              <div class="mt-1 text-xs text-slate-500">Next 60 days</div>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-soft">
              <div class="text-slate-500 text-sm">Total Spend</div>
              <div class="mt-2 text-3xl font-extrabold text-slate-900"><span id="kpiSpend">€0</span></div>
              <div class="mt-1 text-xs text-slate-500">This year</div>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-soft">
              <div class="text-slate-500 text-sm">Rewards</div>
              <div id="kpiRewards" class="mt-2 text-3xl font-extrabold text-amber-600">0</div>
              <div class="mt-1 text-xs text-slate-500">Points available</div>
            </div>
          </div>

          <!-- Charts -->
          <div class="grid lg:grid-cols-3 gap-4">
            <div class="lg:col-span-2 rounded-2xl border border-slate-200 bg-white p-5 shadow-soft">
              <div class="flex items-center justify-between mb-3">
                <h3 class="font-semibold">Bookings per Month</h3>
                <select id="yearFilter" class="h-9 px-3 rounded-lg border border-slate-300 text-sm">
                  <option value="2025">2025</option>
                  <option value="2024" selected>2024</option>
                </select>
              </div>
              <canvas id="chartBookings" height="100"></canvas>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-soft">
              <h3 class="font-semibold mb-3">Spending Breakdown</h3>
              <canvas id="chartSpend" height="100"></canvas>
              <div class="mt-3 text-xs text-slate-500">Flights • Hotels • Tours • Insurance</div>
            </div>
          </div>

          <!-- Recent + Upcoming -->
          <div class="grid lg:grid-cols-3 gap-4">
            <div class="lg:col-span-2 rounded-2xl border border-slate-200 bg-white p-5 shadow-soft overflow-hidden">
              <div class="flex items-center justify-between">
                <h3 class="font-semibold">Recent Bookings</h3>
                <a data-route="bookings" class="text-sm text-sky-600 hover:underline cursor-pointer">View all</a>
              </div>
              <div class="mt-4 overflow-auto">
                <table class="w-full text-sm">
                  <thead class="text-left text-slate-500 border-b">
                    <tr>
                      <th class="py-2 pr-3">Destination</th>
                      <th class="py-2 pr-3">Dates</th>
                      <th class="py-2 pr-3">Price</th>
                      <th class="py-2 pr-3">Status</th>
                      <th class="py-2"></th>
                    </tr>
                  </thead>
                  <tbody id="recentTable" class="divide-y"></tbody>
                </table>
              </div>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-soft">
              <div class="flex items-center justify-between">
                <h3 class="font-semibold">Upcoming Trips</h3>
                <button id="addTrip" class="text-sm px-3 py-1.5 rounded-lg bg-sky-500 text-white hover:bg-sky-600">Add</button>
              </div>
              <ul id="upcomingList" class="mt-3 space-y-3"></ul>
            </div>
          </div>
        </section>

        <!-- BOOKINGS ROUTE -->
        <section data-section="bookings" class="route hidden space-y-6">
          <div class="flex items-center justify-between">
            <h2 class="text-2xl font-extrabold tracking-tight">My Bookings</h2>
            <div class="flex gap-2">
              <input id="bookingSearch" type="text" placeholder="Search bookings…" class="h-10 w-56 px-3 rounded-xl border border-slate-300">
              <select id="bookingStatus" class="h-10 px-3 rounded-xl border border-slate-300">
                <option value="all">All</option>
                <option value="confirmed">Confirmed</option>
                <option value="pending">Pending</option>
                <option value="cancelled">Cancelled</option>
              </select>
            </div>
          </div>

          <div id="bookingGrid" class="grid md:grid-cols-2 xl:grid-cols-3 gap-4"></div>
          <div id="bookingEmpty" class="hidden text-center text-slate-500 py-10">No bookings found.</div>
        </section>

        <!-- PAYMENTS ROUTE -->
        <section data-section="payments" class="route hidden space-y-6">
          <h2 class="text-2xl font-extrabold tracking-tight">Payments & Receipts</h2>
          <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-soft">
            <div class="overflow-auto">
              <table class="w-full text-sm">
                <thead class="text-left text-slate-500 border-b">
                  <tr>
                    <th class="py-2 pr-3">Date</th>
                    <th class="py-2 pr-3">Method</th>
                    <th class="py-2 pr-3">Amount</th>
                    <th class="py-2 pr-3">Booking</th>
                    <th class="py-2"></th>
                  </tr>
                </thead>
                <tbody id="paymentsTable" class="divide-y"></tbody>
              </table>
            </div>
          </div>
        </section>

        <!-- PROFILE ROUTE -->
        <section data-section="profile" class="route hidden space-y-6">
          <h2 class="text-2xl font-extrabold tracking-tight">Profile</h2>
          <div class="grid md:grid-cols-3 gap-4">
            <div class="md:col-span-2 rounded-2xl border border-slate-200 bg-white p-5 shadow-soft">
              <form id="profileForm" class="grid sm:grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-medium mb-1">Full Name</label>
                  <input id="pfName" type="text" class="w-full h-11 px-3 rounded-xl border border-slate-300" placeholder="Full name">
                </div>
                <div>
                  <label class="block text-sm font-medium mb-1">Email</label>
                  <input id="pfEmail" type="email" class="w-full h-11 px-3 rounded-xl border border-slate-300" placeholder="email@example.com">
                </div>
                <div>
                  <label class="block text-sm font-medium mb-1">New Password</label>
                  <input id="pfPass" type="password" class="w-full h-11 px-3 rounded-xl border border-slate-300" placeholder="••••••••">
                </div>
                <div>
                  <label class="block text-sm font-medium mb-1">Confirm Password</label>
                  <input id="pfPass2" type="password" class="w-full h-11 px-3 rounded-xl border border-slate-300" placeholder="••••••••">
                </div>
                <div class="sm:col-span-2 flex items-center gap-3 mt-2">
                  <button class="px-4 py-2 rounded-xl bg-sky-500 text-white hover:bg-sky-600">Save Changes</button>
                  <span id="pfMsg" class="text-sm text-slate-500"></span>
                </div>
              </form>
            </div>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-soft">
              <h3 class="font-semibold">Preferences</h3>
              <div class="mt-3 space-y-3 text-sm">
                <label class="flex items-center gap-2">
                  <input id="prefDeals" type="checkbox" class="w-4 h-4 rounded border-slate-300">
                  Receive deals & offers
                </label>
                <label class="flex items-center gap-2">
                  <input id="prefNewsletter" type="checkbox" class="w-4 h-4 rounded border-slate-300">
                  Monthly newsletter
                </label>
                <label class="flex items-center gap-2">
                  <input id="prefAlerts" type="checkbox" class="w-4 h-4 rounded border-slate-300">
                  Travel alerts
                </label>
              </div>
            </div>
          </div>
        </section>

        <!-- SUPPORT ROUTE -->
        <section data-section="support" class="route hidden space-y-6">
          <h2 class="text-2xl font-extrabold tracking-tight">Support</h2>
          <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-soft">
            <p class="text-slate-600">Need help with a booking or payment? Contact our 24/7 support.</p>
            <div class="mt-4 flex flex-wrap items-center gap-3">
              <a href="mailto:support@travelease.com" class="px-4 py-2 rounded-xl border border-slate-300 bg-white hover:bg-slate-50">Email Support</a>
              <a href="tel:+33123456789" class="px-4 py-2 rounded-xl bg-sky-500 text-white hover:bg-sky-600">Call +33 1 23 45 67 89</a>
            </div>
          </div>
        </section>
      </main>
    </div>
  </div>

  <!-- Toast -->
  <div id="toastWrap" class="fixed top-5 right-5 z-50 space-y-2"></div>

  <script>
    // Inject PHP user into JS
    const phpUser = <?php echo json_encode($phpUser, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE); ?>;
    /* ===== Utilities ===== */
    // Add error handling wrapper
    function handleError(fn) {
        return function(...args) {
            try {
                return fn.apply(this, args);
            } catch (err) {
                console.error(`Error in ${fn.name}:`, err);
                toast(`An error occurred: ${err.message}`, 'error');
            }
        }
    }

    // Add debug logging
    const DEBUG = true;
    function log(...args) {
        if (DEBUG) console.log(...args);
    }

    // Wrap existing utilities with error handling
    const $ = handleError((s, c=document) => {
        const el = c.querySelector(s);
        if (!el) log(`Warning: Element not found "${s}"`);
        return el;
    });
    
    const $$ = handleError((s, c=document) => Array.from(c.querySelectorAll(s)));
    
    // Initialize with checks
    document.addEventListener('DOMContentLoaded', handleError(() => {
        log('Initializing dashboard...');

        // Check critical elements exist
        const criticalElements = [
            '#sidebar', '#view', '#chartBookings', '#chartSpend',
            '#recentTable', '#paymentsTable', '#upcomingList'
        ];
        
        criticalElements.forEach(id => {
            if (!$(id)) {
                throw new Error(`Critical element ${id} not found`);
            }
        });

        // Initialize components
        log('Loading mock data...');
        computeKPIs();
        log('Building charts...');
        buildBookingsChart('2024');
        log('Rendering tables...');
        renderUpcoming();
        applyBookingFilters();
        
        log('Dashboard initialized successfully');
    }));

    /* ===== Sidebar toggle ===== */
    const sidebar = $('#sidebar');
    $('#openSidebar').addEventListener('click', ()=> sidebar.classList.remove('-translate-x-full'));
    document.addEventListener('click', (e)=>{
      if (window.innerWidth >= 1024) return;
      if (!sidebar.contains(e.target) && !$('#openSidebar').contains(e.target)) {
        sidebar.classList.add('-translate-x-full');
      }
    });

    /* ===== Demo auth ===== */
    // replaced localStorage demoUser with server-side session user
    const user = phpUser || { name: 'Traveler', email: 'traveler@example.com', avatar: 'https://i.pravatar.cc/80?img=13' };

    $('#userName').textContent = user.name;
    $('#greetName').textContent = (user.name || 'Traveler').split(' ')[0];
    $('#avatar').src = user.avatar || 'https://i.pravatar.cc/80?img=13';

    // logout now goes to same page with ?logout=1 to let PHP destroy the session
    $('#logoutBtn').addEventListener('click', ()=>{
      // optional client toast
      try { if (typeof toast === 'function') toast('Logged out. Redirecting...'); } catch {}
      window.location.href = window.location.pathname + '?logout=1';
    });

    /* ===== Mock Data ===== */
    const bookings = [
      { id:'BK-2401', dest:'Paris, France', dates:'12–16 Apr 2024', price:820, status:'confirmed', type:'City Break' },
      { id:'BK-2402', dest:'Santorini, Greece', dates:'22–27 Jun 2024', price:1290, status:'pending', type:'Beach' },
      { id:'BK-2403', dest:'Tokyo, Japan', dates:'3–10 Sep 2024', price:2150, status:'confirmed', type:'City' },
      { id:'BK-2404', dest:'Zanzibar, Tanzania', dates:'7–12 Nov 2024', price:1680, status:'cancelled', type:'Beach' },
      { id:'BK-2501', dest:'Rome, Italy', dates:'15–19 Feb 2025', price:690, status:'confirmed', type:'City' },
    ];
    const payments = [
      { date:'2024-03-20', method:'Visa •• 2456', amount:820, booking:'BK-2401' },
      { date:'2024-06-01', method:'PayPal', amount:300, booking:'BK-2402' },
      { date:'2024-08-05', method:'Visa •• 2456', amount:2150, booking:'BK-2403' },
      { date:'2024-11-01', method:'Mastercard •• 9912', amount:1680, booking:'BK-2404' },
      { date:'2025-01-20', method:'Visa •• 2456', amount:690, booking:'BK-2501' },
    ];
    const upcoming = [
      { when:'in 12 days', title:'City Break — Rome', date:'Feb 15, 2025' },
      { when:'in 2 months', title:'Cherry Blossom — Tokyo', date:'Apr 4, 2025' },
    ];
    const spendBreakdown = { Flights: 3500, Hotels: 2400, Tours: 1350, Insurance: 180 };

    /* ===== KPIs ===== */
    function computeKPIs(){
      $('#kpiTrips').textContent = fmt(bookings.length);
      const upCount = bookings.filter(b => b.status==='confirmed').length;
      $('#kpiUpcoming').textContent = fmt(upCount);
      const year = 2024;
      const totalSpend = payments.filter(p => new Date(p.date).getFullYear()===year).reduce((s,p)=>s+p.amount,0);
      $('#kpiSpend').textContent = money(totalSpend);
      $('#kpiRewards').textContent = fmt(Math.round(totalSpend * 0.05)); // 5% points
    }
    computeKPIs();

    /* ===== Recent table ===== */
    const recentTable = $('#recentTable');
    bookings.slice(0,5).forEach(b=>{
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td class="py-3 pr-3">
          <div class="font-medium">${b.dest}</div>
          <div class="text-xs text-slate-500">${b.id}</div>
        </td>
        <td class="py-3 pr-3">${b.dates}</td>
        <td class="py-3 pr-3">${money(b.price)}</td>
        <td class="py-3 pr-3">
          <span class="px-2 py-1 rounded-lg text-xs font-semibold ${b.status==='confirmed'?'bg-emerald-100 text-emerald-700':b.status==='pending'?'bg-amber-100 text-amber-700':'bg-rose-100 text-rose-700'}">
            ${b.status[0].toUpperCase()+b.status.slice(1)}
          </span>
        </td>
        <td class="py-3 text-right">
          <button class="px-3 py-1.5 rounded-lg border border-slate-300 hover:bg-slate-50 text-xs">Details</button>
        </td>`;
      recentTable.appendChild(tr);
    });

    /* ===== Upcoming list ===== */
    const upcomingList = $('#upcomingList');
    function renderUpcoming(){
      upcomingList.innerHTML = '';
      upcoming.forEach(u=>{
        const li = document.createElement('li');
        li.className = 'p-3 border border-slate-200 rounded-xl bg-white';
        li.innerHTML = `
          <div class="flex items-center justify-between">
            <div>
              <div class="font-medium">${u.title}</div>
              <div class="text-xs text-slate-500">${u.date} • ${u.when}</div>
            </div>
            <button class="px-3 py-1.5 rounded-lg bg-sky-500 text-white text-xs hover:bg-sky-600">Check-in</button>
          </div>`;
        upcomingList.appendChild(li);
      });
    }
    renderUpcoming();

    $('#addTrip').addEventListener('click', ()=>{
      upcoming.push({ when:'soon', title:'New Adventure — TBD', date:new Date().toDateString() });
      renderUpcoming();
      toast('Trip added to Upcoming.');
    });

    /* ===== Charts ===== */
    const ctx1 = $('#chartBookings');
    const ctx2 = $('#chartSpend');

    let bookingsChart;
    function buildBookingsChart(year='2024'){
      const dataByMonth = new Array(12).fill(0);
      bookings.forEach(b=>{
        const m = Math.max(0, Math.min(11, Math.floor(Math.random()*12))); // demo
        dataByMonth[m] += 1;
      });
      if (bookingsChart) bookingsChart.destroy();
      bookingsChart = new Chart(ctx1, {
        type: 'line',
        data: {
          labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
          datasets: [{ label:`Bookings ${year}`, data: dataByMonth, tension:.35, fill:true }]
        },
        options: {
          responsive:true,
          plugins:{ legend:{ display:false }},
          scales:{
            y:{ beginAtZero:true, ticks:{ precision:0 }}
          }
        }
      });
    }
    buildBookingsChart('2024');
    $('#yearFilter').addEventListener('change', (e)=> buildBookingsChart(e.target.value));

    new Chart(ctx2, {
      type: 'doughnut',
      data: {
        labels: Object.keys(spendBreakdown),
        datasets: [{ data: Object.values(spendBreakdown) }]
      },
      options: { plugins:{ legend:{ position:'bottom' } } }
    });

    /* ===== Routing (SPA-ish) ===== */
    function showRoute(name){
      $$('.route').forEach(s=> s.classList.add('hidden'));
      $(`[data-section="${name}"]`).classList.remove('hidden');
      $$('.navlink').forEach(n=> n.classList.remove('bg-sky-50','text-sky-700','border','border-sky-200'));
      const active = $(`.navlink[data-route="${name}"]`);
      if (active) active.classList.add('bg-sky-50','text-sky-700','border','border-sky-200');
      window.location.hash = name;
    }
    $$('.navlink,[data-route]').forEach(btn=> btn.addEventListener('click', ()=> showRoute(btn.dataset.route)));
    showRoute(location.hash?.replace('#','') || 'dashboard');

    /* ===== Bookings page ===== */
    const bookingGrid = $('#bookingGrid');
    const bookingEmpty = $('#bookingEmpty');
    function renderBookingCard(b){
      const div = document.createElement('div');
      div.className = 'rounded-2xl border border-slate-200 bg-white p-4 shadow-soft';
      div.innerHTML = `
        <div class="flex items-start justify-between">
          <div>
            <div class="font-semibold">${b.dest}</div>
            <div class="text-xs text-slate-500">${b.id} • ${b.type}</div>
          </div>
          <span class="px-2 py-1 rounded-lg text-xs font-semibold ${b.status==='confirmed'?'bg-emerald-100 text-emerald-700':b.status==='pending'?'bg-amber-100 text-amber-700':'bg-rose-100 text-rose-700'}">
            ${b.status}
          </span>
        </div>
        <div class="mt-3 text-sm text-slate-600">${b.dates}</div>
        <div class="mt-2 font-bold">${money(b.price)}</div>
        <div class="mt-3 flex gap-2">
          <button class="px-3 py-1.5 rounded-lg border border-slate-300 hover:bg-slate-50 text-xs">View</button>
          <button class="px-3 py-1.5 rounded-lg bg-sky-500 text-white hover:bg-sky-600 text-xs">Invoice</button>
          <button class="px-3 py-1.5 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 hover:bg-rose-100 text-xs ${b.status==='cancelled'?'opacity-50 pointer-events-none':''}">Cancel</button>
        </div>
      `;
      return div;
    }
    function applyBookingFilters(){
      const q = $('#bookingSearch').value.trim().toLowerCase();
      const st = $('#bookingStatus').value;
      const list = bookings.filter(b=>{
        const byText = [b.dest,b.id,b.type].join(' ').toLowerCase().includes(q);
        const byStatus = st==='all' || b.status===st;
        return byText && byStatus;
      });
      bookingGrid.innerHTML = '';
      list.forEach(b=> bookingGrid.appendChild(renderBookingCard(b)));
      bookingEmpty.classList.toggle('hidden', list.length>0);
    }
    $('#bookingSearch').addEventListener('input', applyBookingFilters);
    $('#bookingStatus').addEventListener('change', applyBookingFilters);
    applyBookingFilters();

    /* ===== Payments page ===== */
    const paymentsTable = $('#paymentsTable');
    payments.forEach(p=>{
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td class="py-3 pr-3">${new Date(p.date).toLocaleDateString('en-GB')}</td>
        <td class="py-3 pr-3">${p.method}</td>
        <td class="py-3 pr-3">${money(p.amount)}</td>
        <td class="py-3 pr-3">${p.booking}</td>
        <td class="py-3 text-right"><button class="px-3 py-1.5 rounded-lg border border-slate-300 hover:bg-slate-50 text-xs">Receipt</button></td>
      `;
      paymentsTable.appendChild(tr);
    });

    /* ===== Profile ===== */
    $('#profileForm').addEventListener('submit', (e)=>{
      e.preventDefault();
      const name = $('#pfName').value.trim();
      const email = $('#pfEmail').value.trim();
      const p1 = $('#pfPass').value;
      const p2 = $('#pfPass2').value;

      if (p1 || p2) {
        if (p1.length < 6) return ($('#pfMsg').textContent='Password too short (min 6).', toast('Password too short.', 'error'));
        if (p1!==p2) return ($('#pfMsg').textContent='Passwords do not match.', toast('Passwords do not match.', 'error'));
      }
      const updated = { ...user, name: name || user.name, email: email || user.email };
      localStorage.setItem('te_user', JSON.stringify(updated));
      $('#pfMsg').textContent = 'Profile saved.';
      $('#userName').textContent = updated.name;
      $('#greetName').textContent = updated.name.split(' ')[0] || 'Traveler';
      toast('Profile updated.');
    });

    /* ===== Actions ===== */
    $('#newBooking').addEventListener('click', ()=> toast('Open new booking flow (to implement).'));
    $('#exportBtn').addEventListener('click', ()=>{
      const rows = [['ID','Destination','Dates','Price','Status','Type']];
      bookings.forEach(b=> rows.push([b.id,b.dest,b.dates,b.price,b.status,b.type]));
      const csv = rows.map(r=>r.map(x=>`"${String(x).replace(/"/g,'""')}"`).join(',')).join('\n');
      const blob = new Blob([csv], {type:'text/csv'});
      const a = document.createElement('a');
      a.href = URL.createObjectURL(blob);
      a.download = 'travelease_bookings.csv';
      a.click();
      toast('CSV exported.');
    });

    /* ===== Notifications (demo) ===== */
    $('#notifBtn').addEventListener('click', ()=>{
      $('#notifDot').classList.add('hidden');
      toast('No new notifications.');
    });

    /* ===== Global search (demo) ===== */
    $('#globalSearch').addEventListener('keydown', (e)=>{
      if (e.key==='Enter'){
        e.preventDefault();
        toast(`Search: "${e.target.value}"`);
      }
    });
  </script>
</body>
</html>
