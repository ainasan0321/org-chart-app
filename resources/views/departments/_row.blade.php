<li class="flex items-center justify-between py-4 pr-5 text-base"
    style="padding-left: {{ 1.25 + $depth * 1.75 }}rem">
    <a href="{{ route('departments.show', $department) }}"
        class="text-blue-600 hover:underline">
        {{ $depth > 0 ? '└ ' : '' }}{{ $department->name }}
    </a>
    <span class="text-sm text-gray-500">{{ $department->current_histories_count }}人</span>
</li>

@foreach ($byParent->get($department->id, collect()) as $child)

@include('departments._row', [
'department' => $child,
'byParent' => $byParent,
'depth' => $depth + 1,
])

@endforeach