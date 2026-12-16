<?php

use App\Models\AppointmentBooking;
use Livewire\Attributes\On;
use Livewire\Attributes\Validate;
use Livewire\Volt\Component;

new class extends Component
{
    private const MANIPAL_APPOINTMENT_URL = 'https://www.manipalhospitals.com/electronicscity/doctors/dr-a-arun-kumar-vascular-and-endovascular-surgeon/';

    #[Validate('required|string|max:255')]
    public string $patientName = '';

    #[Validate('required|string|max:50')]
    public string $phone = '';

    #[Validate('nullable|email|max:255')]
    public string $email = '';

    #[Validate('required|string')]
    public string $hospital = 'Manipal Hospital, Electronics City';

    #[Validate('nullable|string|max:100')]
    public string $preferredDate = '';

    #[Validate('required|string')]
    public string $preferredTime = '09:30 AM - Morning Slot';

    #[Validate('required|string')]
    public string $condition = 'Varicose Veins';

    #[Validate('nullable|string')]
    public string $notes = '';

    #[On('open-appointment')]
    public function open(?string $conditionTitle = null): void
    {
        $this->resetValidation();

        if ($conditionTitle !== null && $conditionTitle !== '') {
            $this->condition = $conditionTitle;
        }

        $this->dispatch('open-appointment-modal');
    }

    public function close(): void
    {
        $this->resetValidation();
        $this->reset(['patientName', 'phone', 'email', 'preferredDate', 'notes']);
        $this->hospital = 'Manipal Hospital, Electronics City';
        $this->preferredTime = '09:30 AM - Morning Slot';
        $this->condition = 'Varicose Veins';
    }

    public function save(): void
    {
        $validated = $this->validate();

        AppointmentBooking::create([
            'patient_name' => $validated['patientName'],
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? '',
            'hospital' => $validated['hospital'],
            'preferred_date' => $validated['preferredDate'] ?? '',
            'preferred_time' => $validated['preferredTime'],
            'condition' => $validated['condition'],
            'notes' => $validated['notes'] ?? null,
        ]);

        $this->redirect(self::MANIPAL_APPOINTMENT_URL);
    }

    public function with(): array
    {
        return [
            'hospitals' => [
                [
                    'name' => 'Manipal Hospital, Electronics City',
                    'address' => 'Survey No. 45/1, Halathanehalli, Hosur Rd, Electronics City Phase 1, Bengaluru, Karnataka 560100',
                    'timing' => 'Mon – Sat: 9:00 AM – 4:00 PM',
                    'isPrimary' => true,
                ],
            ],
            'timeSlots' => [
                '09:30 AM - Morning Slot',
                '11:30 AM - Midday Slot',
                '02:30 PM - Afternoon Slot',
                '05:30 PM - Evening Slot',
            ],
            'extraConditions' => [
                'General Vascular Checkup',
                'Second Surgical Opinion',
                'Diabetic Foot / Non-healing Wound',
                'Deep Vein Thrombosis (DVT)',
            ],
        ];
    }
}; ?>

<div
    x-data="{ open: false }"
    @open-appointment-modal.window="open = true"
    @keydown.escape.window="open = false"
    class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm animate-fadeIn"
    x-show="open"
    x-cloak
>
    <div class="relative w-full max-w-xl bg-white rounded-2xl shadow-2xl overflow-hidden border border-slate-200" @click.outside="open = false">
        <div class="bg-gradient-to-r from-slate-900 via-[#0D2238] to-[#1a3857] text-white p-6 relative">
            <button
                type="button"
                wire:click="close"
                @click="open = false"
                class="absolute top-5 right-5 text-slate-300 hover:text-white p-1.5 rounded-full hover:bg-white/10 transition"
                aria-label="Close modal"
            >
                <x-lucide-x class="w-5 h-5" />
            </button>
            <div class="flex items-center gap-2 text-rose-400 text-xs font-semibold uppercase tracking-wider mb-1">
                <x-lucide-calendar class="w-4 h-4" />
                <span>Consultation Booking</span>
            </div>
            <h2 class="text-2xl font-bold font-display tracking-tight text-white">
                Schedule an Appointment
            </h2>
            <p class="text-slate-300 text-sm mt-1">
                Expert evaluation with Dr. Arun Kumar A at leading vascular surgical suites.
            </p>
        </div>

        <div class="p-6 max-h-[80vh] overflow-y-auto">
            <form wire:submit="save" class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">
                        Select Hospital Location
                    </label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        @foreach ($hospitals as $loc)
                            <div
                                wire:key="hospital-{{ $loop->index }}"
                                @click="$wire.set('hospital', '{{ $loc['name'] }}')"
                                class="cursor-pointer rounded-xl p-3 border text-left transition-all {{ $hospital === $loc['name'] ? 'border-rose-600 bg-rose-50/50 shadow-sm' : 'border-slate-200 hover:border-slate-300 bg-white' }}"
                            >
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-bold {{ $hospital === $loc['name'] ? 'text-rose-900' : 'text-slate-800' }}">
                                        {{ explode(',', $loc['name'])[0] }}
                                    </span>
                                    @if ($loc['isPrimary'])
                                        <span class="text-[10px] bg-rose-100 text-rose-700 px-1.5 py-0.5 rounded font-medium">Primary</span>
                                    @endif
                                </div>
                                <p class="text-xs text-slate-500 mt-1 line-clamp-1">{{ $loc['address'] }}</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">{{ $loc['timing'] }}</p>
                            </div>
                        @endforeach
                    </div>
                    @error('hospital') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Patient Full Name *</label>
                        <input
                            type="text"
                            wire:model="patientName"
                            placeholder="e.g. Ramesh Chandra"
                            class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-rose-500 text-sm"
                        />
                        @error('patientName') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Phone Number *</label>
                        <input
                            type="tel"
                            wire:model="phone"
                            placeholder="+91 98765 43210"
                            class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-rose-500 text-sm"
                        />
                        @error('phone') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Email Address</label>
                        <input
                            type="email"
                            wire:model="email"
                            placeholder="name@example.com"
                            class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-rose-500 text-sm"
                        />
                        @error('email') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Primary Concern / Condition</label>
                        <select wire:model="condition" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-rose-500 text-sm bg-white">
                            @foreach (array_merge($extraConditions, ['Varicose Veins', 'Peripheral Arterial Disease', 'Aneurysms', 'Venous & Lymphatic Disorders']) as $c)
                                <option value="{{ $c }}">{{ $c }}</option>
                            @endforeach
                        </select>
                        @error('condition') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Preferred Date</label>
                        <input
                            type="date"
                            wire:model="preferredDate"
                            min="{{ now()->toDateString() }}"
                            class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-rose-500 text-sm"
                        />
                        @error('preferredDate') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Preferred Time Slot</label>
                        <select wire:model="preferredTime" class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-rose-500 text-sm bg-white">
                            @foreach ($timeSlots as $slot)
                                <option value="{{ $slot }}">{{ $slot }}</option>
                            @endforeach
                        </select>
                        @error('preferredTime') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Brief Medical History or Symptoms (Optional)</label>
                    <textarea
                        wire:model="notes"
                        rows="2"
                        placeholder="e.g. Swelling in right leg for 6 months, pain after walking 200 meters..."
                        class="w-full px-3.5 py-2 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-rose-500 text-sm"
                    ></textarea>
                    @error('notes') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="pt-2 flex items-center justify-between border-t border-slate-200">
                    <span class="text-xs text-slate-500">
                        Direct Clinic Hotline: <span class="font-semibold text-slate-700">+91 80 1234 5678</span>
                    </span>
                    <button
                        type="submit"
                        wire:loading.attr="disabled"
                        wire:target="save"
                        class="px-6 py-2.5 disabled:opacity-50 bg-rose-700 hover:bg-rose-800 text-white rounded-lg font-semibold text-sm transition shadow-md flex items-center gap-2"
                    >
                        <x-lucide-calendar class="w-4 h-4" />
                        <span>Request Appointment</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
