<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Main Page</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

@if(!isset($token) || !$token)
    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
        <h1 class="text-2xl font-bold mb-6 text-center">Register</h1>
        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">Username</label>
                <input type="text" name="username" required placeholder="Jack"
                       class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1" for="phone">Phone Number</label>
                <input
                    type="tel"
                    name="phone"
                    id="phone"
                    placeholder="+380991234567"
                    pattern="^\+\d{10,15}$"
                    required
                    class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 text-gray-800 placeholder-gray-400"
                >
                <p class="text-xs text-gray-500 mt-1">Format: +380991234567</p>
            </div>
            <button type="submit"
                    class="w-full bg-blue-500 text-white py-2 rounded-lg hover:bg-blue-600 transition">
                Register
            </button>
        </form>
    </div>
@else
    <div class="flex flex-col items-center justify-center bg-white p-8 rounded-lg shadow-md w-full max-w-lg">
        <h1 class="text-2xl font-bold mb-6 text-center">Your Unique Link</h1>
        <input type="text" value="{{ env('APP_URL') . '/dashboard/' . $token }}" id="tokenInput"
               readonly
               class="w-full text-center px-4 py-2 border rounded-lg text-gray-800 text-lg mb-4">
        <div class="flex space-x-4">
            <button onclick="copyToken()"
                    class="bg-green-500 text-white py-2 px-6 rounded-lg hover:bg-green-600 transition">
                Copy Link
            </button>
            <button onclick="goToLink()"
                    class="bg-blue-500 text-white py-2 px-6 rounded-lg hover:bg-blue-600 transition">
                Go to Link
            </button>
        </div>
        <p id="copyMessage" class="text-sm text-green-600 mt-2 opacity-0 transition-opacity duration-300">Link
            copied!</p>
    </div>
    <script>
        function copyToken() {
            const tokenInput = document.getElementById('tokenInput');
            navigator.clipboard.writeText(tokenInput.value).then(() => {
                const msg = document.getElementById('copyMessage');
                msg.classList.remove('opacity-0');
                msg.classList.add('opacity-100');

                setTimeout(() => {
                    msg.classList.remove('opacity-100');
                    msg.classList.add('opacity-0');
                }, 2000);
            }).catch(err => {
                console.log("Copy Error: " + err);
            });
        }

        function goToLink() {
            const tokenInput = document.getElementById('tokenInput');
            const url = tokenInput.value;
            window.open(url, '_blank');
        }
    </script>
@endif
</body>
<script>
    document.getElementById('phone').addEventListener('input', function (e) {
        this.value = this.value.replace(/[^\d\+]/g, '');
    });
</script>
</html>
