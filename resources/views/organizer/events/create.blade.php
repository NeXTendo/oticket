<x-layouts.organizer title="{{ $isOnboarding ? 'Create Your First Event' : 'Create New Event' }}">
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">

    {{-- Header --}}
    <div class="mb-10">
        @if($isOnboarding)
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-[#F1EBE1] border border-[#D9D3C9] text-[11px] font-bold uppercase tracking-widest text-[#6F6D68] mb-4">
                Almost there — Step 3 of 3
            </div>
        @else
            <a href="{{ route('organizer.dashboard') }}"
               class="inline-flex items-center gap-2 text-xs font-semibold text-[#6F6D68] hover:text-[#1F1F1D] transition-colors mb-6"
               id="create-event-back">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/>
                </svg>
                Back to Dashboard
            </a>
        @endif
        <h1 class="text-3xl sm:text-4xl font-extrabold text-[#1F1F1D] tracking-tight">
            {{ $isOnboarding ? 'Create your first event' : 'Create a new event' }}
        </h1>
        <p class="mt-3 text-sm text-[#6F6D68]">
            Fill in the details below. You can save as a draft and publish later.
        </p>
    </div>

    @if ($errors->any())
        <div class="bg-[#FAF0EF] border border-[#A64A43]/30 rounded-xl p-4 mb-8 text-[#A64A43] text-xs font-semibold space-y-1">
            @foreach ($errors->all() as $error)
                <div>&bull; {{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST"
          action="{{ route('organizer.events.store') }}"
          enctype="multipart/form-data"
          id="create-event-form"
          x-data="eventForm()"
          class="space-y-8">
        @csrf

        {{-- ── Section 1: Event Identity ─────────────────────────────── --}}
        <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-2xl overflow-hidden">
            <div class="px-6 py-4 border-b border-[#D9D3C9] bg-[#FAF9F5]">
                <div class="text-[11px] font-bold uppercase tracking-widest text-[#6F6D68]">1 — Event Identity</div>
            </div>
            <div class="p-6 space-y-5">

                {{-- Event Name --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#1F1F1D] mb-1.5" for="event-name">
                        Event Name <span class="text-[#A64A43]">*</span>
                    </label>
                    <input type="text"
                           name="name"
                           id="event-name"
                           value="{{ old('name') }}"
                           required
                           maxlength="200"
                           class="input-editorial py-3 text-base font-bold"
                           placeholder="e.g. Lusaka Jazz Festival 2026">
                </div>

                {{-- Category --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#1F1F1D] mb-1.5" for="event-category">
                        Category <span class="text-[#A64A43]">*</span>
                    </label>
                    <select name="category"
                            id="event-category"
                            required
                            class="input-editorial py-3 pr-10 bg-[#FFFFFF]"
                            x-model="category">
                        <option value="" disabled {{ old('category') ? '' : 'selected' }}>Select a category…</option>
                        <optgroup label="Events">
                            <option value="music" {{ old('category') === 'music' ? 'selected' : '' }}>🎵 Concert / Music</option>
                            <option value="festival" {{ old('category') === 'festival' ? 'selected' : '' }}>🎪 Festival</option>
                            <option value="tech" {{ old('category') === 'tech' ? 'selected' : '' }}>💻 Conference / Tech</option>
                            <option value="sports" {{ old('category') === 'sports' ? 'selected' : '' }}>⚽ Sports</option>
                            <option value="arts" {{ old('category') === 'arts' ? 'selected' : '' }}>🎨 Arts &amp; Culture</option>
                            <option value="nightlife" {{ old('category') === 'nightlife' ? 'selected' : '' }}>🌙 Nightlife / Club</option>
                            <option value="food" {{ old('category') === 'food' ? 'selected' : '' }}>🍴 Food &amp; Drink</option>
                            <option value="charity" {{ old('category') === 'charity' ? 'selected' : '' }}>❤️ Charity / Fundraiser</option>
                            <option value="education" {{ old('category') === 'education' ? 'selected' : '' }}>📚 Education / Workshop</option>
                        </optgroup>
                        <optgroup label="Travel &amp; Transit">
                            <option value="bus" {{ old('category') === 'bus' ? 'selected' : '' }}>🚌 Intercity Coach / Bus</option>
                            <option value="flight" {{ old('category') === 'flight' ? 'selected' : '' }}>✈️ Flight / Air Travel</option>
                            <option value="ferry" {{ old('category') === 'ferry' ? 'selected' : '' }}>⛴️ Ferry / Boat</option>
                            <option value="travel" {{ old('category') === 'travel' ? 'selected' : '' }}>🗺️ Other Travel</option>
                        </optgroup>
                        <optgroup label="Services">
                            <option value="tour" {{ old('category') === 'tour' ? 'selected' : '' }}>🏕️ Guided Tour</option>
                            <option value="lounge" {{ old('category') === 'lounge' ? 'selected' : '' }}>🛋️ Lounge / VIP Access</option>
                            <option value="service" {{ old('category') === 'service' ? 'selected' : '' }}>✨ Other Service</option>
                        </optgroup>
                    </select>
                </div>

                {{-- Description --}}
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#1F1F1D] mb-1.5" for="event-description">
                        Description <span class="text-[#A64A43]">*</span>
                    </label>
                    <textarea name="description"
                              id="event-description"
                              required
                              rows="5"
                              class="input-editorial py-3 resize-y min-h-[120px]"
                              placeholder="Describe your event — what it is, who it's for, what attendees can expect…">{{ old('description') }}</textarea>
                </div>

            </div>
        </div>

        {{-- ── Section 2: Cover Image ────────────────────────────────── --}}
        <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-2xl overflow-hidden">
            <div class="px-6 py-4 border-b border-[#D9D3C9] bg-[#FAF9F5]">
                <div class="text-[11px] font-bold uppercase tracking-widest text-[#6F6D68]">2 — Cover Image</div>
            </div>
            <div class="p-6">
                {{-- Preview --}}
                <div class="relative mb-4 rounded-xl overflow-hidden bg-[#F1EBE1] border border-[#D9D3C9] aspect-[16/7] flex items-center justify-center"
                     id="cover-preview-container">
                    <img id="cover-preview-img"
                         src=""
                         alt="Cover preview"
                         class="w-full h-full object-cover hidden">
                    <div id="cover-preview-placeholder" class="text-center p-4">
                        <svg class="w-10 h-10 text-[#D9D3C9] mx-auto mb-2" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/>
                        </svg>
                        <p class="text-xs text-[#6F6D68]">No image selected</p>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                    <label for="cover_image_file"
                           class="cursor-pointer inline-flex items-center gap-2 px-4 py-2.5 rounded-lg border border-[#D9D3C9] bg-[#FAF9F5] text-xs font-semibold text-[#1F1F1D] hover:bg-[#F1EBE1] transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/>
                        </svg>
                        Upload Cover Image
                    </label>
                    <input type="file"
                           name="cover_image_file"
                           id="cover_image_file"
                           accept="image/*"
                           class="sr-only"
                           onchange="previewCoverImage(this)">
                    <p class="text-[11px] text-[#6F6D68]">Recommended: 1600×630px (16:6 ratio). PNG or JPG. Max 5MB.</p>
                </div>

                {{-- Or external URL --}}
                <div class="mt-4">
                    <label class="block text-xs font-semibold text-[#6F6D68] mb-1.5" for="cover_image_path">
                        Or paste an image URL
                    </label>
                    <input type="url"
                           name="cover_image_path"
                           id="cover_image_path"
                           value="{{ old('cover_image_path') }}"
                           class="input-editorial py-2.5 text-sm"
                           placeholder="https://…"
                           oninput="previewCoverUrl(this.value)">
                </div>
            </div>
        </div>

        {{-- ── Section 3: Venue & Location ──────────────────────────── --}}
        <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-2xl overflow-hidden">
            <div class="px-6 py-4 border-b border-[#D9D3C9] bg-[#FAF9F5]">
                <div class="text-[11px] font-bold uppercase tracking-widest text-[#6F6D68]">3 — Venue &amp; Location</div>
            </div>
            <div class="p-6 space-y-5">

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#1F1F1D] mb-1.5" for="venue_name">
                        Venue Name <span class="text-[#A64A43]">*</span>
                    </label>
                    <input type="text"
                           name="venue_name"
                           id="venue_name"
                           value="{{ old('venue_name') }}"
                           required
                           maxlength="200"
                           class="input-editorial py-3"
                           placeholder="e.g. Lusaka Showgrounds, Online (Zoom), Coach Station">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#1F1F1D] mb-1.5" for="venue_address">
                        Full Address <span class="text-[#6F6D68] font-medium normal-case tracking-normal">(optional)</span>
                    </label>
                    <input type="text"
                           name="venue_address"
                           id="venue_address"
                           value="{{ old('venue_address') }}"
                           maxlength="300"
                           class="input-editorial py-3"
                           placeholder="e.g. Great East Road, Lusaka, Zambia">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#1F1F1D] mb-1.5" for="venue_lat">
                            Latitude <span class="text-[#6F6D68] font-medium normal-case tracking-normal">(optional)</span>
                        </label>
                        <input type="number"
                               name="venue_lat"
                               id="venue_lat"
                               value="{{ old('venue_lat') }}"
                               step="any"
                               min="-90" max="90"
                               class="input-editorial py-3"
                               placeholder="-15.4167">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#1F1F1D] mb-1.5" for="venue_lng">
                            Longitude <span class="text-[#6F6D68] font-medium normal-case tracking-normal">(optional)</span>
                        </label>
                        <input type="number"
                               name="venue_lng"
                               id="venue_lng"
                               value="{{ old('venue_lng') }}"
                               step="any"
                               min="-180" max="180"
                               class="input-editorial py-3"
                               placeholder="28.2833">
                    </div>
                </div>

            </div>
        </div>

        {{-- ── Section 4: Date & Time ────────────────────────────────── --}}
        <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-2xl overflow-hidden">
            <div class="px-6 py-4 border-b border-[#D9D3C9] bg-[#FAF9F5]">
                <div class="text-[11px] font-bold uppercase tracking-widest text-[#6F6D68]">4 — Date &amp; Time</div>
            </div>
            <div class="p-6 space-y-5">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#1F1F1D] mb-1.5" for="starts_at">
                            Start Date &amp; Time <span class="text-[#A64A43]">*</span>
                        </label>
                        <input type="datetime-local"
                               name="starts_at"
                               id="starts_at"
                               value="{{ old('starts_at') }}"
                               required
                               class="input-editorial py-3">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#1F1F1D] mb-1.5" for="ends_at">
                            End Date &amp; Time <span class="text-[#6F6D68] font-medium normal-case tracking-normal">(optional)</span>
                        </label>
                        <input type="datetime-local"
                               name="ends_at"
                               id="ends_at"
                               value="{{ old('ends_at') }}"
                               class="input-editorial py-3">
                    </div>
                </div>

            </div>
        </div>

        {{-- ── Section 5: Ticket Types ───────────────────────────────── --}}
        <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-2xl overflow-hidden">
            <div class="px-6 py-4 border-b border-[#D9D3C9] bg-[#FAF9F5] flex items-center justify-between">
                <div>
                    <div class="text-[11px] font-bold uppercase tracking-widest text-[#6F6D68]">5 — Ticket Types</div>
                    <p class="text-xs text-[#6F6D68] mt-0.5">Define the tickets or fare classes for this event.</p>
                </div>
                <button type="button"
                        @click="addTicket()"
                        class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-[#D9D3C9] bg-[#FAF9F5] text-xs font-semibold text-[#1F1F1D] hover:bg-[#F1EBE1] transition-colors"
                        id="add-ticket-btn">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                    Add Ticket Type
                </button>
            </div>

            <div class="divide-y divide-[#D9D3C9]" id="ticket-types-container">
                <template x-for="(ticket, index) in tickets" :key="ticket.id">
                    <div class="p-6 space-y-4">
                        <div class="flex items-center justify-between">
                            <div class="text-sm font-bold text-[#1F1F1D]" x-text="'Ticket Type ' + (index + 1)"></div>
                            <button type="button"
                                    @click="removeTicket(index)"
                                    x-show="tickets.length > 1"
                                    class="text-xs font-semibold text-[#A64A43] hover:text-red-700 transition-colors flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                                </svg>
                                Remove
                            </button>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            {{-- Ticket Name --}}
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-bold uppercase tracking-wider text-[#1F1F1D] mb-1.5"
                                       :for="'ticket-name-' + index">
                                    Ticket Name <span class="text-[#A64A43]">*</span>
                                </label>
                                <input type="text"
                                       :name="'tickets[' + index + '][name]'"
                                       :id="'ticket-name-' + index"
                                       x-model="ticket.name"
                                       required
                                       maxlength="100"
                                       class="input-editorial py-2.5"
                                       placeholder="e.g. General Admission, VIP, Early Bird">
                            </div>

                            {{-- Price --}}
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-[#1F1F1D] mb-1.5"
                                       :for="'ticket-price-' + index">
                                    Price (ZMW) <span class="text-[#A64A43]">*</span>
                                </label>
                                <div class="relative">
                                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-bold text-[#6F6D68]">K</span>
                                    <input type="number"
                                           :name="'tickets[' + index + '][price]'"
                                           :id="'ticket-price-' + index"
                                           x-model="ticket.price"
                                           required
                                           min="0"
                                           step="0.01"
                                           class="input-editorial py-2.5 pl-7"
                                           placeholder="0.00">
                                </div>
                                <p class="text-[10px] text-[#6F6D68] mt-1">Enter 0 for a free ticket.</p>
                            </div>

                            {{-- Quantity --}}
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-[#1F1F1D] mb-1.5"
                                       :for="'ticket-qty-' + index">
                                    Total Available <span class="text-[#A64A43]">*</span>
                                </label>
                                <input type="number"
                                       :name="'tickets[' + index + '][quantity_total]'"
                                       :id="'ticket-qty-' + index"
                                       x-model="ticket.quantity_total"
                                       required
                                       min="1"
                                       class="input-editorial py-2.5"
                                       placeholder="e.g. 500">
                            </div>

                            {{-- Max per order --}}
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-[#1F1F1D] mb-1.5"
                                       :for="'ticket-max-' + index">
                                    Max Per Order <span class="text-[#6F6D68] font-medium normal-case tracking-normal">(optional)</span>
                                </label>
                                <input type="number"
                                       :name="'tickets[' + index + '][max_per_order]'"
                                       :id="'ticket-max-' + index"
                                       x-model="ticket.max_per_order"
                                       min="1" max="100"
                                       class="input-editorial py-2.5"
                                       placeholder="10">
                            </div>

                            {{-- Description --}}
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-bold uppercase tracking-wider text-[#1F1F1D] mb-1.5"
                                       :for="'ticket-desc-' + index">
                                    Description <span class="text-[#6F6D68] font-medium normal-case tracking-normal">(optional)</span>
                                </label>
                                <input type="text"
                                       :name="'tickets[' + index + '][description]'"
                                       :id="'ticket-desc-' + index"
                                       x-model="ticket.description"
                                       maxlength="255"
                                       class="input-editorial py-2.5"
                                       placeholder="e.g. Includes access to all stages and a free drink">
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        {{-- ── Section 6: Visibility ─────────────────────────────────── --}}
        <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-2xl overflow-hidden">
            <div class="px-6 py-4 border-b border-[#D9D3C9] bg-[#FAF9F5]">
                <div class="text-[11px] font-bold uppercase tracking-widest text-[#6F6D68]">6 — Visibility</div>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <label class="relative flex items-start gap-4 p-4 rounded-xl border-2 cursor-pointer transition-colors"
                           :class="status === 'published' ? 'border-[#1F1F1D] bg-[#FAF9F5]' : 'border-[#D9D3C9] hover:border-[#6F6D68]'"
                           id="status-published-label">
                        <input type="radio" name="status" value="published" x-model="status" class="sr-only">
                        <div class="mt-0.5">
                            <div class="w-4 h-4 rounded-full border-2 flex items-center justify-center transition-colors"
                                 :class="status === 'published' ? 'border-[#1F1F1D] bg-[#1F1F1D]' : 'border-[#D9D3C9]'">
                                <div class="w-2 h-2 rounded-full bg-white" x-show="status === 'published'"></div>
                            </div>
                        </div>
                        <div>
                            <div class="text-sm font-bold text-[#1F1F1D]">Publish immediately</div>
                            <div class="text-xs text-[#6F6D68] mt-0.5">Goes live on OTicket right away. Attendees can find and book it.</div>
                        </div>
                    </label>

                    <label class="relative flex items-start gap-4 p-4 rounded-xl border-2 cursor-pointer transition-colors"
                           :class="status === 'draft' ? 'border-[#1F1F1D] bg-[#FAF9F5]' : 'border-[#D9D3C9] hover:border-[#6F6D68]'"
                           id="status-draft-label">
                        <input type="radio" name="status" value="draft" x-model="status" class="sr-only">
                        <div class="mt-0.5">
                            <div class="w-4 h-4 rounded-full border-2 flex items-center justify-center transition-colors"
                                 :class="status === 'draft' ? 'border-[#1F1F1D] bg-[#1F1F1D]' : 'border-[#D9D3C9]'">
                                <div class="w-2 h-2 rounded-full bg-white" x-show="status === 'draft'"></div>
                            </div>
                        </div>
                        <div>
                            <div class="text-sm font-bold text-[#1F1F1D]">Save as Draft</div>
                            <div class="text-xs text-[#6F6D68] mt-0.5">Hidden from attendees until you're ready to publish.</div>
                        </div>
                    </label>

                </div>
            </div>
        </div>

        {{-- ── Submit Row ────────────────────────────────────────────── --}}
        <div class="flex flex-col sm:flex-row items-center gap-4 pt-2">
            <button type="submit"
                    class="btn-primary w-full sm:w-auto py-3.5 px-8 text-sm font-bold justify-center"
                    id="create-event-submit">
                <span x-text="status === 'published' ? 'Publish Event →' : 'Save as Draft →'"></span>
            </button>
            <a href="{{ route('organizer.dashboard') }}"
               class="text-xs font-semibold text-[#6F6D68] hover:text-[#1F1F1D] transition-colors"
               id="create-event-cancel">
                Cancel
            </a>
        </div>

    </form>
</div>

<script>
function eventForm() {
    return {
        category: '{{ old('category', '') }}',
        status: '{{ old('status', 'published') }}',
        tickets: [
            { id: Date.now(), name: '', price: '', quantity_total: '', max_per_order: '10', description: '' }
        ],
        addTicket() {
            this.tickets.push({ id: Date.now(), name: '', price: '', quantity_total: '', max_per_order: '10', description: '' });
        },
        removeTicket(index) {
            if (this.tickets.length > 1) {
                this.tickets.splice(index, 1);
            }
        }
    };
}

function previewCoverImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = document.getElementById('cover-preview-img');
            const placeholder = document.getElementById('cover-preview-placeholder');
            img.src = e.target.result;
            img.classList.remove('hidden');
            placeholder.classList.add('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function previewCoverUrl(url) {
    const img = document.getElementById('cover-preview-img');
    const placeholder = document.getElementById('cover-preview-placeholder');
    if (url) {
        img.src = url;
        img.classList.remove('hidden');
        placeholder.classList.add('hidden');
    } else {
        img.classList.add('hidden');
        placeholder.classList.remove('hidden');
    }
}
</script>
</x-layouts.organizer>
