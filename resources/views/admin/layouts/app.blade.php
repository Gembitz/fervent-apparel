<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    @include('admin.layouts.head')
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen font-sans antialiased overflow-x-clip" x-data="{ sidebarOpen: true, mobileSidebarOpen: false }">

    <div class="flex min-h-screen">

        {{-- Sidebar --}}
        @include('admin.layouts.sidebar')

        {{-- Main Content Area --}}
        <div class="flex-1 flex flex-col min-w-0 transition-all duration-300" :class="sidebarOpen ? 'lg:ml-64' : 'lg:ml-20'">

            {{-- Top Header --}}
            @include('admin.layouts.header')

            {{-- Page Content --}}
            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                @yield('content')
            </main>

            {{-- Footer --}}
            @include('admin.layouts.footer')
        </div>
    </div>

    @stack('scripts')
</body>
</html>

