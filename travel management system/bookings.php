<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>TravelEase — Search & Bookings</title>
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
        
      <h1 class="text-2xl font-bold mb-6">Search for Flights and Book Online</h1>

      <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-lg">
        
        <div class="flex space-x-6 mb-6 border-b border-slate-100 pb-2">
            <label class="flex items-center space-x-2 text-sky-600 font-semibold cursor-pointer">
                <input type="radio" name="flight_type" class="text-sky-600 focus:ring-sky-500" checked>
                <span>Round Trip</span>
            </label>
            <label class="flex items-center space-x-2 text-slate-600 hover:text-sky-600 cursor-pointer">
                <input type="radio" name="flight_type" class="text-sky-600 focus:ring-sky-500">
                <span>One Way</span>
            </label>
            <label class="flex items-center space-x-2 text-slate-600 hover:text-sky-600 cursor-pointer">
                <input type="radio" name="flight_type" class="text-sky-600 focus:ring-sky-500">
                <span>Multi City</span>
            </label>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            
            <div>
                <label for="from" class="block text-sm font-medium text-slate-700">From <span class="text-amber-500">*</span></label>
                <select id="from" class="mt-1 block w-full border border-slate-300 rounded-md shadow-sm p-2.5 focus:border-sky-500 focus:ring-sky-500">
                    <option>Departure City</option>
                    <option>Entebbe (EBB)</option>
                    <option>Paris (CDG)</option>
                </select>
            </div>

            <div>
                <label for="to" class="block text-sm font-medium text-slate-700">To <span class="text-amber-500">*</span></label>
                <select id="to" class="mt-1 block w-full border border-slate-300 rounded-md shadow-sm p-2.5 focus:border-sky-500 focus:ring-sky-500">
                    <option>Arrival City</option>
                    <option>Dubai (DXB)</option>
                    <option>New York (JFK)</option>
                </select>
            </div>

            <div>
                <label for="departing" class="block text-sm font-medium text-slate-700">Departing <span class="text-amber-500">*</span></label>
                <input type="text" id="departing" placeholder="dd-mm-yyyy" class="mt-1 block w-full border border-slate-300 rounded-md shadow-sm p-2.5 focus:border-sky-500 focus:ring-sky-500">
            </div>

            <div>
                <label for="returning" class="block text-sm font-medium text-slate-700">Returning <span class="text-amber-500">*</span></label>
                <input type="text" id="returning" placeholder="dd-mm-yyyy" class="mt-1 block w-full border border-slate-300 rounded-md shadow-sm p-2.5 focus:border-sky-500 focus:ring-sky-500">
            </div>

            <div>
                <label for="passengers" class="block text-sm font-medium text-slate-700">Passengers & Cabin <span class="text-amber-500">*</span></label>
                <input type="text" id="passengers" value="1 Adult 0 Child 0 Infant" class="mt-1 block w-full border border-slate-300 rounded-md shadow-sm p-2.5 focus:border-sky-500 focus:ring-sky-500">
            </div>

            <div>
                <label for="promo" class="block text-sm font-medium text-slate-700">Promo Code</label>
                <input type="text" id="promo" placeholder="Optional" class="mt-1 block w-full border border-slate-300 rounded-md shadow-sm p-2.5 focus:border-sky-500 focus:ring-sky-500">
            </div>

            <div class="md:col-span-1 flex items-end">
                <button type="submit" class="w-full bg-sky-500 hover:bg-sky-600 text-white font-bold py-2.5 rounded-md shadow-lg transition duration-150">
                    SEARCH FLIGHTS
                </button>
            </div>
            
            <div class="md:col-span-1 flex flex-col justify-end items-center">
                <span class="text-sm text-amber-500 mb-2">All fields are mandatory *</span>
                <span class="flex items-center text-sm text-slate-600 cursor-pointer hover:text-sky-500">
                    <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3v-1m18-6v-1a3 3 0 00-3-3H6a3 3 0 00-3 3v1"></path></svg>
                    Special Assistance
                </span>
            </div>
        </div>

      </div>
      <div class="mt-6 p-4 bg-amber-50 border border-amber-200 text-amber-800 rounded-md flex justify-between items-start">
        <p class="text-sm font-medium">
            **Important:** Travel requirements for the destination you intend to visit. 
            <a href="#" class="text-sky-600 hover:underline">Learn More</a>
        </p>
        <button class="text-amber-800 hover:text-amber-900 ml-4">&times;</button>
      </div>
      
      <div class="mt-8">
          <h2 class="text-xl font-bold mb-4 border-b-2 border-sky-500 inline-block pb-1">How to book a flight ticket with TravelEase</h2>
          <p class="text-slate-600 mb-4">
              To find the perfect air ticket for your trip, simply enter your departure location, destination, travel dates, and the number of passengers. Click 'Search Flights' to proceed with the online flight booking process and secure a flight ticket that best suits your travel plans.
          </p>
          <p class="text-slate-600 mb-6">
              Look out for our **Best Price Guarantee** to ensure that you are securing the best flight ticket price when booking a flight with TravelEase.
          </p>
          
          <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 mt-6">
              <div class="p-4 bg-white rounded-xl border border-slate-200 flex flex-col items-center text-center hover:shadow-md transition">
                  <div class="text-amber-500 mb-2">
                     <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.206 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.832 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.832 5 16.5 5S19.832 5.477 21 6.253v13C19.832 18.477 18.168 18 16.5 18s-3.332.477-4.5 1.253"></path></svg>
                  </div>
                  <span class="text-sm font-medium">Manage Booking</span>
              </div>
              <div class="p-4 bg-white rounded-xl border border-slate-200 flex flex-col items-center text-center hover:shadow-md transition">
                  <div class="text-sky-500 mb-2">
                      <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.153-2.051-.432-3.016z"></path></svg>
                  </div>
                  <span class="text-sm font-medium">Web Check-in</span>
              </div>
              <div class="p-4 bg-white rounded-xl border border-slate-200 flex flex-col items-center text-center hover:shadow-md transition">
                  <div class="text-green-500 mb-2">
                      <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                  </div>
                  <span class="text-sm font-medium">Flight Status</span>
              </div>
              <div class="p-4 bg-white rounded-xl border border-slate-200 flex flex-col items-center text-center hover:shadow-md transition">
                  <div class="text-purple-500 mb-2">
                      <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                  </div>
                  <span class="text-sm font-medium">Flight Timetable</span>
              </div>
              <div class="p-4 bg-white rounded-xl border border-slate-200 flex flex-col items-center text-center hover:shadow-md transition">
                  <div class="text-amber-500 mb-2"> <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                  </div>
                  <span class="text-sm font-medium">Payment Options</span>
              </div>
          </div>
      </div>
    </div>
    </div>

  <script>
    // populate user if available and handle logout
    const demoUser = JSON.parse(localStorage.getItem('te_user') || 'null');
    if (!demoUser) { window.location.href = 'index.html'; }
    document.getElementById('logoutBtn').addEventListener('click', ()=>{
      localStorage.removeItem('te_user'); localStorage.removeItem('sr_session'); sessionStorage.removeItem('sr_session');
      window.location.href = 'index.html';
    });

    // mark active navlink
    document.querySelectorAll('.navlink').forEach(a=>{
      if (a.getAttribute('href') === location.pathname.split('/').pop()) {
        // Le lien actif (My Bookings) est mis en évidence en Bleu Ciel
        a.classList.add('bg-sky-50','text-sky-700','border','border-sky-200', 'font-semibold');
      }
    });

    const phpUser = <?php echo json_encode($_SESSION['user'] ?? null, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE); ?>;
    if (phpUser) localStorage.setItem('te_user', JSON.stringify(phpUser));

    // logout -> let PHP handle session destroy
    document.getElementById('logoutBtn').addEventListener('click', ()=>{ window.location.href = window.location.pathname + '?logout=1'; });
  </script>
</body>
</html>