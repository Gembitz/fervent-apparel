<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    @include('layout.head')
</head>
<body class="bg-[#FBFBFB] text-slate-800 min-h-screen flex flex-col font-sans antialiased"
      x-data="{
          mobileMenuOpen: false,
          searchOpen: false,
          isLoggedIn: false,
          currentUser: null,
          init() {
              try {
                  const raw = localStorage.getItem('fervent_current_user');
                  if (raw) {
                      this.currentUser = JSON.parse(raw);
                      this.isLoggedIn = true;
                  }
              } catch(e) {
                  this.isLoggedIn = false;
              }
          },
          logoutUser() {
              try {
                  localStorage.removeItem('fervent_current_user');
              } catch(e) {}
              this.isLoggedIn = false;
              this.currentUser = null;
              window.location.href = '{{ route('login') }}';
          }
      }">

    {{-- Main Navbar & Announcement Bar --}}
    @include('layout.navbar')

    {{-- Flash Notifications --}}
    @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="flex items-center justify-between gap-3 bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl text-sm font-medium">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-rose-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        </div>
    @endif
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="flex items-center justify-between gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm font-medium">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        </div>
    @endif

    {{-- Main Content Injection --}}
    <main class="flex-grow">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('layout.footer')

    @stack('scripts')
</body>
</html>
