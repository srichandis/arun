<?php

use App\Models\AppointmentBooking;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use Livewire\Volt\Component;

new #[Title('Appointments | Admin')] class extends Component
{
    #[Validate('required|string')]
    public string $search = '';

    #[Computed]
    public function bookings()
    {
        return AppointmentBooking::query()
            ->when($this->search !== '', function ($query): void {
                $term = '%'.$this->search.'%';

                $query->where(function ($q) use ($term): void {
                    $q->where('patient_name', 'like', $term)
                        ->orWhere('phone', 'like', $term)
                        ->orWhere('email', 'like', $term)
                        ->orWhere('condition', 'like', $term)
                        ->orWhere('hospital', 'like', $term);
                });
            })
            ->latest()
            ->paginate(15);
    }

    #[Computed]
    public function stats(): array
    {
        return [
            'total' => AppointmentBooking::count(),
            'today' => AppointmentBooking::whereDate('created_at', today())->count(),
            'week' => AppointmentBooking::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'manipal' => AppointmentBooking::where('hospital', 'like', '%Manipal%')->count(),
        ];
    }

    public function delete(AppointmentBooking $booking): void
    {
        $booking->delete();
    }
}; ?>

<x-admin.layout title="Appointments | Admin">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Page header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-bold font-display tracking-tight text-slate-900">Appointment Bookings</h1>
                <p class="text-sm text-slate-500 mt-0.5">Consultation requests submitted through the website.</p>
            </div>
            <input
                type="search"
                wire:model.live.debounce.300ms="search"
                placeholder="Search name, phone, condition..."
                class="w-full sm:w-72 px-3.5 py-2 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-rose-500 text-sm bg-white"
            />
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            @foreach ([
                ['label' => 'Total Bookings', 'value' => number_format($this->stats['total']), 'icon' => 'calendar'],
                ['label' => 'Today', 'value' => number_format($this->stats['today']), 'icon' => 'clock'],
                ['label' => 'This Week', 'value' => number_format($this->stats['week']), 'icon' => 'chart'],
                ['label' => 'Manipal (Primary)', 'value' => number_format($this->stats['manipal']), 'icon' => 'building'],
            ] as $stat)
                <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-xs">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ $stat['label'] }}</span>
                        <div class="w-8 h-8 rounded-lg bg-rose-50 border border-rose-100 flex items-center justify-center">
                            @if ($stat['icon'] === 'calendar')<x-lucide-calendar class="w-4 h-4 text-rose-700" />
                            @elseif ($stat['icon'] === 'clock')<x-lucide-clock class="w-4 h-4 text-rose-700" />
                            @elseif ($stat['icon'] === 'chart')<x-lucide-trending-up class="w-4 h-4 text-rose-700" />
                            @else <x-lucide-building-2 class="w-4 h-4 text-rose-700" />@endif
                        </div>
                    </div>
                    <div class="mt-2 text-2xl font-bold font-display text-slate-900">{{ $stat['value'] }}</div>
                </div>
            @endforeach
        </div>

        <!-- Table -->
        <div class="bg-white border border-slate-200 rounded-2xl shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Patient</th>
                            <th class="px-4 py-3 font-semibold">Contact</th>
                            <th class="px-4 py-3 font-semibold">Hospital</th>
                            <th class="px-4 py-3 font-semibold">Preferred</th>
                            <th class="px-4 py-3 font-semibold">Condition</th>
                            <th class="px-4 py-3 font-semibold">Submitted</th>
                            <th class="px-4 py-3 font-semibold text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100" wire:loading.class="opacity-50">
                        @forelse ($this->bookings as $booking)
                            <tr wire:key="booking-{{ $booking->id }}" class="hover:bg-slate-50/70 transition">
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-slate-900">{{ $booking->patient_name }}</div>
                                    @if (trim((string) $booking->notes) !== '')
                                        <div class="text-xs text-slate-500 mt-0.5 max-w-xs line-clamp-2" title="{{ $booking->notes }}">{{ $booking->notes }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    <div class="text-slate-700">{{ $booking->phone }}</div>
                                    @if (filled($booking->email))
                                        <div class="text-xs text-slate-500">{{ $booking->email }}</div>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-slate-700">{{ $booking->hospital }}</td>
                                <td class="px-4 py-3 text-slate-700">
                                    <div>{{ $booking->preferred_date !== '' && $booking->preferred_date !== null ? $booking->preferred_date : 'Earliest available' }}</div>
                                    <div class="text-xs text-slate-500">{{ $booking->preferred_time }}</div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex px-2 py-0.5 bg-rose-50 text-rose-700 border border-rose-200 rounded-full text-xs font-medium">{{ $booking->condition }}</span>
                                </td>
                                <td class="px-4 py-3 text-xs text-slate-500">{{ $booking->created_at?->format('d M Y, h:i A') }}</td>
                                <td class="px-4 py-3 text-right">
                                    <button
                                        type="button"
                                        wire:click="delete({{ $booking->id }})"
                                        wire:confirm="Delete this booking for {{ $booking->patient_name }}?"
                                        class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-semibold text-red-600 hover:text-white hover:bg-red-600 border border-red-200 hover:border-red-600 rounded-lg transition"
                                    >
                                        Delete
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-12 text-center text-slate-500">
                                    @if ($search !== '')
                                        No bookings match <span class="font-semibold">"{{ $search }}"</span>.
                                    @else
                                        No appointment bookings yet.
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($this->bookings->hasPages())
            <div class="mt-6">{{ $this->bookings->onEachSide(1)->links() }}</div>
        @endif
    </div>
</x-admin.layout>
