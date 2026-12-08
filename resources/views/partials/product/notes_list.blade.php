@foreach($notes as $note)
<div class="p-2 border-bottom">
    <p class="mb-1 fs-14">{{ $note->getTranslation('description') }}</p>
    <button type="button" class="btn btn-xs btn-primary" onclick="addNote({{ $note->id }}, '{{ $note->note_type }}')">
        {{ translate('Select') }}
    </button>
    <textarea id="note_description_{{ $note->id }}" class="d-none">{{ $note->getTranslation('description') }}</textarea>
</div>
@endforeach
