<x-guest-layout>
    <x-slot name="title">Cadastro - JML Kanban</x-slot>

    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        @keyframes pulseBlob {
            0%, 100% { transform: scale(1) translate(0, 0); }
            50% { transform: scale(1.05) translate(10px, -10px); }
        }
    </style>

    <div class="relative bg-gradient-to-br from-[#0B0F26] via-[#0E1D34] to-[#001F33] min-h-screen flex items-center justify-center overflow-hidden">
        <!-- Blobs -->
        <div class="absolute w-[600px] h-[600px] bg-[#00FFB2] opacity-60 rounded-full blur-[200px] top-[-150px] left-[-150px] z-0 animate-[pulseBlob_8s_ease-in-out_infinite] mix-blend-screen"></div>
        <div class="absolute w-[500px] h-[500px] bg-[#B12EFF] opacity-60 rounded-full blur-[200px] bottom-[-120px] right-[-120px] z-0 animate-[pulseBlob_10s_ease-in-out_infinite] mix-blend-screen"></div>
        <div class="absolute w-[500px] h-[500px] bg-[#009EFF] opacity-50 rounded-full blur-[180px] top-[30%] left-[50%] -translate-x-1/2 -translate-y-1/2 z-0 animate-[pulseBlob_12s_ease-in-out_infinite] mix-blend-screen"></div>

        <div class="relative bg-black/30 backdrop-blur-md rounded-xl p-10 w-full max-w-sm shadow-lg z-10">
            <div class="flex flex-col items-center mb-6">
                <img src="{{ asset('imagens/logo_GrupoJML_branco.png') }}" class="w-26 h-24 mb-4" alt="Logo JML">
                <h1 class="text-white text-2xl font-semibold">Criar sua conta</h1>
            </div>

            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4 text-sm text-center">
                    <strong class="font-bold">Erro:</strong> {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <input type="text" name="name" placeholder="Digite seu nome" required
                       class="w-full px-4 py-2 rounded-lg bg-gray-800 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500" />

                <input type="email" name="email" placeholder="Digite seu Gmail" required
                       class="w-full px-4 py-2 rounded-lg bg-gray-800 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500" />

                <input type="password" name="password" placeholder="Digite sua senha" required
                       class="w-full px-4 py-2 rounded-lg bg-gray-800 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500" />

                <input type="password" name="password_confirmation" placeholder="Confirme sua senha" required
                       class="w-full px-4 py-2 rounded-lg bg-gray-800 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500" />

                <button type="submit"
                        class="w-full py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-semibold transition-all">
                    Cadastrar
                </button>
            </form>

            <p class="mt-4 text-center text-sm text-white">
                Já tem uma conta? <a href="{{ route('login') }}" class="underline hover:text-gray-300">Entrar</a>
            </p>
        </div>
    </div>
</x-guest-layout>
