<form wire:submit="save" x-data
      x-on:digest-updated="$nextTick(() => { if (document.activeElement === document.body) $refs.submit.focus() })">
    <label for="digest-{{ $this->getId() }}">Email digest</label>
    <select id="digest-{{ $this->getId() }}" wire:model="digest"
            aria-describedby="feedback-{{ $this->getId() }}">
        <option value="daily">Daily</option>
        <option value="weekly">Weekly</option>
        <option value="off">Off</option>
    </select>
    <button x-ref="submit" type="submit">Save preference</button>
    <span role="status" id="feedback-{{ $this->getId() }}">
        @error('digest') {{ $message }} @else
            @if(session()->has('lab.digest')) Saved for this session · {{ session('lab.digest') }} @endif
        @enderror
    </span>
</form>
