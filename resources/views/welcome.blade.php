<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KIU Task Manager</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#181825] text-[#cdd6f4] min-h-screen flex flex-col justify-center items-center font-mono">
    <div class="max-w-xl text-center px-6">
        <h1 class="text-4xl font-bold text-[#b4befe] mb-2">$ kiu-task-manager --status</h1>
        <p class="text-[#9399b2] mb-8 text-sm">A minimalist terminal-inspired engine for academic task tracking and database schema testing.</p>
        
        <div class="flex justify-center gap-4">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="px-5 py-2.5 bg-[#313244] hover:bg-[#45475a] border border-[#585b70] rounded text-sm transition-all">
                        go_to_dashboard()
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-5 py-2.5 bg-[#89b4fa] hover:bg-[#74c7ec] text-[#11111b] font-bold rounded text-sm transition-all">
                        sys_login()
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="px-5 py-2.5 bg-[#313244] hover:bg-[#45475a] border border-[#585b70] rounded text-sm transition-all">
                            register_new_user()
                        </a>
                    @endif
                @endauth
            @endif
        </div>
    </div>
</body>
</html>
