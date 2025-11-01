<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Verifikasi Subsidi</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'pln-darkblue': '#125d72',
                        'pln-lightblue': '#14a2ba',
                        'pln-softblue': '#e7f6f9',
                        'pln-yellow': '#efe62f',
                        'pln-gray': '#d9d9d9',
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .spinner {
            border: 3px solid #f3f3f3;
            border-top: 3px solid #125d72;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body class="bg-pln-yellow min-h-screen flex items-center justify-center">

    <div class="flex w-full max-w-6xl bg-white shadow-2xl rounded-xl overflow-hidden">

        {{-- Bagian kiri: gambar PLN --}}
        <div class="hidden md:flex md:w-1/2 bg-pln-softblue items-center justify-center p-10">
            <img src="{{ asset('images/vector-listrik.jpg') }}" alt="PLN Vector" class="max-w-sm w-full">
        </div>

        {{-- Bagian kanan: form login --}}
        <div class="w-full md:w-1/2 p-10 flex flex-col justify-center">
            <div class="text-center mb-8">
                <div class="flex justify-center">
                </div>
                <h2 class="mt-4 text-3xl font-bold text-gray-900">
                    Sistem Verifikasi Subsidi
                </h2>
                <p class="mt-2 text-sm text-gray-600">
                    Silakan masuk ke akun Anda
                </p>
            </div>

            <form id="loginForm" class="space-y-6">
                @csrf

                <div class="space-y-3">
                    {{-- Input Email --}}
                    <div>
                        <label for="email" class="sr-only">Alamat Email</label>
                        <input id="email" name="email" type="email" autocomplete="email" required
                               class="w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md
                               focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-pln-lightblue"
                               placeholder="Alamat Email">
                        <p id="emailError" class="text-red-600 text-sm mt-1 hidden"></p>
                    </div>

                    {{-- Input Password --}}
                    <div>
                        <label for="password" class="sr-only">Password</label>
                        <input id="password" name="password" type="password" autocomplete="current-password" required
                               class="w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md
                               focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-pln-lightblue"
                               placeholder="Password">
                        <p id="passwordError" class="text-red-600 text-sm mt-1 hidden"></p>
                    </div>
                </div>

                {{-- Error Message --}}
                <div id="errorMessage" class="hidden bg-red-50 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <strong class="font-bold">Error!</strong>
                    <span id="errorText" class="block sm:inline"></span>
                </div>

                {{-- Success Message --}}
                <div id="successMessage" class="hidden bg-green-50 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <strong class="font-bold">Berhasil!</strong>
                    <span id="successText" class="block sm:inline">Login berhasil, mengarahkan...</span>
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember-me" name="remember" type="checkbox"
                               class="h-4 w-4 text-pln-darkblue focus:ring-pln-lightblue border-gray-300 rounded">
                        <label for="remember-me" class="ml-2 text-sm text-gray-900">Ingat saya</label>
                    </div>
                </div>

                <div>
                    <button type="submit" id="loginButton"
                            class="w-full py-3 px-4 text-sm font-medium rounded-md text-white bg-pln-darkblue
                                   hover:bg-pln-lightblue focus:outline-none focus:ring-2 focus:ring-offset-2
                                   focus:ring-pln-darkblue transition duration-300 flex items-center justify-center">
                        <span id="buttonText">Masuk</span>
                        <div id="buttonSpinner" class="spinner ml-2 hidden"></div>
                    </button>
                </div>
            </form>

            <div class="text-center text-sm text-gray-500 mt-6">
                © {{ date('Y') }} RanggaPutra.
            </div>
        </div>
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            // Reset error messages
            document.getElementById('emailError').classList.add('hidden');
            document.getElementById('passwordError').classList.add('hidden');
            document.getElementById('errorMessage').classList.add('hidden');
            document.getElementById('successMessage').classList.add('hidden');

            // Get form data
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            // Show loading state
            const button = document.getElementById('loginButton');
            const buttonText = document.getElementById('buttonText');
            const buttonSpinner = document.getElementById('buttonSpinner');
            
            button.disabled = true;
            buttonText.textContent = 'Memproses...';
            buttonSpinner.classList.remove('hidden');

            try {
                const response = await fetch('/api/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        email: email,
                        password: password
                    })
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    // Save token to localStorage
                    localStorage.setItem('auth_token', data.data.token);
                    localStorage.setItem('user', JSON.stringify(data.data.user));

                    // Show success message
                    document.getElementById('successMessage').classList.remove('hidden');

                    // Redirect based on role
                    setTimeout(() => {
                        if (data.data.user.role === 'admin') {
                            window.location.href = '/dashboard/index';
                        } else if (data.data.user.role === 'surveyor') {
                            window.location.href = '/surveyor/dashboard';
                        } else {
                            window.location.href = '/dashboard';
                        }
                    }, 1500);
                } else {
                    // Handle validation errors
                    if (data.errors) {
                        if (data.errors.email) {
                            const emailError = document.getElementById('emailError');
                            emailError.textContent = data.errors.email[0];
                            emailError.classList.remove('hidden');
                        }
                        if (data.errors.password) {
                            const passwordError = document.getElementById('passwordError');
                            passwordError.textContent = data.errors.password[0];
                            passwordError.classList.remove('hidden');
                        }
                    } else {
                        // Show general error message
                        const errorMessage = document.getElementById('errorMessage');
                        const errorText = document.getElementById('errorText');
                        errorText.textContent = data.message || 'Login gagal. Silakan coba lagi.';
                        errorMessage.classList.remove('hidden');
                    }

                    // Reset button
                    button.disabled = false;
                    buttonText.textContent = 'Masuk';
                    buttonSpinner.classList.add('hidden');
                }
            } catch (error) {
                console.error('Error:', error);
                
                // Show error message
                const errorMessage = document.getElementById('errorMessage');
                const errorText = document.getElementById('errorText');
                errorText.textContent = 'Terjadi kesalahan. Silakan coba lagi.';
                errorMessage.classList.remove('hidden');

                // Reset button
                button.disabled = false;
                buttonText.textContent = 'Masuk';
                buttonSpinner.classList.add('hidden');
            }
        });

        // Clear error on input
        document.getElementById('email').addEventListener('input', function() {
            document.getElementById('emailError').classList.add('hidden');
            document.getElementById('errorMessage').classList.add('hidden');
        });

        document.getElementById('password').addEventListener('input', function() {
            document.getElementById('passwordError').classList.add('hidden');
            document.getElementById('errorMessage').classList.add('hidden');
        });
    </script>

</body>
</html>