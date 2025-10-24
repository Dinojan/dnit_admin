<!DOCTYPE html>
<html lang="en">
@include('admin.layouts.head', ['title' => $title ?? 'DNI DBR'])

<body class="bg-gray-50 min-h-screen dark:bg-gray-900 transition-colors duration-300">
    @include('admin.layouts.preloader')
    @include('admin.layouts.navbar')
    @include('admin.layouts.menubar')
    
    <main class="container mx-auto px-4 py-8">
        @yield('content')
    </main>
    
    @include('admin.layouts.footer')
    @include('admin.layouts.script')
</body>
</html>