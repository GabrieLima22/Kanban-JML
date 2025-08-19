@if (session('status') === 'password-updated')
    <div class="mb-4 rounded-lg bg-green-50 text-green-700 text-sm px-4 py-3">
        Senha atualizada com sucesso.
    </div>
@endif

<form method="post" action="{{ route('password.update') }}" class="space-y-4">
    @csrf
    @method('put')

    <div>
        <label class="block text-sm font-medium mb-1" for="current_password">Senha atual</label>
        <input id="current_password" name="current_password" type="password" autocomplete="current-password"
               class="w-full rounded-lg border px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        @error('current_password')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium mb-1" for="password">Nova senha</label>
        <input id="password" name="password" type="password" autocomplete="new-password"
               class="w-full rounded-lg border px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        @error('password')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="block text-sm font-medium mb-1" for="password_confirmation">Confirmar nova senha</label>
        <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
               class="w-full rounded-lg border px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>

    <div class="pt-2">
        <button type="submit"
                class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
            Salvar
        </button>
    </div>
</form>
