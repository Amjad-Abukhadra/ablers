@extends('layouts.admin')
@section('title', 'Manage Events')
@section('page_title', 'Events')

@section('content')
    <div>
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">All Events</h2>
                <p class="text-sm text-gray-500 mt-1">Manage and organize your upcoming and past events. You have
                    {{ $events->total() }} total events.
                </p>
            </div>
            <a href="{{ route('admin.events.create') }}"
                class="inline-flex items-center justify-center px-5 py-2.5 bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold rounded-xl transition-all shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6">
                    </path>
                </svg>
                Add New Event
            </a>
        </div>

        @if($events->isEmpty())
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-16 text-center">
                <div class="w-20 h-20 bg-brand-50 text-brand-400 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-2">No events scheduled</h3>
                <p class="text-gray-500 text-sm mb-6 max-w-md mx-auto">Get started by creating your first event. It will appear
                    here and on the customer-facing events page.</p>
                <a href="{{ route('admin.events.create') }}"
                    class="inline-flex items-center px-4 py-2 bg-brand-50 text-brand-700 font-semibold rounded-lg hover:bg-brand-100 transition text-sm">
                    Create Event
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 w-full">
                @foreach($events as $event)
                    <div
                        class="bg-white rounded-2xl shadow-sm hover:shadow-md transition-shadow border border-gray-100 overflow-hidden flex flex-col">
                        <div class="relative h-48 bg-gray-100 flex-shrink-0 ">
                            @if($event->image)
                                <img src="{{ asset('storage/' . $event->image) }}" class="w-full h-full object-contain">
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center text-gray-400">
                                    <svg class="w-5 h-5 mb-1 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 20 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                    <span class="text-xs font-semibold uppercase tracking-wider">No Image</span>
                                </div>
                            @endif
                        </div>

                        <div class="p-5 flex-1 flex flex-col">
                            <div class="flex items-start justify-between mb-3">
                                <h3 class="text-lg font-bold text-gray-900 leading-tight">{{ $event->name }}</h3>
                                <div
                                    class="bg-brand-50 text-brand-700 text-xs font-bold px-2 py-1 rounded border border-brand-100 whitespace-nowrap ml-3">
                                    {{ \Carbon\Carbon::parse($event->date)->format('M d') }}
                                </div>
                            </div>

                            <div class="space-y-2 mt-auto pt-4 border-t border-gray-50">
                                <div class="flex items-center text-sm text-gray-600">
                                    <svg class="w-4 h-4 mr-2 text-gray-400 shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                        </path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    <span class="truncate">{{ $event->place }}</span>
                                </div>
                                <div class="flex items-center text-sm text-gray-600">
                                    <svg class="w-4 h-4 mr-2 text-gray-400 shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                    <span>{{ \Carbon\Carbon::parse($event->date)->format('F j, Y') }}</span>
                                </div>
                                <div class="flex items-center text-sm text-gray-600">
                                    <svg class="w-4 h-4 mr-2 text-gray-400 shrink-0" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span>{{ \Carbon\Carbon::parse($event->time)->format('g:i A') }}</span>
                                </div>
                            </div>

                            <div class="mt-4 pt-4 border-t border-gray-100 flex gap-2">
                                <button type="button"
                                    class="flex-1 flex items-center justify-center gap-1.5 px-3 py-2 text-xs font-semibold bg-indigo-50 text-indigo-700 rounded-lg hover:bg-indigo-100 transition"
                                    data-modal="editEventModal" data-event-id="{{ $event->id }}"
                                    data-event-name="{{ $event->name }}" data-event-place="{{ $event->place }}"
                                    data-event-date="{{ $event->date }}" data-event-time="{{ $event->time }}"
                                    data-event-image="{{ $event->image ? asset('storage/' . $event->image) : '' }}">
                                    <i class="text-xl">Edit</i>
                                </button>
                                <button type="button"
                                    class="flex-1 flex items-center justify-center gap-1.5 px-3 py-2 text-xs font-semibold bg-red-50 text-red-700 rounded-lg hover:bg-red-100 transition"
                                    data-modal="deleteEventModal" data-event-id="{{ $event->id }}"
                                    data-event-name="{{ $event->name }}">
                                    <i class="text-xl">Delete</i>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">{{ $events->links() }}</div>
        @endif

        {{-- =========================================================== --}}
        {{-- EDIT MODAL --}}
        {{-- =========================================================== --}}
        {{-- Wrapper: hidden by default; JS removes 'hidden' then transitions --}}
        <div id="editEventModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog"
            aria-modal="true">

            {{-- Backdrop --}}
            <div id="editBackdrop"
                class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm opacity-0 transition-opacity duration-300 ease-out"
                data-close-modal></div>

            {{-- Panel --}}
            <div id="editPanel"
                class="relative z-10 w-full max-w-lg opacity-0 translate-y-6 scale-95 transition-all duration-300 ease-out">
                <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">

                    {{-- Header --}}
                    <div class="flex items-center justify-between px-6 py-5 border-b border-gray-100">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 bg-indigo-100 text-indigo-600 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                    </path>
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900">Edit Event</h3>
                        </div>
                        <button type="button" data-close-modal
                            class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    {{-- Form body --}}
                    <form id="edit-event-form" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="px-6 py-5 space-y-4">
                            <div>
                                <label
                                    class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Event
                                    Name</label>
                                <input type="text" name="name" id="edit-event-name" required
                                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 outline-none transition bg-gray-50 focus:bg-white"
                                    placeholder="e.g. Summer Art Workshop">
                            </div>
                            <div>
                                <label
                                    class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Venue
                                    / Place</label>
                                <input type="text" name="place" id="edit-event-place" required
                                    class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 outline-none transition bg-gray-50 focus:bg-white"
                                    placeholder="e.g. City Art Center">
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label
                                        class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Date</label>
                                    <input type="date" name="date" id="edit-event-date" required
                                        class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 outline-none transition bg-gray-50 focus:bg-white">
                                </div>
                                <div>
                                    <label
                                        class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Time</label>
                                    <input type="time" name="time" id="edit-event-time" required
                                        class="w-full border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 outline-none transition bg-gray-50 focus:bg-white">
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">
                                    Event Image
                                </label>

                                {{-- Current / new image preview --}}
                                <div id="edit-preview-wrapper" class="mb-3 relative hidden">
                                    <img id="edit-image-preview" src="#" alt="Event Image"
                                        class="w-full h-48 object-contain rounded-xl border border-gray-200 bg-gray-50">
                                    <button type="button" id="edit-remove-preview"
                                        class="absolute top-2 right-2 w-7 h-7 flex items-center justify-center bg-white border border-gray-200 rounded-full shadow text-gray-500 hover:text-red-500 hover:border-red-300 transition"
                                        title="Remove image">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    </button>
                                </div>

                                {{-- Upload zone (shown when no image / after removal) --}}
                                <label for="edit-image-upload" id="edit-upload-zone"
                                    class="flex flex-col items-center justify-center gap-2 w-full px-4 py-6 border-2 border-dashed border-gray-300 rounded-xl bg-gray-50 hover:bg-indigo-50 hover:border-indigo-300 transition cursor-pointer">
                                    <svg class="w-7 h-7 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <span id="edit-file-label" class="text-sm font-medium text-gray-500">Click to upload a
                                        new image</span>
                                    <span class="text-xs text-gray-400">Leave empty to keep current</span>
                                    <input id="edit-image-upload" name="image" type="file" class="sr-only" accept="image/*">
                                </label>

                                {{-- Hidden flag: tells backend to remove the image --}}
                                <input type="hidden" name="remove_image" id="edit-remove-image-flag" value="0">
                            </div>
                        </div>

                        {{-- Footer --}}
                        <div class="flex items-center justify-end gap-3 px-6 py-4 bg-gray-50 border-t border-gray-100">
                            <button type="button" data-close-modal
                                class="px-5 py-2.5 text-sm font-semibold text-gray-600 bg-white border border-gray-200 rounded-xl hover:bg-gray-100 transition">
                                Cancel
                            </button>
                            <button type="submit"
                                class="px-5 py-2.5 text-sm font-semibold text-black bg-indigo-600 rounded-xl hover:bg-indigo-700 transition shadow-sm">
                                Save Changes
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- =========================================================== --}}
        {{-- DELETE MODAL --}}
        {{-- =========================================================== --}}
        <div id="deleteEventModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog"
            aria-modal="true">

            {{-- Backdrop --}}
            <div id="deleteBackdrop"
                class="absolute inset-0 bg-gray-900/60 backdrop-blur-sm opacity-0 transition-opacity duration-300 ease-out"
                data-close-modal></div>

            {{-- Panel --}}
            <div id="deletePanel"
                class="relative z-10 w-full max-w-md opacity-0 translate-y-6 scale-95 transition-all duration-300 ease-out">
                <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">

                    {{-- Header --}}
                    <div class="flex items-center justify-between px-6 py-5 border-b border-gray-100">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 bg-red-100 text-red-600 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                    </path>
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900">Delete Event</h3>
                        </div>
                        <button type="button" data-close-modal
                            class="w-8 h-8 flex items-center justify-center rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    {{-- Body --}}
                    <form id="delete-event-form" method="POST">
                        @csrf
                        @method('DELETE')
                        <div class="px-6 py-6">
                            <div class="flex gap-4 items-start">
                                <div
                                    class="w-12 h-12 flex-shrink-0 bg-red-50 text-red-500 rounded-2xl flex items-center justify-center">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z">
                                        </path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900 mb-1">Are you sure?</p>
                                    <p class="text-sm text-gray-500">You are about to permanently delete <strong
                                            id="delete-event-name" class="text-gray-800"></strong>. This action cannot be
                                        undone.</p>
                                </div>
                            </div>
                        </div>

                        {{-- Footer --}}
                        <div class="flex items-center justify-end gap-3 px-6 py-4 bg-gray-50 border-t border-gray-100">
                            <button type="button" data-close-modal
                                class="px-5 py-2.5 text-sm font-semibold text-gray-600 bg-white border border-gray-200 rounded-xl hover:bg-gray-100 transition">
                                Cancel
                            </button>
                            <button type="submit"
                                class="px-5 py-2.5 text-sm font-semibold text-black bg-red-600 rounded-xl hover:bg-red-700 transition shadow-sm">
                                Yes, Delete Event
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const modals = {
                editEventModal: { backdrop: 'editBackdrop', panel: 'editPanel' },
                deleteEventModal: { backdrop: 'deleteBackdrop', panel: 'deletePanel' },
            };

            function openModal(modalId) {
                const modal = document.getElementById(modalId);
                const backdrop = document.getElementById(modals[modalId].backdrop);
                const panel = document.getElementById(modals[modalId].panel);
                if (!modal) return;

                // Show wrapper
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';

                // Trigger transition on next frame
                requestAnimationFrame(() => {
                    backdrop.classList.remove('opacity-0');
                    backdrop.classList.add('opacity-100');
                    panel.classList.remove('opacity-0', 'translate-y-6', 'scale-95');
                    panel.classList.add('opacity-100', 'translate-y-0', 'scale-100');
                });
            }

            function closeModal(modal) {
                if (!modal) return;
                const modalId = modal.id;
                const backdrop = document.getElementById(modals[modalId].backdrop);
                const panel = document.getElementById(modals[modalId].panel);

                // Reverse transitions
                backdrop.classList.remove('opacity-100');
                backdrop.classList.add('opacity-0');
                panel.classList.remove('opacity-100', 'translate-y-0', 'scale-100');
                panel.classList.add('opacity-0', 'translate-y-6', 'scale-95');

                // Hide after transition finishes (300ms)
                setTimeout(() => {
                    modal.classList.add('hidden');
                    document.body.style.overflow = '';
                }, 300);
            }

            // Open triggers
            document.querySelectorAll('[data-modal]').forEach(btn => {
                btn.addEventListener('click', function () {
                    const modalId = this.getAttribute('data-modal');

                    if (modalId === 'editEventModal') {
                        document.getElementById('edit-event-name').value = this.dataset.eventName;
                        document.getElementById('edit-event-place').value = this.dataset.eventPlace;
                        document.getElementById('edit-event-date').value = this.dataset.eventDate;
                        document.getElementById('edit-event-time').value = this.dataset.eventTime;
                        document.getElementById('edit-event-form').action = '/admin/events/' + this.dataset.eventId;

                        // Reset image state
                        const imageUrl = this.dataset.eventImage;
                        const preview = document.getElementById('edit-image-preview');
                        const previewWrap = document.getElementById('edit-preview-wrapper');
                        const uploadZone = document.getElementById('edit-upload-zone');
                        const fileInput = document.getElementById('edit-image-upload');
                        const removeFlag = document.getElementById('edit-remove-image-flag');

                        fileInput.value = '';
                        removeFlag.value = '0';

                        if (imageUrl) {
                            preview.src = imageUrl;
                            previewWrap.classList.remove('hidden');
                            uploadZone.classList.add('hidden');
                        } else {
                            preview.src = '#';
                            previewWrap.classList.add('hidden');
                            uploadZone.classList.remove('hidden');
                        }
                    }

                    if (modalId === 'deleteEventModal') {
                        document.getElementById('delete-event-name').textContent = this.dataset.eventName;
                        document.getElementById('delete-event-form').action = '/admin/events/' + this.dataset.eventId;
                    }

                    openModal(modalId);
                });
            });

            // Close triggers (X button, Cancel button, backdrop click)
            document.querySelectorAll('[data-close-modal]').forEach(el => {
                el.addEventListener('click', function () {
                    const modal = this.closest('#editEventModal, #deleteEventModal');
                    closeModal(modal);
                });
            });

            // ESC key
            document.addEventListener('keydown', e => {
                if (e.key === 'Escape') {
                    document.querySelectorAll('#editEventModal:not(.hidden), #deleteEventModal:not(.hidden)').forEach(m => closeModal(m));
                }
            });

            // Edit modal — new file selected → show preview
            const editFileInput = document.getElementById('edit-image-upload');
            if (editFileInput) {
                editFileInput.addEventListener('change', function () {
                    const file = this.files[0];
                    if (!file) return;
                    const reader = new FileReader();
                    reader.onload = e => {
                        document.getElementById('edit-image-preview').src = e.target.result;
                        document.getElementById('edit-preview-wrapper').classList.remove('hidden');
                        document.getElementById('edit-upload-zone').classList.add('hidden');
                        document.getElementById('edit-remove-image-flag').value = '0';
                    };
                    reader.readAsDataURL(file);
                });
            }

            // Edit modal — remove button → clear image, show upload zone
            const editRemoveBtn = document.getElementById('edit-remove-preview');
            if (editRemoveBtn) {
                editRemoveBtn.addEventListener('click', function () {
                    document.getElementById('edit-image-upload').value = '';
                    document.getElementById('edit-image-preview').src = '#';
                    document.getElementById('edit-preview-wrapper').classList.add('hidden');
                    document.getElementById('edit-upload-zone').classList.remove('hidden');
                    document.getElementById('edit-remove-image-flag').value = '1';
                });
            }
        });
    </script>
@endsection