<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>System Login - KIU Task Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#181825] text-[#cdd6f4] min-h-screen flex justify-center items-center font-mono">
    <div class="w-full max-w-md bg-[#1e1e2e] p-8 rounded-lg border border-[#313244] shadow-2xl">
        <div class="mb-6">
            <h2 class="text-xl font-bold text-[#b4befe]">$ authenticate_user()</h2>
            <p class="text-xs text-[#9399b2] mt-1">Please pass active session credentials.</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 p-3 bg-[#f38ba8]/20 border border-[#f38ba8] text-[#f38ba8] text-xs rounded">
                @foreach ($errors->all() as $error)
                    <div>[ERROR] {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-xs font-semibold text-[#a6adc8] mb-1">email_address:</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full bg-[#11111b] border border-[#45475a] rounded p-2.5 text-sm text-[#cdd6f4] focus:outline-none focus:border-[#89b4fa]">
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-[#a6adc8] mb-1">password_hash:</label>
                <input type="password" id="password" name="password" required autocomplete="current-password"
                    class="w-full bg-[#11111b] border border-[#45475a] rounded p-2.5 text-sm text-[#cdd6f4] focus:outline-none focus:border-[#89b4fa]">
            </div>

            <div class="flex items-center justify-between pt-2">
                <label class="inline-flex items-center text-xs text-[#9399b2] cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded bg-[#11111b] border-[#45475a] text-[#89b4fa] focus:ring-0 mr-2">
                    keep_session_alive
                </label>
                <a href="{{ route('register') }}" class="text-xs text-[#f9e2af] hover:underline">need_account?</a>
            </div>

            <button type="submit" class="w-full py-2.5 mt-4 bg-[#89b4fa] hover:bg-[#74c7ec] text-[#11111b] font-bold rounded text-sm transition-all">
                EXECUTE_LOGIN
            </button>
        </form>
    </div>
</body>
</html>
