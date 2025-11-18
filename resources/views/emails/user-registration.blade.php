<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #4F46E5;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 5px 5px 0 0;
        }
        .content {
            background-color: #f9fafb;
            padding: 30px;
            border: 1px solid #e5e7eb;
        }
        .credentials {
            background-color: white;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
            border-left: 4px solid #4F46E5;
        }
        .password {
            font-size: 18px;
            font-weight: bold;
            color: #4F46E5;
            padding: 10px;
            background-color: #EEF2FF;
            border-radius: 5px;
            display: inline-block;
            font-family: monospace;
        }
        .footer {
            text-align: center;
            padding: 20px;
            color: #6b7280;
            font-size: 12px;
        }
        .warning {
            background-color: #FEF3C7;
            border-left: 4px solid #F59E0B;
            padding: 15px;
            margin: 20px 0;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Selamat Datang!</h1>
        </div>
        
        <div class="content">
            <p>Halo <strong>{{ $user->name }}</strong>,</p>
            
            <p>Akun Anda telah berhasil dibuat. Berikut adalah informasi login Anda:</p>
            
            <div class="credentials">
                <p><strong>Email:</strong> {{ $user->email }}</p>
                <p><strong>Password:</strong></p>
                <div class="password">{{ $password }}</div>
                <p><strong>Role:</strong> {{ ucfirst($user->role) }}</p>
            </div>
            
            <div class="warning">
                <strong>⚠️ Penting:</strong>
                <ul>
                    <li>Segera ubah password Anda setelah login pertama kali</li>
                    <li>Jangan bagikan password ini kepada siapapun</li>
                    <li>Simpan email ini di tempat yang aman</li>
                </ul>
            </div>
            
            <p>Anda dapat login ke sistem menggunakan kredensial di atas.</p>
            
            <p>Jika Anda tidak merasa mendaftar atau memiliki pertanyaan, silakan hubungi administrator.</p>
        </div>
        
        <div class="footer">
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </div>
    </div>
</body>
</html>