<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($title) ? $title . ' - Chirper' : 'Chirper' }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Instrument Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex flex-col bg-gray-50 font-sans text-gray-900 antialiased">

    <nav class="bg-white border-b border-gray-100 sticky top-0 z-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="shrink-0">
                    <a href="/" class="text-xl font-bold tracking-tight text-gray-900 hover:text-blue-600 transition-colors flex items-center gap-2">
                        <span>🐦</span> Chirper
                    </a>
                </div>

                <div class="flex items-center gap-4">
                    <a href="#" class="text-sm font-medium text-gray-500 hover:text-gray-900 transition-colors">Sign In</a>
                    <a href="#" class="text-sm font-medium bg-gray-900 text-white px-5 py-2.5 rounded-full hover:bg-gray-800 transition-all shadow-sm">Sign Up</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-1 w-full max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 md:py-16">
        {{ $slot }}
    </main>
    
    <footer class="bg-white border-t border-gray-100 mt-auto">
      <div class="max-w-5xl mx-auto px-4 py-8 sm:px-6 lg:px-8 text-center">
          <p class="text-sm text-gray-400">
              © {{ date('Y') }} Built with Laravel and 
              <span class="text-red-400">❤️</span> 
              by Tommy Ridwan (230170151)
          </p>
      </div>
    </footer>

</body>
</html>