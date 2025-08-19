{{-- DEBUG PERFIL CUSTOM --}}
{{ view()->getFinder()->find('profile.edit') }}


@extends('layouts.kanban')
@section('title','Perfil')
@section('content')
<div class="mb-6">
  <h1 class="text-2xl font-semibold">Perfil</h1>
  <p class="text-sm text-gray-500">Atualize suas informações de conta e senha.</p>
</div>

<div class="grid gap-6 lg:grid-cols-3">
  <div class="lg:col-span-2 space-y-6">
    <section class="rounded-2xl bg-white shadow border">
      <div class="px-6 py-4 border-b"><h2 class="text-base font-semibold">Informações do perfil</h2></div>
      <div class="p-6">
        @if (session('status') === 'profile-updated')
          <div class="mb-4 rounded-lg bg-green-50 text-green-700 text-sm px-4 py-3">Perfil atualizado com sucesso.</div>
        @endif
        <form method="post" action="{{ route('profile.update') }}" class="space-y-4">
          @csrf @method('patch')
          <div>
            <label class="block text-sm font-medium mb-1" for="name">Nome</label>
            <input id="name" name="name" type="text" value="{{ old('name', auth()->user()->name) }}"
                   class="w-full rounded-lg border px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
          </div>
          <div>
            <label class="block text-sm font-medium mb-1" for="email">E-mail</label>
            <input id="email" name="email" type="email" value="{{ old('email', auth()->user()->email) }}"
                   class="w-full rounded-lg border px-3 py-2 bg-gray-50 text-gray-500" readonly>
            @error('email')<p class="mt-1 tex
