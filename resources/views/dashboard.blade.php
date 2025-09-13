<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-6">
<div class="bg-white shadow-lg rounded-xl p-8 w-full max-w-lg space-y-8">
    <div class="text-center">
        <h1 class="text-3xl font-bold mb-1">Welcome, {{ $user->username }}!</h1>
    </div>
    <div class="space-y-4">
        <form action="{{ route('generate-link') }}" method="POST">
            @csrf
            <input type="hidden" name="token" value="{{$user->token}}">
            <button type="submit"
                    class="w-full bg-blue-500 text-white py-2 rounded-lg hover:bg-blue-600 transition">
                Generate New Link
            </button>
        </form>
        <form action="{{ route('destroy-link', ['token' => $user->token]) }}" method="POST">
            @csrf
            <input type="hidden" name="token" value="{{$user->token}}">
            <button type="submit"
                    class="w-full bg-red-500 text-white py-2 rounded-lg hover:bg-red-600 transition">
                Deactivate Link
            </button>
        </form>
    </div>
    <hr class="my-6">
    <div class="grid grid-cols-2 gap-4">
        <button id="luckyBtn"
                class="bg-green-500 text-white py-2 rounded-lg hover:bg-green-600 transition">
            Im Feeling Lucky
        </button>
        <button id="historyBtn"
                class="bg-yellow-500 text-white py-2 rounded-lg hover:bg-yellow-600 transition">
            History
        </button>
    </div>
    <div id="resultArea" class="bg-gray-100 border border-gray-300 rounded-lg p-4 min-h-[120px] text-gray-800">
        <p class="text-center text-gray-500">Results will appear here...</p>
    </div>
</div>
<script>
    const token = "{{ $user->token }}";
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const resultArea = document.getElementById('resultArea');
    const luckyBtn = document.getElementById('luckyBtn');
    const historyBtn = document.getElementById('historyBtn');

    function disableButtonTemporarily(button, duration = 500) {
        button.disabled = true;
        button.classList.add('opacity-50', 'cursor-not-allowed');
        setTimeout(() => {
            button.disabled = false;
            button.classList.remove('opacity-50', 'cursor-not-allowed');
        }, duration);
    }

    luckyBtn.addEventListener('click', async () => {
        disableButtonTemporarily(luckyBtn);
        try {
            const res = await fetch(`/link/${token}/lucky-game`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
            });
            const data = await res.json();
            resultArea.innerHTML = `
                <p class="font-semibold">
                    Number: ${data.record.number};
                    Result:
                    <span class="${data.record.is_win ? 'text-green-600' : 'text-red-600'}">
                        ${data.record.is_win ? 'Win' : 'Lose'}
                    </span>;
                    Prize: ${data.record.amount}
                </p>
            `;
        } catch (err) {
            resultArea.innerHTML = `<p class="text-red-500">Error: ${err.message}</p>`;
        }
    });
    historyBtn.addEventListener('click', async () => {
        disableButtonTemporarily(historyBtn);
        try {
            const res = await fetch(`/link/${token}/history`);
            const data = await res.json();
            let html = '<ul class="list-disc list-inside">';
            data.records.forEach(item => {
                html += `<li class="font-semibold">
                Number: ${item.number};
                Result:
                <span class="${item.is_win ? 'text-green-600' : 'text-red-600'}">
                    ${item.is_win ? 'Win' : 'Lose'}
                </span>;
                Prize: ${item.amount}
                </li>`;
            });
            html += '</ul>';
            resultArea.innerHTML = html;
        } catch (err) {
            resultArea.innerHTML = `<p class="text-red-500">Error: ${err.message}</p>`;
        }
    });
</script>
</body>
</html>
