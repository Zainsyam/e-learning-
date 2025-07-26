<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Platform E-Learning</title>

    {{-- Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Google Fonts: Poppins --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    {{-- Toastify CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f0f4f8;
        }
    </style>
</head>

<body>
    <div id="auth" class="flex items-center justify-center min-h-screen">
        <div class="container mx-auto p-4">
            <div class="flex flex-wrap shadow-2xl rounded-2xl overflow-hidden bg-white">
                
                <!-- Kolom Kiri: Form Login -->
                <div class="w-full lg:w-1/2 p-8 sm:p-12">
                    <div id="auth-left">
                        <div class="auth-logo mb-8 text-center sm:text-left">
                            <a href="#">
                                <img src="/img/logo/logo.png" alt="Logo" class="h-12 w-auto inline-block">
                            </a>
                        </div>
                        <h1 class="text-3xl sm:text-4xl font-bold text-gray-800">Selamat Datang!</h1>
                        <p class="text-gray-500 mb-8">Masuk untuk melanjutkan ke dashboard Anda.</p>

                        <form action="{{ route('login.store') }}" method="POST">
                            @csrf
                            <div class="form-group relative mb-6">
                                <label for="email" class="block text-sm font-medium text-gray-600 mb-1">Email</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                                        <i class="bi bi-person text-gray-400"></i>
                                    </span>
                                    <input type="email" class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200" value="{{ old('email') }}" name="email" placeholder="contoh@email.com" required>
                                </div>
                            </div>
                            
                            <div class="form-group relative mb-4">
                                 <label for="password" class="block text-sm font-medium text-gray-600 mb-1">Password</label>
                                 <div class="relative">
                                    <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                                        <i class="bi bi-shield-lock text-gray-400"></i>
                                    </span>
                                    <input type="password" name="password" class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200" placeholder="••••••••" required>
                                </div>
                            </div>
                            
                            <div class="form-check flex justify-between items-center mb-6">
                                <div class="flex items-center">
                                    <input class="form-check-input h-4 w-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" type="checkbox" name="remember" id="remember">
                                    <label class="ml-2 block text-sm text-gray-700" for="remember">
                                        Ingat saya
                                    </label>
                                </div>
                                <a href="#" class="text-sm text-blue-600 hover:underline">Lupa password?</a>
                            </div>
                            
                            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg shadow-lg transform hover:scale-105 transition duration-300">
                                Log In
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Kolom Kanan: Ilustrasi -->
                <div class="w-full lg:w-1/2 hidden lg:flex items-center justify-center bg-gradient-to-br from-blue-500 to-teal-400 p-12">
                    <div class="text-white text-center">
                        <img src="data:image/jpeg;base64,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" alt="E-learning Illustration" class="w-full h-auto max-w-md mx-auto">
                        <h2 class="text-3xl font-bold mt-8">Mulai Perjalanan Belajar Anda</h2>
                        <p class="mt-4 text-blue-100">Platform e-learning interaktif untuk mendukung kesuksesan akademis Anda.</p>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Toastify JS --}}
    <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    
    {{-- Logika untuk menampilkan notifikasi --}}
    @if (session()->has('warning'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Toastify({
              text: "{{ session('warning') }}",
              duration: 3000,
              close: true,
              gravity: "top", // `top` or `bottom`
              position: "right", // `left`, `center` or `right`
              stopOnFocus: true, // Prevents dismissing of toast on hover
              style: {
                background: "linear-gradient(to right, #ffc107, #ff9800)",
              },
            }).showToast();
        });
    </script>
    @endif
    @if (session()->has('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Toastify({
              text: "{{ session('success') }}",
              duration: 3000,
              close: true,
              gravity: "top",
              position: "right",
              style: {
                background: "linear-gradient(to right, #00b09b, #96c93d)",
              },
            }).showToast();
        });
    </script>
    @endif

</body>
</html>
