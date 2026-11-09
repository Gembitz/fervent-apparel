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

    {{-- Main Content Injection --}}
    <main class="flex-grow">
        @yield('content')
    </main>

    {{-- Footer --}}
    @include('layout.footer')

    @stack('scripts')
</body>
</html>
