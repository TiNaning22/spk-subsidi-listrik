<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Verifikasi Subsidi</title>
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

            <form class="space-y-6" action="" method="POST">
                @csrf

                <div class="space-y-3">
                    {{-- Input Email --}}
                    <div>
                        <label for="email" class="sr-only">Alamat Email</label>
                        <input id="email" name="email" type="email" autocomplete="email" required
                               class="w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md
                               focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-pln-lightblue
                               @error('email') border-red-500 @enderror"
                               placeholder="Alamat Email" value="{{ old('email') }}">
                    </div>

                    {{-- Input Password --}}
                    <div>
                        <label for="password" class="sr-only">Password</label>
                        <input id="password" name="password" type="password" autocomplete="current-password" required
                               class="w-full px-3 py-3 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md
                               focus:outline-none focus:ring-2 focus:ring-pln-lightblue focus:border-pln-lightblue
                               @error('password') border-red-500 @enderror"
                               placeholder="Password">
                    </div>
                </div>

                {{-- Error Message --}}
                @if ($errors->any())
                    <div class="text-red-600 text-sm">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember-me" name="remember" type="checkbox"
                               class="h-4 w-4 text-pln-darkblue focus:ring-pln-lightblue border-gray-300 rounded">
                        <label for="remember-me" class="ml-2 text-sm text-gray-900">Ingat saya</label>
                    </div>
                </div>

                <div>
                    <button type="submit"
                            class="w-full py-3 px-4 text-sm font-medium rounded-md text-white bg-pln-darkblue
                                   hover:bg-pln-lightblue focus:outline-none focus:ring-2 focus:ring-offset-2
                                   focus:ring-pln-darkblue transition duration-300">
                        Masuk
                    </button>
                </div>
            </form>

            <div class="text-center text-sm text-gray-500 mt-6">
                © {{ date('Y') }} RanggaPutra.
            </div>
        </div>
    </div>

</body>
</html>
