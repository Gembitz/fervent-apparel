<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    @include('layout.head')
</head>
@php
    $serverAuthUser = Auth::check() ? [
        'fullName' => Auth::user()->name,
        'email' => Auth::user()->email,
        'role' => Auth::user()->role ?? 'pelanggan',
        'isAdmin' => method_exists(Auth::user(), 'isAdmin') ? Auth::user()->isAdmin() : (Auth::user()->role === 'admin'),
    ] : null;

    $serverFavoriteIds = [];
    if (Auth::check()) {
        try {
            $serverFavoriteIds = \App\Models\Favorit::where('user_id', Auth::id())
                ->pluck('produk_id')
                ->map(fn ($id) => (int) $id)
                ->values()
                ->all();
        } catch (\Throwable $e) {
            $serverFavoriteIds = [];
        }
    }
@endphp
<body class="bg-[#FBFBFB] text-slate-800 min-h-screen flex flex-col font-sans antialiased overflow-x-clip"
      @keydown.escape.window="mobileMenuOpen = false; searchOpen = false"
      x-effect="document.body.style.overflowY = mobileMenuOpen ? 'hidden' : ''"
      {{-- [PRESENTASI - GLOBAL STATE] Data auth, jumlah keranjang, & daftar ID favorit dikirim aman dari Laravel via Js::from --}}
      x-data="{
          mobileMenuOpen: false,
          searchOpen: false,
          isLoggedIn: {{ auth()->check() ? 'true' : 'false' }},
          cartCount: {{ auth()->check() ? (int) \App\Models\Keranjang::where('user_id', auth()->id())->sum('kuantitas') : 0 }},
          favoriteIds: {{ Js::from($serverFavoriteIds) }},
          get favoriteCount() {
              return Array.isArray(this.favoriteIds) ? this.favoriteIds.length : 0;
          },
          // [PRESENTASI - ALUR AJAX FAVORIT] Kirim POST fetch + X-CSRF-TOKEN -> update favoriteIds real-time tanpa reload
          async toggleFavorite(produkId) {
              const id = Number(produkId);
              if (!this.isLoggedIn) {
                  window.location.href = '{{ route('login') }}';
                  return null;
              }
              if (!id) return null;
              try {
                  const res = await fetch(`/favorites/toggle/${id}`, {
                      method: 'POST',
                      headers: {
                          'Content-Type': 'application/json',
                          'X-CSRF-TOKEN': '{{ csrf_token() }}',
                          'Accept': 'application/json'
                      }
                  });
                  if (res.status === 401) {
                      window.location.href = '{{ route('login') }}';
                      return null;
                  }
                  const json = await res.json();
                  if (res.ok && json.success) {
                      if (json.wishlisted) {
                          if (!this.favoriteIds.includes(id)) {
                              this.favoriteIds = [...this.favoriteIds, id];
                          }
                      } else {
                          this.favoriteIds = this.favoriteIds.filter(f => f !== id);
                      }
                      window.dispatchEvent(new CustomEvent('favorite-updated', { detail: json }));
                      return Boolean(json.wishlisted);
                  }
              } catch (e) {}
              return null;
          },
          updateCartCount(event = null) {
              if (!this.isLoggedIn) {
                  this.cartCount = 0;
                  try {
                      localStorage.removeItem('fervent_cart');
                      localStorage.removeItem('fervent_checkout_items');
                      localStorage.removeItem('fervent_voucher');
                  } catch(e) {}
                  return;
              }
              if (event && event.detail && typeof event.detail.count === 'number') {
                  this.cartCount = event.detail.count;
              }
          },
          currentUser: {{ Js::from(auth()->check() ? [
              'id' => auth()->user()->id,
              'fullName' => auth()->user()->name,
              'email' => auth()->user()->email,
              'role' => auth()->user()->role,
              'isAdmin' => auth()->user()->role === 'admin',
              'poin_reward' => auth()->user()->poin_reward ?? 0
          ] : null) }},
          init() {
              this.updateCartCount();
              window.addEventListener('cart-updated', (e) => this.updateCartCount(e));
              window.addEventListener('storage', () => this.updateCartCount());
              window.addEventListener('pageshow', (e) => {
                  if (e.persisted) {
                      window.location.reload();
                  }
              });

              @if(auth()->check())
                  try {
                      localStorage.setItem('fervent_current_user', JSON.stringify(this.currentUser));
                  } catch(e) {}
              @else
                  this.cartCount = 0;
                  try {
                      localStorage.removeItem('fervent_current_user');
                      localStorage.removeItem('claimed_vouchers');
                      localStorage.removeItem('fervent_cart');
                      localStorage.removeItem('fervent_checkout_items');
                      localStorage.removeItem('fervent_voucher');
                  } catch(e) {}
              @endif
          },
          logoutUser() {
              try {
                  localStorage.removeItem('fervent_current_user');
                  localStorage.removeItem('claimed_vouchers');
                  localStorage.removeItem('fervent_cart');
                  localStorage.removeItem('fervent_checkout_items');
                  localStorage.removeItem('fervent_voucher');
              } catch(e) {}
              this.isLoggedIn = false;
              this.currentUser = null;
              this.cartCount = 0;
              document.getElementById('logout-form').submit();
          }
      }">

    {{-- Form Logout Laravel (POST + CSRF) --}}
    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
        @csrf
    </form>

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

    {{-- [PRESENTASI - TAMPILAN CLEAN] Modal Virtual Try-On hanya dimuat pada halaman detail produk (products.show) --}}
    @if(request()->routeIs('products.show'))
        @include('components.ai-tryon-modal')
    @endif

    @stack('scripts')
</body>
</html>
