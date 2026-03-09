        <aside class="w-64 bg-slate-800 border-r border-slate-700 flex flex-col h-screen sticky top-0">
            <div class="p-6">
                <h1 class="text-xl font-playfair text-white font-bold text-center border-b border-slate-700 pb-4">
                    Nizan <span class="text-amber-500">CRM</span>
                </h1>
            </div>
            <nav class="flex-1 px-4 space-y-2 overflow-y-auto custom-scroll">
                <a href="<?= base_url('admin/dashboard') ?>" class="flex items-center space-x-3 px-4 py-3 text-slate-400 hover:bg-slate-700 hover:text-white rounded-lg transition-colors <?= uri_string() == 'admin/dashboard' ? 'bg-slate-700 text-amber-500' : '' ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                    </svg>
                    <span>Dashboard</span>
                </a>
                <a href="<?= base_url('admin/bookings') ?>" class="flex items-center space-x-3 px-4 py-3 text-slate-400 hover:bg-slate-700 hover:text-white rounded-lg transition-colors <?= strpos(uri_string(), 'admin/bookings') !== false ? 'bg-slate-700 text-amber-500' : '' ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span>Bookings</span>
                </a>
                <a href="<?= base_url('admin/calendar') ?>" class="flex items-center space-x-3 px-4 py-3 text-slate-400 hover:bg-slate-700 hover:text-white rounded-lg transition-colors <?= strpos(uri_string(), 'admin/calendar') !== false ? 'bg-slate-700 text-amber-500' : '' ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span>Calendar</span>
                </a>
                
                <div class="pt-4 pb-2">
                    <p class="px-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Masters</p>
                </div>

                <a href="<?= base_url('admin/artists') ?>" class="flex items-center space-x-3 px-4 py-3 text-slate-400 hover:bg-slate-700 hover:text-white rounded-lg transition-colors <?= uri_string() == 'admin/artists' ? 'bg-slate-700 text-amber-500' : '' ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <span>Artists</span>
                </a>
                <a href="<?= base_url('admin/assistants') ?>" class="flex items-center space-x-3 px-4 py-3 text-slate-400 hover:bg-slate-700 hover:text-white rounded-lg transition-colors <?= uri_string() == 'admin/assistants' ? 'bg-slate-700 text-amber-500' : '' ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                    <span>Assistants</span>
                </a>
                <a href="<?= base_url('admin/regions') ?>" class="flex items-center space-x-3 px-4 py-3 text-slate-400 hover:bg-slate-700 hover:text-white rounded-lg transition-colors <?= strpos(uri_string(), 'admin/regions') !== false ? 'bg-slate-700 text-amber-500' : '' ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span>Regions</span>
                </a>
                <a href="<?= base_url('admin/packages') ?>" class="flex items-center space-x-3 px-4 py-3 text-slate-400 hover:bg-slate-700 hover:text-white rounded-lg transition-colors <?= strpos(uri_string(), 'admin/packages') !== false ? 'bg-slate-700 text-amber-500' : '' ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    <span>Packages</span>
                </a>
                
                <div class="pt-4 pb-2">
                    <p class="px-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Reports</p>
                </div>
                <a href="<?= base_url('admin/reports/artist_work') ?>" class="flex items-center space-x-3 px-4 py-3 text-slate-400 hover:bg-slate-700 hover:text-white rounded-lg transition-colors <?= strpos(uri_string(), 'admin/reports/artist_work') !== false ? 'bg-slate-700 text-amber-500' : '' ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Artist Workload</span>
                </a>
            </nav>
            <div class="p-4 border-t border-slate-700">
                <a href="<?= base_url('auth/logout') ?>" class="flex items-center space-x-2 text-red-400 hover:text-red-300 px-4 py-2 hover:bg-slate-700 rounded-lg transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span>Logout</span>
                </a>
            </div>
        </aside>
