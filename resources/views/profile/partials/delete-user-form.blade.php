<div class="space-y-3">
    <p class="text-sm text-gray-600">
        Ao excluir sua conta, todos os seus dados poderão ser removidos permanentemente.
        Essa ação não pode ser desfeita.
    </p>

    <form method="post" action="{{ route('profile.destroy') }}" onsubmit="return confirm('Deseja excluir sua conta?');">
        @csrf
        @method('delete')

        <button type="submit"
                class="inline-flex items-center rounded-lg bg-red-600 px-4 py-2 text-white hover:bg-red-700">
            Excluir conta
        </button>
    </form>
</div>
