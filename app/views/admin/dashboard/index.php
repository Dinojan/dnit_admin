@extends('admin.app')

@section('content')
<!-- Hero Section -->
<section class="text-center py-16 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-2xl mb-12">
    <h1 class="text-5xl font-bold mb-6">Welcome to DNI DBR</h1>
    <p class="text-xl mb-8 max-w-2xl mx-auto">A modern, lightweight PHP MVC framework with beautiful Tailwind CSS styling</p>
    <div class="flex justify-center space-x-4">
        <a href="/about" class="bg-white text-blue-600 hover:bg-gray-100 text-lg px-8 py-3 rounded-lg font-semibold transition duration-200">Get Started</a>
        <a href="/test" class="border-2 border-white hover:bg-white hover:text-blue-600 text-lg px-8 py-3 rounded-lg font-semibold transition duration-200">Explore Features</a>
    </div>
</section>

<!-- Features Grid -->
<section class="mb-16">
    <h2 class="text-3xl font-bold text-center text-gray-800 mb-12">Why Choose DNI DBR?</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <!-- Feature 1 -->
        <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition duration-300 border border-gray-100">
            <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center mb-4">
                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
            </div>
            <h3 class="text-xl font-semibold text-gray-800 mb-3">Lightning Fast</h3>
            <p class="text-gray-600">Optimized routing and minimal overhead for maximum performance.</p>
        </div>
        
        <!-- Feature 2 -->
        <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition duration-300 border border-gray-100">
            <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center mb-4">
                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"></path>
                </svg>
            </div>
            <h3 class="text-xl font-semibold text-gray-800 mb-3">MVC Architecture</h3>
            <p class="text-gray-600">Clean separation with Models, Views, and Controllers.</p>
        </div>
        
        <!-- Feature 3 -->
        <div class="bg-white p-6 rounded-xl shadow-lg hover:shadow-xl transition duration-300 border border-gray-100">
            <div class="w-14 h-14 bg-purple-100 rounded-xl flex items-center justify-center mb-4">
                <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path>
                </svg>
            </div>
            <h3 class="text-xl font-semibold text-gray-800 mb-3">Tailwind CSS</h3>
            <p class="text-gray-600">Beautiful, responsive design with utility-first CSS.</p>
        </div>
    </div>
</section>

<!-- Quick Actions -->
<section class="bg-gray-100 rounded-2xl p-12">
    <div class="text-center">
        <h2 class="text-3xl font-bold text-gray-800 mb-4">Ready to Explore?</h2>
        <p class="text-xl text-gray-600 mb-8">Check out these demo pages to see the framework in action.</p>
        
        <div class="flex flex-wrap justify-center gap-4">
            <a href="/test" class="bg-blue-600 hover:bg-blue-700 text-white text-lg px-6 py-3 rounded-lg font-semibold transition duration-200">
                Test Page
            </a>
            <a href="/about" class="bg-green-600 hover:bg-green-700 text-white text-lg px-6 py-3 rounded-lg font-semibold transition duration-200">
                About
            </a>
            <a href="/hello/Developer" class="bg-purple-600 hover:bg-purple-700 text-white text-lg px-6 py-3 rounded-lg font-semibold transition duration-200">
                Say Hello
            </a>
        </div>
    </div>
</section>
@endsection

@push('js')
<script>
    console.log("Page loaded");
</script>
@endpush