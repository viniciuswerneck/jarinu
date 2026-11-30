@csrf

@php($inputClass = 'mt-2 block w-full rounded-md border-slate-300 shadow-sm focus:border-brand-500 focus:ring-brand-500 sm:text-sm')

<div class="space-y-6">
    <div class="grid gap-6 sm:grid-cols-2">
        <div>
            <label for="name" class="block text-sm font-medium text-slate-700">Nome</label>
            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required maxlength="255" class="{{ $inputClass }}">
            @error('name')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="email" class="block text-sm font-medium text-slate-700">E-mail</label>
            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required maxlength="255" class="{{ $inputClass }}">
            @error('email')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>

    <div>
        <label for="role" class="block text-sm font-medium text-slate-700">Papel</label>
        <select id="role" name="role" class="{{ $inputClass }} sm:max-w-xs">
            <option value="user" @selected(old('role', $user->role?->value) === 'user')>Usuário</option>
            <option value="super_admin" @selected(old('role', $user->role?->value) === 'super_admin')>Administrador</option>
        </select>
        <p class="mt-2 text-xs text-slate-500">Administradores acessam este painel e recebem os avisos por e-mail.</p>
        @error('role')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>

    @if ($user->exists)
        <div class="flex items-start gap-3">
            <input type="hidden" name="verified" value="0">
            <input id="verified" name="verified" type="checkbox" value="1" @checked(old('verified', $user->hasVerifiedEmail())) class="mt-1 h-4 w-4 rounded border-slate-300 text-brand-700 focus:ring-brand-500">
            <div>
                <label for="verified" class="text-sm font-medium text-slate-700">E-mail confirmado</label>
                <p class="text-xs text-slate-500">Sem e-mail confirmado a pessoa não consegue publicar.</p>
            </div>
        </div>
    @endif

    <div class="grid gap-6 sm:grid-cols-2">
        <div>
            <label for="password" class="block text-sm font-medium text-slate-700">{{ $user->exists ? 'Nova senha' : 'Senha' }}</label>
            <input id="password" name="password" type="password" autocomplete="new-password" @required(! $user->exists) class="{{ $inputClass }}">
            @if ($user->exists)<p class="mt-2 text-xs text-slate-500">Deixe em branco para manter a senha atual.</p>@endif
            @error('password')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-slate-700">Confirme a senha</label>
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" @required(! $user->exists) class="{{ $inputClass }}">
        </div>
    </div>

    <div class="flex items-center gap-3 border-t border-slate-200 pt-6">
        <button type="submit" class="rounded-md bg-brand-700 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-brand-800">{{ $submitLabel }}</button>
        <a href="{{ route('admin.users.index') }}" class="text-sm font-semibold text-slate-600 hover:text-slate-900">Cancelar</a>
    </div>
</div>
