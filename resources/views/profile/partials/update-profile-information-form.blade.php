@if (session('status') === 'profile-updated')
    <div class="mb-4 rounded-lg bg-green-50 text-green-700 text-sm px-4 py-3">
        Perfil atualizado com sucesso.
    </div>
@endif

<form method="post" action="{{ route('profile.update') }}" class="space-y-4">
    @csrf
    @method('patch')

    {{-- Nome --}}
    <div>
        <label class="block text-sm font-medium mb-1" for="name">Nome</label>
        <input id="name" name="name" type="text" value="{{ old('name', auth()->user()->name) }}"
               class="w-full rounded-lg border px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        @error('name')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    {{-- E-mail (somente leitura aqui, igual sua tela atual) --}}
    <div>
        <label class="block text-sm font-medium mb-1" for="email">E-mail</label>
        <input id="email" name="email" type="email" value="{{ old('email', auth()->user()->email) }}"
               class="w-full rounded-lg border px-3 py-2 bg-gray-50 text-gray-500"
               readonly>
        @error('email')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="pt-2">
        <button type="submit"
                class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
            Salvar
        </button>
    </div>
</form>
