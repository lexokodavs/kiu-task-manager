<x-app-layout>
    <x-slot name="header">
        <span class="text-xs font-mono text-[#6c7086]">system_root /</span> <span class="font-mono text-[#b4befe]">initialize_workspace()</span>
    </x-slot>

    <div class="py-12 font-mono">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Welcome System Status Alert Box -->
            <div class="bg-[#1e1e2e] border border-[#313244] overflow-hidden rounded-lg p-6 shadow-xl">
                <div class="flex items-center space-x-2 text-sm text-[#a6e3a1]">
                    <span class="animate-pulse">●</span>
                    <span class="font-bold">[SESSION_ACTIVE]</span>
                    <span class="text-[#cdd6f4]">{{ __("You're logged in!") }}</span>
                </div>
                <p class="text-xs text-[#9399b2] mt-2">Authenticated as terminal user: <span class="text-[#f9e2af]">{{ Auth::user()->email }}</span></p>
            </div>

            <!-- Dev Layout Grid Layout -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <!-- Engine Metadata Panel -->
                <div class="bg-[#1e1e2e] border border-[#313244] rounded-lg p-6 flex flex-col justify-between shadow-lg">
                    <div>
                        <h4 class="text-xs font-bold text-[#a6adc8] uppercase tracking-wider mb-4">// System Engine Properties</h4>
                        <div class="space-y-3 text-xs">
                            <div class="flex justify-between border-b border-[#313244] pb-1">
                                <span class="text-[#9399b2]">database_driver:</span>
                                <span class="text-[#f9e2af]">SQLite</span>
                            </div>
                            <div class="flex justify-between border-b border-[#313244] pb-1">
                                <span class="text-[#9399b2]">schema_status:</span>
                                <span class="text-[#a6e3a1]">migrated</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-[#9399b2]">environment:</span>
                                <span class="text-[#89b4fa]">local_dev</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-[#313244] flex items-center justify-between text-xs text-[#9399b2]">
                        <span>Engine Version: v1.0.0</span>
                        <span class="text-[#a6e3a1]">● Sync Ready</span>
                    </div>
                </div>

                <!-- Core Work Area Shortcut Panel -->
                <div class="md:col-span-2 bg-[#1e1e2e] border border-[#313244] rounded-lg p-6 shadow-lg">
                    <div class="flex justify-between items-center mb-6">
                        <h4 class="text-xs font-bold text-[#a6adc8] uppercase tracking-wider">// task_manager_shortcuts</h4>
                        <a href="{{ route('tasks.index') }}" class="px-3 py-1.5 bg-[#89b4fa] hover:bg-[#74c7ec] text-[#11111b] text-xs font-bold rounded transition-all">
                            launch_manager() →
                        </a>
                    </div>

                    <!-- Informational Workspace Status Details -->
                    <div class="p-4 bg-[#11111b] border border-[#313244] rounded text-xs space-y-2 text-[#a6adc8]">
                        <p class="text-[#cdd6f4] font-bold text-sm mb-1">Welcome to your updated workspace dashboard.</p>
                        <p>All routing operations inside the dashboard view are executing correctly through your resource controllers. Use the top navigation or the initialization macro above to view, filter, and structure your assigned tasks or customize your database tracking configurations.</p>
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
