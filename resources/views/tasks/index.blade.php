<x-app-layout title="مهامي">
    {{-- العنوان + الإحصائيات --}}
    <div class="flex items-end justify-between mb-6">
        <div>
            <h1 class="text-2xl font-extrabold">مهامي</h1>
            <p class="text-sm text-muted mt-1">
                @if ($tasks->isEmpty())
                    لسه مفيش مهام — ابدأ بإضافة واحدة.
                @else
                    {{ $pendingCount }} متبقية · {{ $doneCount }} مكتملة
                @endif
            </p>
        </div>
    </div>

    {{-- فورم إضافة مهمة --}}
    <form method="POST" action="{{ route('tasks.store') }}"
        class="flex gap-2 mb-6 bg-white rounded-xl border border-line p-2 shadow-sm">
        @csrf
        <input name="title" type="text" required autofocus
            value="{{ old('title') }}"
            placeholder="اكتب مهمة جديدة..."
            class="flex-1 bg-transparent px-3 py-2 text-sm outline-none placeholder:text-muted">
        <button type="submit"
            class="rounded-lg bg-brand-500 hover:bg-brand-600 text-white font-bold px-5 py-2 text-sm transition focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500">
            إضافة
        </button>
    </form>

    @error('title')
        <p class="text-danger text-sm mb-4 -mt-3">{{ $message }}</p>
    @enderror

    {{-- قائمة المهام --}}
    @if ($tasks->isEmpty())
        <div class="bg-white rounded-xl border border-dashed border-line p-10 text-center">
            <div class="text-4xl mb-3">📝</div>
            <p class="font-bold">قائمتك فاضية</p>
            <p class="text-sm text-muted mt-1">أضف أول مهمة من الخانة اللي فوق.</p>
        </div>
    @else
        <ul class="space-y-2">
            @foreach ($tasks as $task)
                <li class="bg-white rounded-xl border border-line px-3 py-3 flex items-center gap-3 group">
                    {{-- زر التعليم كمكتملة --}}
                    <form method="POST" action="{{ route('tasks.toggle', $task) }}" class="shrink-0">
                        @csrf
                        @method('PATCH')
                        <button type="submit" aria-label="تبديل حالة المهمة"
                            class="check-box {{ $task->is_done ? 'is-done bg-success border-success' : 'border-line hover:border-brand-500' }} h-6 w-6 rounded-md border-2 flex items-center justify-center focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500">
                            <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </button>
                    </form>

                    {{-- عرض العنوان --}}
                    <div data-view class="flex-1 min-w-0">
                        <span class="text-sm {{ $task->is_done ? 'task-done-text' : '' }} break-words">
                            {{ $task->title }}
                        </span>
                    </div>

                    {{-- وضع التعديل (مخفي افتراضياً) --}}
                    <form data-edit method="POST" action="{{ route('tasks.update', $task) }}"
                        class="hidden flex-1 flex gap-2">
                        @csrf
                        @method('PATCH')
                        <input data-edit-input name="title" type="text" value="{{ $task->title }}" required
                            class="flex-1 rounded-lg border border-line px-3 py-1.5 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                        <button type="submit"
                            class="rounded-lg bg-brand-500 hover:bg-brand-600 text-white text-xs font-bold px-3 transition">
                            حفظ
                        </button>
                    </form>

                    {{-- أزرار التحكم --}}
                    <div class="flex items-center gap-1 shrink-0">
                        {{-- زر تعديل --}}
                        <button type="button" aria-label="تعديل"
                            onclick="const li=this.closest('li'); li.querySelector('[data-view]').classList.add('hidden'); li.querySelector('[data-edit]').classList.remove('hidden'); li.querySelector('[data-edit-input]').focus();"
                            class="p-1.5 rounded-lg text-muted hover:text-brand-600 hover:bg-brand-50 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </button>

                        {{-- زر حذف --}}
                        <form method="POST" action="{{ route('tasks.destroy', $task) }}"
                            onsubmit="return confirm('متأكد إنك عايز تحذف المهمة دي؟')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" aria-label="حذف"
                                class="p-1.5 rounded-lg text-muted hover:text-danger hover:bg-red-50 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-danger">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
</x-app-layout>
