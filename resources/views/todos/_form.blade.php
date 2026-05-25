@php
    $todo = $todo ?? null;
@endphp

<div>
    <x-input-label for="task" value="Judul Tugas" />
    <x-text-input id="task" name="task" type="text" class="mt-1 block w-full"
        :value="old('task', $todo?->task)" required autofocus />
    <x-input-error class="mt-2" :messages="$errors->get('task')" />
</div>

<div class="mt-4">
    <x-input-label for="description" value="Deskripsi (opsional)" />
    <textarea id="description" name="description" rows="3"
        class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('description', $todo?->description) }}</textarea>
    <x-input-error class="mt-2" :messages="$errors->get('description')" />
</div>

<div class="mt-4">
    <x-input-label for="priority" value="Prioritas" />
    <select id="priority" name="priority"
        class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
        <option value="low" @selected(old('priority', $todo?->priority ?? 'medium') === 'low')>Rendah</option>
        <option value="medium" @selected(old('priority', $todo?->priority ?? 'medium') === 'medium')>Sedang</option>
        <option value="high" @selected(old('priority', $todo?->priority ?? 'medium') === 'high')>Tinggi</option>
    </select>
    <x-input-error class="mt-2" :messages="$errors->get('priority')" />
</div>

<div class="mt-4">
    <x-input-label for="due_date" value="Deadline (opsional)" />
    <x-text-input id="due_date" name="due_date" type="date" class="mt-1 block w-full"
        :value="old('due_date', $todo?->due_date?->format('Y-m-d'))" />
    <x-input-error class="mt-2" :messages="$errors->get('due_date')" />
</div>
