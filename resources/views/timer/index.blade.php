<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PomoTimer</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#db524d] text-white font-sans antialiased min-h-screen flex flex-col items-center justify-center" x-data="pomodoroTimer()">

    <!-- Header Navigation -->
    <header class="absolute top-0 w-full p-6 flex justify-between items-center max-w-4xl mx-auto left-0 right-0">
        <div class="flex items-center gap-2 text-2xl font-bold">
            <svg class="w-8 h-8" fill="white" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
            PomoTimer
        </div>
        <div class="space-x-4 text-lg">
            @auth
                <span>Hi, {{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="hover:underline">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="hover:underline">Login</a>
                <a href="{{ route('register') }}" class="hover:underline">Register</a>
            @endauth
        </div>
    </header>

    <!-- Main Timer Card -->
    <main class="w-full max-w-lg mt-10">
        <div class="bg-white/20 backdrop-blur-sm rounded-xl p-8 flex flex-col items-center shadow-lg">
            
            <!-- Tabs -->
            <div class="flex space-x-4 mb-10 text-lg">
                <button @click="switchMode('pomodoro')" :class="{'bg-black/20 font-bold': mode === 'pomodoro'}" class="px-4 py-1 rounded transition">Pomodoro</button>
                <button @click="switchMode('shortBreak')" :class="{'bg-black/20 font-bold': mode === 'shortBreak'}" class="px-4 py-1 rounded transition">Short Break</button>
                <button @click="switchMode('longBreak')" :class="{'bg-black/20 font-bold': mode === 'longBreak'}" class="px-4 py-1 rounded transition">Long Break</button>
            </div>

            <!-- Timer Display -->
            <div class="text-[8rem] font-bold leading-none mb-10 tracking-wider" x-text="formattedTime"></div>

            <!-- Start/Pause Button -->
            <button @click="toggleTimer" class="bg-white text-[#db524d] text-2xl font-bold px-12 py-3 rounded-lg shadow-md hover:bg-gray-100 transition duration-200 uppercase" x-text="isRunning ? 'Pause' : 'Start'">
            </button>
        </div>

        <!-- Add Preset Button Logic -->
        <div class="mt-6 flex justify-center">
            @auth
                <!-- Jika Login: Buka modal/form untuk menambah preset -->
                <button class="bg-white/20 text-white/70 hover:bg-white/30 hover:text-white transition w-full py-3 rounded-lg text-xl font-semibold backdrop-blur-sm">
                    Add Preset
                </button>
            @else
                <!-- Jika Guest: Arahkan ke halaman login -->
                <a href="{{ route('login') }}" class="bg-white/10 text-white/50 w-full py-3 rounded-lg text-xl font-semibold backdrop-blur-sm flex justify-center hover:bg-white/20 transition">
                    Add Preset (Login Required)
                </a>
            @endauth
        </div>
    </main>

</body>
</html>