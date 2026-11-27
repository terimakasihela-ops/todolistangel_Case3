<div x-data="{ 
        openNotice: true, 
        confirmMassDelete: false, 
        confirmMassForceDelete: false,
        openDatePicker: false, 
        openTimePicker: false,
        tempDate: '{{ date('Y-m-d') }}', 
        tempHour: '12', 
        tempMinute: '00',
        
        // State Pilihan Tugas Aktif
        selectedIds: [],
        
        toggleItem(id) {
            let strId = String(id);
            let idx = this.selectedIds.indexOf(strId);
            if (idx > -1) {
                this.selectedIds.splice(idx, 1);
            } else {
                this.selectedIds.push(strId);
            }
            $wire.set('selectedTasks', this.selectedIds);
        },
        
        toggleAll(allTaskIds) {
            if (this.selectedIds.length === allTaskIds.length) {
                this.selectedIds = [];
            } else {
                this.selectedIds = allTaskIds.map(id => String(id));
            }
            $wire.set('selectedTasks', this.selectedIds);
        },

        // State Pilihan Sampah (Trashed)
        selectedTrashedIds: [],

        toggleTrashedItem(id) {
            let strId = String(id);
            let idx = this.selectedTrashedIds.indexOf(strId);
            if (idx > -1) {
                this.selectedTrashedIds.splice(idx, 1);
            } else {
                this.selectedTrashedIds.push(strId);
            }
            $wire.set('selectedTrashedTasks', this.selectedTrashedIds);
        },

        toggleAllTrashed(allTrashedIds) {
            if (this.selectedTrashedIds.length === allTrashedIds.length) {
                this.selectedTrashedIds = [];
            } else {
                this.selectedTrashedIds = allTrashedIds.map(id => String(id));
            }
            $wire.set('selectedTrashedTasks', this.selectedTrashedIds);
        }
    }">

    <!-- TABEL MENDEKATI DEADLINE (KHUSUS < 24 JAM) -->
    @if(count($upcomingDeadlines) > 0)
        <div class="mb-8 bg-amber-50/90 border-2 border-amber-200 p-4 sm:p-5 rounded-3xl shadow-sm">
            <h3 class="font-bold text-xs uppercase tracking-wider text-amber-600 mb-3 flex items-center gap-2">
                <i class="fa-solid fa-triangle-exclamation text-amber-500 animate-bounce"></i> Mendekati Deadline (&lt; 24 Jam)
            </h3>
            <ul class="space-y-2">
                @foreach($upcomingDeadlines as $dueTask)
                    <li class="flex items-center justify-between p-3 bg-white rounded-2xl border border-amber-200 shadow-sm">
                        <div class="flex items-center gap-3">
                            <span class="w-2.5 h-2.5 rounded-full bg-amber-500 animate-ping"></span>
                            <span class="font-bold text-slate-700 text-sm">{{ $dueTask->title }}</span>
                        </div>
                        <span class="text-xs bg-amber-100 text-amber-800 px-3 py-1 rounded-xl font-semibold">
                            <i class="fa-regular fa-clock mr-1"></i>{{ $dueTask->due_at->format('d M H:i') }}
                        </span>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- FORM TAMBAH TUGAS BARU (TANGGAL & JAM DIPISAH, DI-LOCK TANGGAL MASA LALU) -->
    <div class="mb-8 bg-sky-50/40 p-4 sm:p-5 rounded-3xl border border-sky-100">
        <h4 class="text-xs font-bold text-slate-500 mb-3 flex items-center gap-2">
            <i class="fa-solid fa-pen-to-square text-sky-500"></i> Tambah Tugas Baru
        </h4>
        <form wire:submit.prevent="addTask" class="flex flex-col sm:flex-row gap-2.5">
            <input type="text" wire:model="title" placeholder="Ketik tugas baru kamu..." class="flex-1 px-4 py-3 bg-white border border-sky-100 rounded-2xl focus:outline-none focus:ring-2 focus:ring-sky-300 text-sm text-slate-700">
            
            <!-- DROPDOWN TANGGAL -->
            <div class="relative">
                <button type="button" @click="openDatePicker = !openDatePicker; openTimePicker = false" class="w-full sm:w-auto px-3.5 py-3 bg-white border border-sky-100 rounded-2xl text-xs text-slate-600 flex items-center justify-center gap-2 hover:bg-sky-50 transition shadow-sm">
                    <i class="fa-regular fa-calendar-days text-sky-400"></i>
                    <span x-text="tempDate ? tempDate : 'Pilih Tanggal'"></span>
                </button>

                <div x-show="openDatePicker" @click.away="openDatePicker = false" x-transition class="absolute right-0 top-14 mt-1 bg-white p-3 rounded-2xl shadow-xl w-60 border border-sky-100 z-30" style="display: none;">
                    <p class="font-bold text-[11px] text-slate-600 mb-2 flex items-center gap-1.5">
                        <i class="fa-solid fa-calendar text-sky-400"></i> Pilih Tanggal
                    </p>
                    <input type="date" 
                           x-model="tempDate" 
                           min="{{ date('Y-m-d') }}" 
                           class="w-full px-2.5 py-1.5 bg-sky-50/50 border border-sky-200 rounded-xl text-xs mb-3 text-slate-700 focus:outline-none focus:ring-1 focus:ring-sky-300">
                    <div class="flex justify-end gap-1.5">
                        <button type="button" @click="openDatePicker = false" class="px-2.5 py-1 bg-slate-100 text-slate-600 rounded-lg text-[11px] font-medium">Batal</button>
                        <button type="button" @click="$wire.due_at = tempDate + 'T' + tempHour + ':' + tempMinute; openDatePicker = false" class="px-3.5 py-1 bg-sky-400 hover:bg-sky-500 text-white rounded-lg text-[11px] font-bold shadow-xs">Simpan</button>
                    </div>
                </div>
            </div>

            <!-- DROPDOWN JAM -->
            <div class="relative">
                <button type="button" @click="openTimePicker = !openTimePicker; openDatePicker = false" class="w-full sm:w-auto px-3.5 py-3 bg-white border border-sky-100 rounded-2xl text-xs text-slate-600 flex items-center justify-center gap-2 hover:bg-sky-50 transition shadow-sm">
                    <i class="fa-regular fa-clock text-sky-400"></i>
                    <span x-text="tempHour + ':' + tempMinute"></span>
                </button>

                <div x-show="openTimePicker" @click.away="openTimePicker = false" x-transition class="absolute right-0 top-14 mt-1 bg-white p-3 rounded-2xl shadow-xl w-52 border border-sky-100 z-30" style="display: none;">
                    <p class="font-bold text-[11px] text-slate-600 mb-2 flex items-center gap-1.5">
                        <i class="fa-regular fa-clock text-sky-400"></i> Pilih Jam &amp; Menit
                    </p>
                    <div class="flex items-center justify-center gap-2 mb-3 bg-sky-50/50 p-2 rounded-xl border border-sky-100">
                        <div class="flex flex-col items-center">
                            <span class="text-[8px] font-bold text-slate-400">JAM</span>
                            <select x-model="tempHour" class="px-2 py-1 bg-white border border-sky-200 rounded-lg text-xs font-bold text-slate-700 focus:outline-none">
                                @for($h = 0; $h < 24; $h++)
                                    <option value="{{ sprintf('%02d', $h) }}">{{ sprintf('%02d', $h) }}</option>
                                @endfor
                            </select>
                        </div>
                        <span class="text-xs font-bold text-slate-400 mt-2">:</span>
                        <div class="flex flex-col items-center">
                            <span class="text-[8px] font-bold text-slate-400">MENIT</span>
                            <select x-model="tempMinute" class="px-2 py-1 bg-white border border-sky-200 rounded-lg text-xs font-bold text-slate-700 focus:outline-none">
                                @for($m = 0; $m < 60; $m += 5)
                                    <option value="{{ sprintf('%02d', $m) }}">{{ sprintf('%02d', $m) }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    <div class="flex justify-end gap-1.5">
                        <button type="button" @click="openTimePicker = false" class="px-2.5 py-1 bg-slate-100 text-slate-600 rounded-lg text-[11px] font-medium">Batal</button>
                        <button type="button" @click="$wire.due_at = tempDate + 'T' + tempHour + ':' + tempMinute; openTimePicker = false" class="px-3.5 py-1 bg-sky-400 hover:bg-sky-500 text-white rounded-lg text-[11px] font-bold shadow-xs">Simpan</button>
                    </div>
                </div>
            </div>

            <button type="submit" class="bg-sky-400 hover:bg-sky-500 active:scale-95 text-white px-6 py-3 rounded-2xl font-bold text-sm shadow-md shadow-sky-200 transition duration-150 flex items-center justify-center gap-2 flex-shrink-0">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah</span>
            </button>
        </form>
    </div>

    <!-- KALENDER SCHEDULE UTUH -->
    <div class="mb-8 bg-sky-50/30 p-4 sm:p-5 rounded-3xl border border-sky-100">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-extrabold text-sm text-slate-700 uppercase tracking-wide flex items-center gap-2">
                <i class="fa-solid fa-calendar-days text-sky-500"></i> {{ $monthName }}
            </h3>
            <div class="flex gap-1">
                <button type="button" wire:click="prevMonth" class="p-2 bg-white border border-sky-100 hover:bg-sky-100 text-slate-600 rounded-xl text-xs font-bold shadow-sm">
                    <i class="fa-solid fa-chevron-left"></i>
                </button>
                <button type="button" wire:click="nextMonth" class="p-2 bg-white border border-sky-100 hover:bg-sky-100 text-slate-600 rounded-xl text-xs font-bold shadow-sm">
                    <i class="fa-solid fa-chevron-right"></i>
                </button>
            </div>
        </div>
        
        <div class="grid grid-cols-7 text-center font-bold text-[11px] text-slate-400 mb-2">
            <span>Min</span><span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span>
        </div>

        <div class="grid grid-cols-7 gap-1.5 text-center">
            @for($i = 0; $i < $startingDayOfWeek; $i++)
                <div class="p-2"></div>
            @endfor

            @for($day = 1; $day <= $daysInMonth; $day++)
                @php
                    $dateStr = sprintf('%04d-%02d-%02d', $currentYear, $currentMonth, $day);
                    $isSelected = $selectedDate === $dateStr;
                    $isToday = $dateStr === date('Y-m-d');
                    $hasTask = in_array($dateStr, $datesWithTasks);
                @endphp
                <button type="button" wire:click="selectDate('{{ $dateStr }}')" 
                        class="relative p-2.5 rounded-2xl text-xs font-bold transition duration-150 flex flex-col items-center justify-center border {{ $isSelected ? 'bg-sky-400 text-white border-sky-400 shadow-md scale-105' : ($isToday ? 'bg-sky-100 text-sky-700 border-sky-200' : 'bg-white text-slate-600 border-sky-50 hover:bg-sky-50') }}">
                    <span>{{ $day }}</span>
                    @if($hasTask)
                        <span class="w-1.5 h-1.5 rounded-full mt-1 {{ $isSelected ? 'bg-white' : 'bg-sky-500' }}"></span>
                    @endif
                </button>
            @endfor
        </div>

        <div class="mt-5 pt-4 border-t border-sky-100/80">
            <h4 class="font-bold text-xs text-slate-600 mb-3 flex items-center gap-1.5">
                <i class="fa-solid fa-clock-rotate-left text-sky-400"></i> Schedule Tanggal: 
                <span class="text-sky-600 font-extrabold">{{ \Carbon\Carbon::parse($selectedDate)->translatedFormat('d F Y') }}</span>
            </h4>
            <ul class="space-y-2">
                @forelse($tasksBySelectedDate as $sTask)
                    <li class="p-3 bg-white rounded-2xl border border-sky-100 flex justify-between items-center text-xs shadow-sm">
                        <span class="font-semibold text-slate-700">{{ $sTask->title }}</span>
                        <span class="text-slate-500 bg-sky-50 px-2.5 py-1 rounded-lg border border-sky-100">
                            <i class="fa-regular fa-clock mr-1 text-sky-400"></i> Jam: {{ $sTask->due_at->format('H:i') }}
                        </span>
                    </li>
                @empty
                    <li class="text-center py-4 bg-white/60 border border-dashed border-sky-100 rounded-2xl text-slate-400 text-xs">
                        Tidak ada kegiatan pada tanggal ini.
                    </li>
                @endforelse
            </ul>
        </div>
    </div>

    <!-- REKAPAN SEMUA TUGAS AKTIF -->
    <div class="mb-8 border-t border-sky-100 pt-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
            <h3 class="font-bold text-xs uppercase tracking-wider text-slate-400 flex items-center gap-2">
                <i class="fa-solid fa-list-check text-sky-400"></i> Rekapan Semua Tugas Aktif
            </h3>

            @if(count($allTasks) > 0)
                <div class="flex items-center gap-3 bg-sky-50/60 p-2 rounded-2xl border border-sky-100">
                    <label class="flex items-center gap-2 text-xs text-slate-600 cursor-pointer font-semibold select-none px-1">
                        <input type="checkbox" 
                               @click="toggleAll([{{ implode(',', $allTasks->pluck('id')->toArray()) }}])"
                               :checked="selectedIds.length === {{ count($allTasks) }}"
                               class="w-4 h-4 rounded text-sky-400 focus:ring-sky-300 accent-sky-400">
                        <span>Pilih Semua</span>
                    </label>

                    <div x-show="selectedIds.length > 0">
                        <template x-if="!confirmMassDelete">
                            <button type="button" @click="confirmMassDelete = true" class="px-3 py-1 bg-rose-500 hover:bg-rose-600 text-white rounded-xl text-xs font-bold transition shadow-sm">
                                Hapus Terpilih (<span x-text="selectedIds.length"></span>)
                            </button>
                        </template>

                        <template x-if="confirmMassDelete">
                            <div class="flex items-center gap-1">
                                <button type="button" wire:click="deleteSelectedTasks" @click="selectedIds = []; confirmMassDelete = false" class="px-3 py-1 bg-rose-600 text-white rounded-xl text-xs font-bold shadow-sm">
                                    Hapus
                                </button>
                                <button type="button" @click="confirmMassDelete = false" class="px-2.5 py-1 bg-slate-200 text-slate-600 rounded-xl text-xs font-medium">
                                    Batal
                                </button>
                            </div>
                        </template>
                    </div>
                </div>
            @endif
        </div>
        
        <ul class="space-y-3">
            @forelse($allTasks as $task)
                <li @click="toggleItem('{{ $task->id }}')"
                    :class="selectedIds.includes('{{ $task->id }}') ? 'bg-sky-100/90 border-sky-400 ring-2 ring-sky-300 shadow-sm' : 'bg-sky-50/40 hover:bg-sky-50 border-sky-100'"
                    class="flex items-center justify-between p-3.5 sm:p-4 rounded-2xl border transition duration-200 gap-2 cursor-pointer select-none"
                    x-data="{ confirmDelete: false }">

                    @if($editingTaskId === $task->id)
                        <div class="flex flex-col sm:flex-row flex-1 gap-2 w-full" @click.stop>
                            <input type="text" wire:model="editingTitle" class="w-full px-3 py-2 bg-white border border-sky-300 rounded-xl text-sm focus:outline-none">
                            <input type="datetime-local" wire:model="editingDueAt" class="px-3 py-2 bg-white border border-sky-300 rounded-xl text-xs">
                            <button type="button" wire:click="updateTask" class="bg-emerald-400 hover:bg-emerald-500 text-white px-4 py-2 rounded-xl text-xs font-bold">
                                Simpan
                            </button>
                        </div>
                    @else
                        <!-- AREA UTAMA TUGAS -->
                        <div class="flex items-center gap-3 min-w-0 flex-1">
                            <input type="checkbox" wire:click.stop="toggleTask({{ $task->id }})" {{ $task->is_completed ? 'checked' : '' }} class="w-5 h-5 rounded-lg text-sky-400 focus:ring-sky-300 accent-sky-400 cursor-pointer flex-shrink-0">
                            
                            <div>
                                <span class="{{ $task->is_completed ? 'line-through text-slate-300' : 'text-slate-700 font-semibold' }} text-sm block">
                                    {{ $task->title }}
                                </span>
                                @if($task->due_at)
                                    <span class="text-[10px] text-sky-600 bg-sky-100 px-2 py-0.5 rounded-md font-medium inline-block mt-0.5">
                                        Deadline: {{ $task->due_at->format('d M Y, H:i') }}
                                    </span>
                                @endif
                            </div>
                        </div>
                        
                        <div class="flex items-center gap-1 sm:gap-2 flex-shrink-0" @click.stop>
                            <button type="button" wire:click="editTask({{ $task->id }})" class="p-2 text-slate-400 hover:text-sky-500">
                                <i class="fa-solid fa-pen text-xs"></i>
                            </button>

                            <template x-if="!confirmDelete">
                                <button type="button" @click="confirmDelete = true" class="p-2 text-slate-400 hover:text-rose-500">
                                    <i class="fa-solid fa-trash-can text-xs"></i>
                                </button>
                            </template>

                            <template x-if="confirmDelete">
                                <div class="flex items-center gap-1.5">
                                    <button type="button" wire:click="deleteTask({{ $task->id }})" class="px-3 py-1 bg-rose-500 hover:bg-rose-600 text-white rounded-lg text-xs font-bold shadow-sm transition duration-150">
                                        Hapus
                                    </button>
                                    <button type="button" @click="confirmDelete = false" class="px-2.5 py-1 bg-slate-200 hover:bg-slate-300 text-slate-600 rounded-lg text-xs font-medium transition duration-150">
                                        Batal
                                    </button>
                                </div>
                            </template>
                        </div>
                    @endif
                </li>
            @empty
                <li class="text-center py-8 bg-sky-50/20 border-2 border-dashed border-sky-100 rounded-2xl text-slate-400 text-xs font-medium">
                    Belum ada tugas. ✨
                </li>
            @endforelse
        </ul>
    </div>

    <!-- SAMPAH (SOFT DELETE) DENGAN PILIH SEMUA & HAPUS PERMANEN -->
    @if(count($trashedTasks) > 0)
        <div class="border-t border-sky-100 pt-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                <h3 class="font-bold text-xs uppercase tracking-wider text-rose-400 flex items-center gap-2">
                    <i class="fa-solid fa-trash text-rose-400"></i> Sampah (Terhapus)
                </h3>

                <!-- PILIH SEMUA SAMPAH & HAPUS PERMANEN -->
                <div class="flex items-center gap-3 bg-rose-50/60 p-2 rounded-2xl border border-rose-100">
                    <label class="flex items-center gap-2 text-xs text-rose-600 cursor-pointer font-semibold select-none px-1">
                        <input type="checkbox" 
                               @click="toggleAllTrashed([{{ implode(',', $trashedTasks->pluck('id')->toArray()) }}])"
                               :checked="selectedTrashedIds.length === {{ count($trashedTasks) }}"
                               class="w-4 h-4 rounded text-rose-500 focus:ring-rose-300 accent-rose-500">
                        <span>Pilih Semua Sampah</span>
                    </label>

                    <div x-show="selectedTrashedIds.length > 0">
                        <template x-if="!confirmMassForceDelete">
                            <button type="button" @click="confirmMassForceDelete = true" class="px-3 py-1 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold transition shadow-sm">
                                Hapus Permanen (<span x-text="selectedTrashedIds.length"></span>)
                            </button>
                        </template>

                        <template x-if="confirmMassForceDelete">
                            <div class="flex items-center gap-1">
                                <button type="button" wire:click="forceDeleteSelectedTasks" @click="selectedTrashedIds = []; confirmMassForceDelete = false" class="px-3 py-1 bg-rose-700 text-white rounded-xl text-xs font-bold shadow-sm">
                                    Hapus
                                </button>
                                <button type="button" @click="confirmMassForceDelete = false" class="px-2.5 py-1 bg-slate-200 text-slate-600 rounded-xl text-xs font-medium">
                                    Batal
                                </button>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            <ul class="space-y-2.5">
                @foreach($trashedTasks as $trashed)
                    @php $isTrashedSelected = in_array((string)$trashed->id, $selectedTrashedTasks ?? []); @endphp
                    <li @click="toggleTrashedItem('{{ $trashed->id }}')"
                        :class="selectedTrashedIds.includes('{{ $trashed->id }}') ? 'bg-rose-100/90 border-rose-400 ring-2 ring-rose-300 shadow-sm' : 'bg-rose-50/30 hover:bg-rose-50/60 border-rose-100/60'"
                        class="flex items-center justify-between p-3.5 sm:p-4 rounded-2xl border transition duration-200 gap-2 cursor-pointer select-none"
                        x-data="{ confirmForceDelete: false }">
                        
                        <span class="text-slate-500 line-through text-xs font-medium truncate min-w-0 flex-1">{{ $trashed->title }}</span>
                        
                        <div class="flex items-center gap-2 flex-shrink-0" @click.stop>
                            <!-- Tombol Pulihkan -->
                            <button type="button" wire:click="restoreTask({{ $trashed->id }})" class="text-xs bg-white hover:bg-sky-400 hover:text-white border border-sky-200 text-sky-500 px-3 py-1.5 rounded-xl font-bold shadow-sm flex items-center gap-1 transition">
                                <i class="fa-solid fa-rotate-left"></i> Pulihkan
                            </button>

                            <!-- Tombol Hapus Permanen Per-Item -->
                            <template x-if="!confirmForceDelete">
                                <button type="button" @click="confirmForceDelete = true" class="p-2 text-rose-400 hover:text-rose-600" title="Hapus Permanen">
                                    <i class="fa-solid fa-xmark text-sm font-bold"></i>
                                </button>
                            </template>

                            <template x-if="confirmForceDelete">
                                <div class="flex items-center gap-1.5">
                                    <button type="button" wire:click="forceDeleteTask({{ $trashed->id }})" class="px-3 py-1 bg-rose-600 hover:bg-rose-700 text-white rounded-xl text-xs font-bold shadow-sm transition duration-150">
                                        Hapus
                                    </button>
                                    <button type="button" @click="confirmForceDelete = false" class="px-2.5 py-1 bg-slate-200 hover:bg-slate-300 text-slate-600 rounded-xl text-xs font-medium transition duration-150">
                                        Batal
                                    </button>
                                </div>
                            </template>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
</div>