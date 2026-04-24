<x-layout>
    <x-slot:title>
        Welcome
    </x-slot:title>

    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 p-8 sm:p-12 transition-all hover:shadow-md flex flex-col md:flex-row items-center gap-10">
            
            <div class="flex-1 text-center md:text-left">
                <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-gray-900 mb-4">
                    Welcome to <span class="text-blue-600">Chirper!</span>
                </h1>
                <p class="text-lg text-gray-500 leading-relaxed mb-8">
                    This is your brand new Laravel application. It's time to make it sing, share your moments, and connect with the world.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-3 justify-center md:justify-start">
                    <a href="#" class="inline-flex justify-center items-center px-6 py-3 text-sm font-semibold text-white bg-blue-600 rounded-full hover:bg-blue-700 transition-all shadow-sm">
                        Get Started
                    </a>
                    <a href="#" class="inline-flex justify-center items-center px-6 py-3 text-sm font-semibold text-gray-700 bg-white border border-gray-200 rounded-full hover:bg-gray-50 hover:border-gray-300 transition-all shadow-sm">
                        Learn More
                    </a>
                </div>
            </div>

            <div class="hidden md:flex shrink-0 w-40 h-40 bg-blue-50 rounded-full items-center justify-center border-8 border-white shadow-sm">
                <span class="text-6xl translate-x-1 translate-y-1">🐦</span>
            </div>

        </div>
    </div>
</x-layout>