{{-- Shared create/edit form. Expects $meeting (MeetingMinute). --}}
@php
    $field = fn ($name) => old($name, $name === 'meeting_date'
        ? optional($meeting->meeting_date)->format('Y-m-d')
        : ($name === 'meeting_time' && $meeting->meeting_time ? substr($meeting->meeting_time, 0, 5) : $meeting->{$name}));
@endphp

<div class="grid gap-6 sm:grid-cols-2">
    <div class="sm:col-span-2">
        <x-input-label for="title" value="Title *" />
        <x-text-input id="title" name="title" class="mt-1 block w-full" :value="$field('title')" required autofocus maxlength="255" />
        <x-input-error :messages="$errors->get('title')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="meeting_date" value="Meeting date *" />
        <x-text-input id="meeting_date" name="meeting_date" type="date" class="mt-1 block w-full" :value="$field('meeting_date')" required />
        <x-input-error :messages="$errors->get('meeting_date')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="meeting_time" value="Start time" />
        <x-text-input id="meeting_time" name="meeting_time" type="time" class="mt-1 block w-full" :value="$field('meeting_time')" />
        <x-input-error :messages="$errors->get('meeting_time')" class="mt-2" />
    </div>

    <div class="sm:col-span-2">
        <x-input-label for="location" value="Location / online link *" />
        <x-text-input id="location" name="location" class="mt-1 block w-full" :value="$field('location')" required maxlength="255" placeholder="Room 204 or https://meet…" />
        <x-input-error :messages="$errors->get('location')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="chairperson" value="Chairperson *" />
        <x-text-input id="chairperson" name="chairperson" class="mt-1 block w-full" :value="$field('chairperson')" required maxlength="255" />
        <x-input-error :messages="$errors->get('chairperson')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="secretary" value="Secretary (minutes taker) *" />
        <x-text-input id="secretary" name="secretary" class="mt-1 block w-full" :value="$field('secretary')" required maxlength="255" />
        <x-input-error :messages="$errors->get('secretary')" class="mt-2" />
    </div>

    <div class="sm:col-span-2">
        <x-input-label for="attendees" value="Attendees *" />
        <x-textarea-input id="attendees" name="attendees" class="mt-1 block w-full" rows="3" required placeholder="One name per line, or comma separated">{{ $field('attendees') }}</x-textarea-input>
        <x-input-error :messages="$errors->get('attendees')" class="mt-2" />
    </div>

    <div class="sm:col-span-2">
        <x-input-label for="agenda" value="Agenda *" />
        <x-textarea-input id="agenda" name="agenda" class="mt-1 block w-full" rows="4" required>{{ $field('agenda') }}</x-textarea-input>
        <x-input-error :messages="$errors->get('agenda')" class="mt-2" />
    </div>

    <div class="sm:col-span-2">
        <x-input-label for="discussion" value="Discussion *" />
        <x-textarea-input id="discussion" name="discussion" class="mt-1 block w-full" rows="6" required>{{ $field('discussion') }}</x-textarea-input>
        <x-input-error :messages="$errors->get('discussion')" class="mt-2" />
    </div>

    <div class="sm:col-span-2">
        <x-input-label for="decisions" value="Decisions *" />
        <x-textarea-input id="decisions" name="decisions" class="mt-1 block w-full" rows="4" required>{{ $field('decisions') }}</x-textarea-input>
        <x-input-error :messages="$errors->get('decisions')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="status" value="Status" />
        <select id="status" name="status" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
            <option value="draft" @selected($field('status') !== 'final')>Draft</option>
            <option value="final" @selected($field('status') === 'final')>Final (locks the minutes)</option>
        </select>
        <x-input-error :messages="$errors->get('status')" class="mt-2" />
    </div>
</div>
