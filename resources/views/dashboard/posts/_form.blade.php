@csrf

<div>
    <x-input-label for="title" value="Título" />
    <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $post?->title)" required />
    <x-input-error :messages="$errors->get('title')" class="mt-2" />
</div>

<div>
    <x-input-label for="type" value="Tipo" />
    <select id="type" name="type" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
        @foreach (\App\Enums\BusinessPostType::cases() as $type)
            <option value="{{ $type->value }}" @selected(old('type', $post?->type?->value ?? \App\Enums\BusinessPostType::NEWS->value) === $type->value)>
                {{ $type->label() }}
            </option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('type')" class="mt-2" />
</div>

<div>
    <x-input-label for="body" value="Conteúdo" />
    <textarea id="body" name="body" rows="6" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>{{ old('body', $post?->body) }}</textarea>
    <x-input-error :messages="$errors->get('body')" class="mt-2" />
</div>

<div>
    <x-input-label for="status" value="Status" />
    <select id="status" name="status" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        @foreach (\App\Enums\BusinessPostStatus::cases() as $status)
            <option value="{{ $status->value }}" @selected(old('status', $post?->status?->value ?? \App\Enums\BusinessPostStatus::PUBLISHED->value) === $status->value)>
                {{ $status->label() }}
            </option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('status')" class="mt-2" />
</div>

<div class="flex items-center gap-4">
    <x-primary-button>{{ $submitLabel }}</x-primary-button>
    <a href="{{ route('dashboard.businesses.posts.index', $business) }}" class="text-sm text-gray-600 hover:text-gray-900">Cancelar</a>
</div>
