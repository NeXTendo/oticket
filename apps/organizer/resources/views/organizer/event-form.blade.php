@extends('layouts.organizer', ['title' => $event ? 'Edit event' : 'Create an event'])

@section('content')
    @php
        $isEditing = $event !== null;
        $isMultiDate = ! $isEditing && (bool) old('is_multi_date', false);
        $ticketTypes = old('ticket_types', $event['ticket_types'] ?? [
            ['name' => 'Ordinary', 'price' => '', 'quantity_total' => '', 'max_per_order' => 10, 'is_active' => true],
        ]);
        $initialDates = old('dates', [
            ['label' => 'Day 1', 'venue_name' => '', 'venue_address' => '', 'starts_at' => '', 'ends_at' => ''],
            ['label' => 'Day 2', 'venue_name' => '', 'venue_address' => '', 'starts_at' => '', 'ends_at' => ''],
        ]);
        $ticketPresets = [
            'Free', 'Ordinary Presale', 'Ordinary Event Day', 'Ordinary',
            'VIP', 'VIP Presale', 'VIP Event Day', 'Upperdeck Presale', 'Upperdeck',
            'VVIP Presale', 'VVIP Event Day', 'VVIP', 'Kids Presale', 'Kids Event Day',
            'Kids', 'Cooler', 'Media Pass', 'Team Pass', 'Backstage Pass',
        ];
    @endphp

    <div class="mx-auto max-w-4xl">
        <div class="mb-7 flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="ot-eyebrow">{{ $isEditing ? 'Event details' : 'Event setup' }}</p>
                <h2 class="mt-2 text-2xl font-extrabold tracking-tight">{{ $isEditing ? $event['name'] : 'Build your event' }}</h2>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-[#6F6D68]">
                    Create a single-date event, or switch to a multi-date series for a tour or multi-day conference.
                </p>
            </div>
            @if ($isEditing)
                <a href="{{ route('events.show', $event['slug']) }}" class="ot-button-secondary">Back to event</a>
            @endif
        </div>

        <form method="POST"
              action="{{ $isEditing ? route('events.update', $event['slug']) : route('events.store') }}"
              enctype="multipart/form-data"
              class="space-y-5">
            @csrf
            @if ($isEditing)
                @method('PATCH')
            @endif

            <section class="ot-card overflow-hidden">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#D9D3C9] bg-[#FAF9F5] px-5 py-4 sm:px-6">
                    <p class="ot-eyebrow">01 · Event identity</p>
                    @unless ($isEditing)
                        <div class="inline-flex rounded-xl border border-[#D9D3C9] bg-white p-1 text-xs font-bold">
                            <input type="hidden" name="is_multi_date" id="is-multi-date-input" value="{{ $isMultiDate ? '1' : '0' }}">
                            <button type="button" id="mode-single-btn" class="rounded-lg px-3 py-1.5 transition {{ $isMultiDate ? 'text-[#6F6D68]' : 'bg-[#1F1F1D] text-white' }}">
                                Single date
                            </button>
                            <button type="button" id="mode-multi-btn" class="rounded-lg px-3 py-1.5 transition {{ $isMultiDate ? 'bg-[#1F1F1D] text-white' : 'text-[#6F6D68]' }}">
                                Multi-date / Tour / Conference
                            </button>
                        </div>
                    @endunless
                </div>

                <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-6">
                    @unless ($isEditing)
                        <label class="ot-label sm:col-span-2">Organizer account
                            <select name="organizer_id" required class="ot-input mt-2">
                                @foreach ($organizers as $organizer)
                                    <option value="{{ $organizer['id'] }}" @selected(old('organizer_id') == $organizer['id'])>{{ $organizer['name'] }}</option>
                                @endforeach
                            </select>
                            @if ($organizers === [])
                                <span class="mt-2 block font-medium text-[#A64A43]">No active organizer account is available for this user.</span>
                            @endif
                        </label>
                    @endunless

                    <label class="ot-label sm:col-span-2">
                        <span id="event-name-label">{{ $isMultiDate ? 'Series, artist, or conference name' : 'Event name' }}</span>
                        <input name="name" required maxlength="200" value="{{ old('name', $event['name'] ?? '') }}" class="ot-input mt-2" placeholder="e.g. Yo Maps Tour 2026 or ICTAZ Annual Conference">
                    </label>

                    @unless ($isEditing)
                        <label id="series-subtitle-wrap" class="ot-label sm:col-span-2 {{ $isMultiDate ? '' : 'hidden' }}">
                            Tour or series tagline <span class="font-medium text-[#6F6D68]">(optional)</span>
                            <input name="series_subtitle" maxlength="120" value="{{ old('series_subtitle') }}" class="ot-input mt-2" placeholder="e.g. Live Across Zambia or 3-Day National Conference">
                        </label>
                    @endunless

                    <label class="ot-label">Category
                        <input name="category" list="event-categories" required maxlength="50" value="{{ old('category', $event['category'] ?? 'music') }}" class="ot-input mt-2" placeholder="Select or enter a category">
                        <datalist id="event-categories">
                            @foreach (['music', 'festival', 'tech', 'sports', 'arts', 'nightlife', 'food', 'charity', 'education', 'bus', 'flight', 'travel', 'tour', 'lounge', 'service'] as $category)
                                <option value="{{ $category }}">
                            @endforeach
                        </datalist>
                    </label>

                    <div id="single-venue-wrap" class="{{ $isMultiDate ? 'hidden' : '' }}">
                        <label class="ot-label">Venue
                            <input name="venue_name" {{ $isMultiDate ? '' : 'required' }} maxlength="200" value="{{ old('venue_name', $event['venue_name'] ?? '') }}" class="ot-input mt-2" placeholder="Venue or departure point">
                        </label>
                    </div>

                    <label class="ot-label sm:col-span-2">Description
                        <textarea name="description" rows="4" required class="ot-input mt-2 resize-y" placeholder="Tell attendees what to expect">{{ old('description', $event['description'] ?? '') }}</textarea>
                    </label>

                    <div id="single-schedule-fields" class="grid gap-5 sm:col-span-2 sm:grid-cols-2 {{ $isMultiDate ? 'hidden' : '' }}">
                        <label class="ot-label sm:col-span-2">Venue address <span class="font-medium text-[#6F6D68]">(optional)</span>
                            <input name="venue_address" maxlength="300" value="{{ old('venue_address', $event['venue_address'] ?? '') }}" class="ot-input mt-2" placeholder="Street, city, or travel route">
                        </label>

                        <label class="ot-label">Starts
                            <input name="starts_at" type="datetime-local" {{ $isMultiDate ? '' : 'required' }} value="{{ old('starts_at', isset($event['starts_at']) ? \Illuminate\Support\Carbon::parse($event['starts_at'])->format('Y-m-d\TH:i') : '') }}" class="ot-input mt-2">
                        </label>

                        <label class="ot-label">Ends <span class="font-medium text-[#6F6D68]">(optional)</span>
                            <input name="ends_at" type="datetime-local" value="{{ old('ends_at', isset($event['ends_at']) ? \Illuminate\Support\Carbon::parse($event['ends_at'])->format('Y-m-d\TH:i') : '') }}" class="ot-input mt-2">
                        </label>
                    </div>
                </div>
            </section>

            @unless ($isEditing)
                <section id="multi-dates-section" class="ot-card overflow-hidden {{ $isMultiDate ? '' : 'hidden' }}">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#D9D3C9] bg-[#FAF9F5] px-5 py-4 sm:px-6">
                        <div>
                            <p class="ot-eyebrow">01B · Tour stops &amp; conference days</p>
                            <p class="mt-1 text-[11px] text-[#6F6D68]">Each date gets its own page, ticket inventory, and QR check-in under the shared series.</p>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <button id="add-next-day-btn" type="button" class="ot-button-secondary">+ Add next day (+24h)</button>
                            <button id="add-date-stop-btn" type="button" class="ot-button-secondary">+ Add date / stop</button>
                        </div>
                    </div>
                    <div id="series-dates-list" class="space-y-4 p-5 sm:p-6"></div>
                </section>
            @endunless

            <section class="ot-card overflow-hidden">
                <div class="border-b border-[#D9D3C9] bg-[#FAF9F5] px-5 py-4 sm:px-6">
                    <p class="ot-eyebrow">02 · Cover artwork</p>
                </div>
                <div class="grid gap-5 p-5 sm:grid-cols-[minmax(0,1.3fr)_minmax(15rem,0.7fr)] sm:p-6">
                    <div class="flex aspect-[16/7] items-center justify-center overflow-hidden rounded-xl border border-dashed border-[#D9D3C9] bg-[#F5F3EF]">
                        <img id="cover-preview" src="{{ old('cover_image_path', $event['cover_image_path'] ?? '') }}" alt="Event cover preview" class="h-full w-full object-cover {{ old('cover_image_path', $event['cover_image_path'] ?? '') ? '' : 'hidden' }}">
                        <span id="cover-placeholder" class="px-5 text-center text-xs font-semibold text-[#6F6D68] {{ old('cover_image_path', $event['cover_image_path'] ?? '') ? 'hidden' : '' }}">Your uploaded event image will appear here</span>
                    </div>
                    <div class="flex flex-col justify-center gap-4">
                        <label class="ot-label">Upload cover image
                            <input name="cover_image" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="ot-input mt-2 p-2 text-xs">
                        </label>
                        <p class="text-[11px] leading-5 text-[#6F6D68]">JPG, PNG, or WebP · up to 5 MB. OTicket stores and serves the uploaded image.</p>
                        <label class="ot-label">Or use an image URL
                            <input name="cover_image_path" type="url" maxlength="500" value="{{ old('cover_image_path', $event['cover_image_path'] ?? '') }}" class="ot-input mt-2" placeholder="https://…">
                        </label>
                    </div>
                </div>
            </section>

            <section class="ot-card overflow-hidden">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#D9D3C9] bg-[#FAF9F5] px-5 py-4 sm:px-6">
                    <div>
                        <p class="ot-eyebrow">03 · Tickets and passes</p>
                        <p class="mt-1 text-[11px] text-[#6F6D68]">Create multiple tiers, including presales and operational passes (applied to every date in multi-date mode).</p>
                    </div>
                    <button id="add-ticket-tier" type="button" class="ot-button-secondary">+ Add a tier</button>
                </div>
                <div id="ticket-tiers" class="space-y-4 p-5 sm:p-6"></div>
                <datalist id="ticket-name-presets">
                    @foreach ($ticketPresets as $preset)
                        <option value="{{ $preset }}">
                    @endforeach
                </datalist>
                <p class="px-5 pb-5 text-[11px] leading-5 text-[#6F6D68] sm:px-6 sm:pb-6">
                    Presale tiers require a closing date. Once it passes, the public ticket selector shows “Early bird over” and checkout is blocked.
                </p>
            </section>

            <section class="ot-card p-5 sm:p-6">
                <div class="grid gap-5 sm:grid-cols-[1fr_auto] sm:items-end">
                    <label class="ot-label">Event visibility
                        <select name="status" required class="ot-input mt-2">
                            <option value="draft" @selected(old('status', $event['status'] ?? 'draft') === 'draft')>Save as draft</option>
                            <option value="published" @selected(old('status', $event['status'] ?? '') === 'published')>Publish event</option>
                        </select>
                    </label>
                    <button type="submit" id="submit-event-btn" class="ot-button-primary min-w-44">
                        {{ $isEditing ? 'Save changes' : ($isMultiDate ? 'Create multi-date series' : 'Create event') }}
                    </button>
                </div>
            </section>
        </form>
    </div>

    <template id="series-date-template">
        <article class="series-date-row rounded-xl border border-[#D9D3C9] bg-[#FAF9F5] p-4 sm:p-5">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm font-extrabold">Date / stop <span data-date-number></span></p>
                    <p class="mt-1 text-[11px] text-[#6F6D68]">Set the stop label (e.g. Lusaka Show or Day 1), venue, and times.</p>
                </div>
                <button type="button" data-remove-date class="rounded-lg px-2 py-1 text-xs font-bold text-[#A64A43] hover:bg-[#FAF0EF]">Remove</button>
            </div>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <label class="ot-label">Stop or day label <span class="font-medium text-[#6F6D68]">(optional)</span>
                    <input name="dates[__INDEX__][label]" data-date-field="label" maxlength="120" class="ot-input mt-2" placeholder="e.g. Lusaka Stop or Day 1">
                </label>
                <label class="ot-label">Venue
                    <input name="dates[__INDEX__][venue_name]" data-date-field="venue_name" data-multi-required="1" maxlength="200" class="ot-input mt-2" placeholder="e.g. Mulungushi Conference Centre">
                </label>
                <label class="ot-label sm:col-span-2">Venue address <span class="font-medium text-[#6F6D68]">(optional)</span>
                    <input name="dates[__INDEX__][venue_address]" data-date-field="venue_address" maxlength="300" class="ot-input mt-2" placeholder="City or street address">
                </label>
                <label class="ot-label">Starts
                    <input name="dates[__INDEX__][starts_at]" data-date-field="starts_at" data-multi-required="1" type="datetime-local" class="ot-input mt-2">
                </label>
                <label class="ot-label">Ends <span class="font-medium text-[#6F6D68]">(optional)</span>
                    <input name="dates[__INDEX__][ends_at]" data-date-field="ends_at" type="datetime-local" class="ot-input mt-2">
                </label>
            </div>
        </article>
    </template>

    <template id="ticket-tier-template">
        <article class="ticket-tier rounded-xl border border-[#D9D3C9] bg-[#FAF9F5] p-4 sm:p-5">
            <input type="hidden" name="ticket_types[__INDEX__][id]" data-field="id">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm font-extrabold">Ticket tier <span data-tier-number></span></p>
                    <p class="mt-1 text-[11px] text-[#6F6D68]">Choose a preset name or type a custom pass name.</p>
                </div>
                <button type="button" data-remove-tier class="rounded-lg px-2 py-1 text-xs font-bold text-[#A64A43] hover:bg-[#FAF0EF]">Remove</button>
            </div>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <label class="ot-label sm:col-span-2">Tier or pass name
                    <input name="ticket_types[__INDEX__][name]" data-field="name" list="ticket-name-presets" required maxlength="100" class="ot-input mt-2" placeholder="e.g. VIP Presale or Backstage Pass">
                </label>
                <label class="ot-label">Price (ZMW)
                    <input name="ticket_types[__INDEX__][price]" data-field="price" type="number" min="0" step="0.01" required class="ot-input mt-2" placeholder="0.00">
                </label>
                <label class="ot-label">Quantity available
                    <input name="ticket_types[__INDEX__][quantity_total]" data-field="quantity_total" type="number" min="1" step="1" required class="ot-input mt-2" placeholder="e.g. 250">
                </label>
                <label class="ot-label">Maximum per order
                    <input name="ticket_types[__INDEX__][max_per_order]" data-field="max_per_order" type="number" min="1" max="100" value="10" class="ot-input mt-2">
                </label>
                <label class="ot-label">Availability
                    <select name="ticket_types[__INDEX__][is_active]" data-field="is_active" class="ot-input mt-2">
                        <option value="1">On sale</option>
                        <option value="0">Paused</option>
                    </select>
                </label>
                <label class="ot-label">Sales start <span class="font-medium text-[#6F6D68]">(optional)</span>
                    <input name="ticket_types[__INDEX__][sales_start_at]" data-field="sales_start_at" type="datetime-local" class="ot-input mt-2">
                </label>
                <label class="ot-label">Sales end / presale cutoff <span class="font-medium text-[#6F6D68]">(required for Presale)</span>
                    <input name="ticket_types[__INDEX__][sales_end_at]" data-field="sales_end_at" type="datetime-local" class="ot-input mt-2">
                </label>
                <label class="ot-label sm:col-span-2">Tier details <span class="font-medium text-[#6F6D68]">(optional)</span>
                    <input name="ticket_types[__INDEX__][description]" data-field="description" maxlength="255" class="ot-input mt-2" placeholder="What this pass includes">
                </label>
            </div>
        </article>
    </template>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tierContainer = document.getElementById('ticket-tiers');
            const template = document.getElementById('ticket-tier-template').innerHTML;
            const initialTiers = JSON.parse(document.getElementById('ticket-types-data').textContent);
            let nextIndex = 0;

            function formatLocalDateTime(value) {
                const date = new Date(value);
                if (Number.isNaN(date.getTime())) {
                    return '';
                }
                const pad = function (number) {
                    return String(number).padStart(2, '0');
                };

                return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())}T${pad(date.getHours())}:${pad(date.getMinutes())}`;
            }

            function addTier(values) {
                const index = nextIndex++;
                const wrapper = document.createElement('div');
                wrapper.innerHTML = template.replaceAll('__INDEX__', index);
                const tier = wrapper.firstElementChild;
                tier.querySelector('[data-tier-number]').textContent = index + 1;
                tier.querySelectorAll('[data-field]').forEach(function (field) {
                    const value = values[field.dataset.field];
                    if (value !== undefined && value !== null) {
                        if (field.type === 'datetime-local' && value) {
                            field.value = formatLocalDateTime(value);
                        } else {
                            field.value = value;
                        }
                    }
                });
                tier.querySelector('[data-remove-tier]').addEventListener('click', function () {
                    tier.remove();
                    updateTierNumbers();
                });
                tier.querySelector('[data-field="name"]').addEventListener('change', function (event) {
                    if (event.target.value.trim().toLowerCase() === 'free') {
                        tier.querySelector('[data-field="price"]').value = '0';
                    }
                });
                tierContainer.append(tier);
            }

            function updateTierNumbers() {
                tierContainer.querySelectorAll('[data-tier-number]').forEach(function (number, index) {
                    number.textContent = index + 1;
                });
            }

            initialTiers.forEach(addTier);
            document.getElementById('add-ticket-tier').addEventListener('click', function () {
                addTier({ max_per_order: 10, is_active: true });
            });

            const modeInput = document.getElementById('is-multi-date-input');
            const dateList = document.getElementById('series-dates-list');
            const dateTemplate = document.getElementById('series-date-template').innerHTML;

            if (modeInput && dateList) {
                const initialDates = JSON.parse(document.getElementById('series-dates-data').textContent);
                const singleBtn = document.getElementById('mode-single-btn');
                const multiBtn = document.getElementById('mode-multi-btn');
                const subtitleWrap = document.getElementById('series-subtitle-wrap');
                const singleVenueWrap = document.getElementById('single-venue-wrap');
                const singleScheduleFields = document.getElementById('single-schedule-fields');
                const multiSection = document.getElementById('multi-dates-section');
                const nameLabel = document.getElementById('event-name-label');
                const submitBtn = document.getElementById('submit-event-btn');
                const singleVenueInput = document.querySelector('input[name="venue_name"]');
                const singleStartsInput = document.querySelector('input[name="starts_at"]');
                let nextDateIndex = 0;

                function addDateRow(values) {
                    const index = nextDateIndex++;
                    const wrapper = document.createElement('div');
                    wrapper.innerHTML = dateTemplate.replaceAll('__INDEX__', index);
                    const row = wrapper.firstElementChild;
                    row.querySelector('[data-date-number]').textContent = dateList.children.length + 1;
                    row.querySelectorAll('[data-date-field]').forEach(function (field) {
                        const value = values[field.dataset.dateField];
                        if (value !== undefined && value !== null) {
                            field.value = value;
                        }
                    });
                    row.querySelector('[data-remove-date]').addEventListener('click', function () {
                        if (dateList.children.length <= 1) {
                            return;
                        }
                        row.remove();
                        updateDateNumbers();
                    });
                    dateList.append(row);
                    syncModeState();
                }

                function updateDateNumbers() {
                    dateList.querySelectorAll('[data-date-number]').forEach(function (el, idx) {
                        el.textContent = idx + 1;
                    });
                }

                function syncModeState() {
                    const isMulti = modeInput.value === '1';
                    singleBtn.className = 'rounded-lg px-3 py-1.5 transition ' + (isMulti ? 'text-[#6F6D68]' : 'bg-[#1F1F1D] text-white');
                    multiBtn.className = 'rounded-lg px-3 py-1.5 transition ' + (isMulti ? 'bg-[#1F1F1D] text-white' : 'text-[#6F6D68]');
                    subtitleWrap.classList.toggle('hidden', !isMulti);
                    singleVenueWrap.classList.toggle('hidden', isMulti);
                    singleScheduleFields.classList.toggle('hidden', isMulti);
                    multiSection.classList.toggle('hidden', !isMulti);
                    nameLabel.textContent = isMulti ? 'Series, artist, or conference name' : 'Event name';
                    submitBtn.textContent = isMulti ? 'Create multi-date series' : 'Create event';

                    if (singleVenueInput) {
                        singleVenueInput.required = !isMulti;
                    }
                    if (singleStartsInput) {
                        singleStartsInput.required = !isMulti;
                    }
                    dateList.querySelectorAll('[data-date-field]').forEach(function (field) {
                        field.disabled = !isMulti;
                        if (field.dataset.multiRequired === '1') {
                            field.required = isMulti;
                        }
                    });
                }

                initialDates.forEach(addDateRow);
                syncModeState();

                singleBtn.addEventListener('click', function () {
                    modeInput.value = '0';
                    syncModeState();
                });

                multiBtn.addEventListener('click', function () {
                    modeInput.value = '1';
                    syncModeState();
                });

                document.getElementById('add-date-stop-btn').addEventListener('click', function () {
                    const lastRow = dateList.lastElementChild;
                    const venue = lastRow ? lastRow.querySelector('[data-date-field="venue_name"]').value : '';
                    addDateRow({ label: '', venue_name: venue });
                });

                document.getElementById('add-next-day-btn').addEventListener('click', function () {
                    const lastRow = dateList.lastElementChild;
                    if (!lastRow) {
                        addDateRow({ label: 'Day 1' });
                        return;
                    }
                    const venue = lastRow.querySelector('[data-date-field="venue_name"]').value;
                    const address = lastRow.querySelector('[data-date-field="venue_address"]').value;
                    const starts = lastRow.querySelector('[data-date-field="starts_at"]').value;
                    const ends = lastRow.querySelector('[data-date-field="ends_at"]').value;
                    const shiftDay = function (iso) {
                        if (!iso) {
                            return '';
                        }
                        const d = new Date(iso);
                        d.setDate(d.getDate() + 1);
                        return formatLocalDateTime(d);
                    };

                    addDateRow({
                        label: 'Day ' + (dateList.children.length + 1),
                        venue_name: venue,
                        venue_address: address,
                        starts_at: shiftDay(starts),
                        ends_at: shiftDay(ends),
                    });
                });
            }

            const coverInput = document.querySelector('input[name="cover_image"]');
            coverInput.addEventListener('change', function () {
                const file = coverInput.files[0];
                if (!file) {
                    return;
                }

                const reader = new FileReader();
                reader.onload = function () {
                    const image = document.getElementById('cover-preview');
                    image.src = reader.result;
                    image.classList.remove('hidden');
                    document.getElementById('cover-placeholder').classList.add('hidden');
                };
                reader.readAsDataURL(file);
            });
        });
    </script>

    <script type="application/json" id="ticket-types-data">@json($ticketTypes)</script>
    <script type="application/json" id="series-dates-data">@json($initialDates)</script>
@endsection
