<x-layouts.organizer title="Edit Event — {{ $event->name }}" :event="$event">
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">

    {{-- Header --}}
    <div class="mb-10">
        <a href="{{ route('organizer.dashboard') }}"
           class="inline-flex items-center gap-2 text-xs font-semibold text-[#6F6D68] hover:text-[#1F1F1D] transition-colors mb-6"
           id="edit-event-back">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/>
            </svg>
            Back to Dashboard
        </a>

        <div class="flex items-center gap-3 mb-2">
            <h1 class="text-3xl sm:text-4xl font-extrabold text-[#1F1F1D] tracking-tight">
                Edit Event
            </h1>
            @if($event->status === 'published')
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#F0F5F1] text-[#3F6B4A] text-[10px] font-bold uppercase tracking-wide border border-[#3F6B4A]/20">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#3F6B4A]"></span>Live
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#FAF9F5] text-[#6F6D68] text-[10px] font-bold uppercase tracking-wide border border-[#D9D3C9]">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#6F6D68]"></span>Draft
                </span>
            @endif
        </div>
        <p class="text-sm text-[#6F6D68]">{{ $event->name }}</p>
    </div>

    @if ($errors->any())
        <div class="bg-[#FAF0EF] border border-[#A64A43]/30 rounded-xl p-4 mb-8 text-[#A64A43] text-xs font-semibold space-y-1">
            @foreach ($errors->all() as $error)
                <div>&bull; {{ $error }}</div>
            @endforeach
        </div>
    @endif

    @if(session('success'))
        <div class="bg-[#F0F5F1] border border-[#3F6B4A]/30 rounded-xl p-4 mb-8 text-[#3F6B4A] text-sm font-semibold flex items-center gap-3">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    <form method="POST"
          action="{{ route('organizer.events.update', $event) }}"
          enctype="multipart/form-data"
          id="edit-event-form"
          x-data="{ status: '{{ old('status', $event->status) }}' }"
          class="space-y-8">
        @csrf
        @method('PUT')

        {{-- ── Section 1: Event Identity ─────────────────────────────── --}}
        <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-2xl overflow-hidden">
            <div class="px-6 py-4 border-b border-[#D9D3C9] bg-[#FAF9F5]">
                <div class="text-[11px] font-bold uppercase tracking-widest text-[#6F6D68]">1 — Event Identity</div>
            </div>
            <div class="p-6 space-y-5">

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#1F1F1D] mb-1.5" for="event-name">
                        Event Name <span class="text-[#A64A43]">*</span>
                    </label>
                    <input type="text"
                           name="name"
                           id="event-name"
                           value="{{ old('name', $event->name) }}"
                           required
                           maxlength="200"
                           class="input-editorial py-3 text-base font-bold">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#1F1F1D] mb-1.5" for="event-category">
                        Category <span class="text-[#A64A43]">*</span>
                    </label>
                    <select name="category" id="event-category" required class="input-editorial py-3 pr-10 bg-[#FFFFFF]">
                        <optgroup label="Events">
                            <option value="music" {{ old('category', $event->category) === 'music' ? 'selected' : '' }}>🎵 Concert / Music</option>
                            <option value="festival" {{ old('category', $event->category) === 'festival' ? 'selected' : '' }}>🎪 Festival</option>
                            <option value="tech" {{ old('category', $event->category) === 'tech' ? 'selected' : '' }}>💻 Conference / Tech</option>
                            <option value="sports" {{ old('category', $event->category) === 'sports' ? 'selected' : '' }}>⚽ Sports</option>
                            <option value="arts" {{ old('category', $event->category) === 'arts' ? 'selected' : '' }}>🎨 Arts &amp; Culture</option>
                            <option value="nightlife" {{ old('category', $event->category) === 'nightlife' ? 'selected' : '' }}>🌙 Nightlife / Club</option>
                            <option value="food" {{ old('category', $event->category) === 'food' ? 'selected' : '' }}>🍴 Food &amp; Drink</option>
                            <option value="charity" {{ old('category', $event->category) === 'charity' ? 'selected' : '' }}>❤️ Charity / Fundraiser</option>
                            <option value="education" {{ old('category', $event->category) === 'education' ? 'selected' : '' }}>📚 Education / Workshop</option>
                        </optgroup>
                        <optgroup label="Travel &amp; Transit">
                            <option value="bus" {{ old('category', $event->category) === 'bus' ? 'selected' : '' }}>🚌 Intercity Coach / Bus</option>
                            <option value="flight" {{ old('category', $event->category) === 'flight' ? 'selected' : '' }}>✈️ Flight / Air Travel</option>
                            <option value="ferry" {{ old('category', $event->category) === 'ferry' ? 'selected' : '' }}>⛴️ Ferry / Boat</option>
                            <option value="travel" {{ old('category', $event->category) === 'travel' ? 'selected' : '' }}>🗺️ Other Travel</option>
                        </optgroup>
                        <optgroup label="Services">
                            <option value="tour" {{ old('category', $event->category) === 'tour' ? 'selected' : '' }}>🏕️ Guided Tour</option>
                            <option value="lounge" {{ old('category', $event->category) === 'lounge' ? 'selected' : '' }}>🛋️ Lounge / VIP Access</option>
                            <option value="service" {{ old('category', $event->category) === 'service' ? 'selected' : '' }}>✨ Other Service</option>
                        </optgroup>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#1F1F1D] mb-1.5" for="event-description">
                        Description <span class="text-[#A64A43]">*</span>
                    </label>
                    <textarea name="description"
                              id="event-description"
                              required
                              rows="5"
                              class="input-editorial py-3 resize-y min-h-[120px]">{{ old('description', $event->description) }}</textarea>
                </div>

            </div>
        </div>

        {{-- ── Section 2: Cover Image ────────────────────────────────── --}}
        <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-2xl overflow-hidden">
            <div class="px-6 py-4 border-b border-[#D9D3C9] bg-[#FAF9F5]">
                <div class="text-[11px] font-bold uppercase tracking-widest text-[#6F6D68]">2 — Cover Image</div>
            </div>
            <div class="p-6">
                @if($event->cover_image_path)
                    <div class="mb-4 rounded-xl overflow-hidden bg-[#F1EBE1] border border-[#D9D3C9] aspect-[16/7]">
                        <img src="{{ $event->cover_image_path }}"
                             alt="{{ $event->name }}"
                             class="w-full h-full object-cover"
                             id="cover-preview-img">
                    </div>
                @else
                    <div class="mb-4 rounded-xl overflow-hidden bg-[#F1EBE1] border border-[#D9D3C9] aspect-[16/7] flex items-center justify-center">
                        <div class="text-center p-4">
                            <svg class="w-10 h-10 text-[#D9D3C9] mx-auto mb-2" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/>
                            </svg>
                            <p class="text-xs text-[#6F6D68]" id="cover-preview-img">No image</p>
                        </div>
                    </div>
                @endif

                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                    <label for="cover_image_file"
                           class="cursor-pointer inline-flex items-center gap-2 px-4 py-2.5 rounded-lg border border-[#D9D3C9] bg-[#FAF9F5] text-xs font-semibold text-[#1F1F1D] hover:bg-[#F1EBE1] transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/>
                        </svg>
                        {{ $event->cover_image_path ? 'Replace Cover' : 'Upload Cover Image' }}
                    </label>
                    <input type="file" name="cover_image_file" id="cover_image_file" accept="image/*" class="sr-only"
                           onchange="previewCoverImage(this)">
                    <p class="text-[11px] text-[#6F6D68]">Recommended: 1600×630px. PNG or JPG. Max 5MB.</p>
                </div>

                <div class="mt-4">
                    <label class="block text-xs font-semibold text-[#6F6D68] mb-1.5" for="cover_image_path">
                        Or paste an image URL
                    </label>
                    <input type="url"
                           name="cover_image_path"
                           id="cover_image_path"
                           value="{{ old('cover_image_path', $event->cover_image_path) }}"
                           class="input-editorial py-2.5 text-sm"
                           placeholder="https://…">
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
                           value="{{ old('venue_name', $event->venue_name) }}"
                           required
                           maxlength="200"
                           class="input-editorial py-3">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#1F1F1D] mb-1.5" for="venue_address">
                        Full Address <span class="text-[#6F6D68] font-medium normal-case tracking-normal">(optional)</span>
                    </label>
                    <input type="text"
                           name="venue_address"
                           id="venue_address"
                           value="{{ old('venue_address', $event->venue_address) }}"
                           maxlength="300"
                           class="input-editorial py-3">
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
                               value="{{ old('starts_at', $event->starts_at?->format('Y-m-d\TH:i')) }}"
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
                               value="{{ old('ends_at', $event->ends_at?->format('Y-m-d\TH:i')) }}"
                               class="input-editorial py-3">
                    </div>
                </div>
            </div>
        </div>

        {{-- ── Section 5: Ticket Types (read-only summary) ──────────── --}}
        @if($event->ticketTypes->isNotEmpty())
            <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-2xl overflow-hidden">
                <div class="px-6 py-4 border-b border-[#D9D3C9] bg-[#FAF9F5]">
                    <div class="text-[11px] font-bold uppercase tracking-widest text-[#6F6D68]">5 — Ticket Types</div>
                    <p class="text-xs text-[#6F6D68] mt-0.5">Existing ticket types. To add or modify ticket types, contact support or create a new event.</p>
                </div>
                <div class="divide-y divide-[#D9D3C9]">
                    @foreach($event->ticketTypes as $tt)
                        <div class="px-6 py-4 flex items-center justify-between gap-4">
                            <div>
                                <div class="font-bold text-[#1F1F1D] text-sm">{{ $tt->name }}</div>
                                @if($tt->description)
                                    <div class="text-xs text-[#6F6D68] mt-0.5">{{ $tt->description }}</div>
                                @endif
                            </div>
                            <div class="text-right shrink-0">
                                <div class="font-bold text-[#1F1F1D]">K{{ number_format($tt->price, 2) }}</div>
                                <div class="text-xs text-[#6F6D68] mt-0.5">{{ number_format($tt->quantity_sold) }} / {{ number_format($tt->quantity_total) }} sold</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- ── Section 6: Visibility ─────────────────────────────────── --}}
        <div class="bg-[#FFFFFF] border border-[#D9D3C9] rounded-2xl overflow-hidden">
            <div class="px-6 py-4 border-b border-[#D9D3C9] bg-[#FAF9F5]">
                <div class="text-[11px] font-bold uppercase tracking-widest text-[#6F6D68]">6 — Visibility</div>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <label class="relative flex items-start gap-4 p-4 rounded-xl border-2 cursor-pointer transition-colors"
                           :class="status === 'published' ? 'border-[#1F1F1D] bg-[#FAF9F5]' : 'border-[#D9D3C9] hover:border-[#6F6D68]'">
                        <input type="radio" name="status" value="published" x-model="status" class="sr-only">
                        <div class="mt-0.5">
                            <div class="w-4 h-4 rounded-full border-2 flex items-center justify-center transition-colors"
                                 :class="status === 'published' ? 'border-[#1F1F1D] bg-[#1F1F1D]' : 'border-[#D9D3C9]'">
                                <div class="w-2 h-2 rounded-full bg-white" x-show="status === 'published'"></div>
                            </div>
                        </div>
                        <div>
                            <div class="text-sm font-bold text-[#1F1F1D]">Published</div>
                            <div class="text-xs text-[#6F6D68] mt-0.5">Visible to all attendees on OTicket.</div>
                        </div>
                    </label>

                    <label class="relative flex items-start gap-4 p-4 rounded-xl border-2 cursor-pointer transition-colors"
                           :class="status === 'draft' ? 'border-[#1F1F1D] bg-[#FAF9F5]' : 'border-[#D9D3C9] hover:border-[#6F6D68]'">
                        <input type="radio" name="status" value="draft" x-model="status" class="sr-only">
                        <div class="mt-0.5">
                            <div class="w-4 h-4 rounded-full border-2 flex items-center justify-center transition-colors"
                                 :class="status === 'draft' ? 'border-[#1F1F1D] bg-[#1F1F1D]' : 'border-[#D9D3C9]'">
                                <div class="w-2 h-2 rounded-full bg-white" x-show="status === 'draft'"></div>
                            </div>
                        </div>
                        <div>
                            <div class="text-sm font-bold text-[#1F1F1D]">Draft</div>
                            <div class="text-xs text-[#6F6D68] mt-0.5">Hidden from attendees until published.</div>
                        </div>
                    </label>

                </div>
            </div>
        </div>

        {{-- ── Submit Row ────────────────────────────────────────────── --}}
        <div class="flex flex-col sm:flex-row items-center gap-4 pt-2">
            <button type="submit"
                    class="btn-primary w-full sm:w-auto py-3.5 px-8 text-sm font-bold justify-center"
                    id="edit-event-submit">
                Save Changes
            </button>
            <a href="{{ route('events.show', $event->slug) }}"
               class="text-xs font-semibold text-[#6F6D68] hover:text-[#1F1F1D] transition-colors"
               target="_blank"
               id="edit-event-view-live">
                View Live Page &rarr;
            </a>
        </div>

    </form>
</div>

<script>
function previewCoverImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const container = document.getElementById('cover-preview-img');
            if (container && container.tagName === 'IMG') {
                container.src = e.target.result;
            }
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
</x-layouts.organizer>
