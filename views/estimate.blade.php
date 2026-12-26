<form wire:submit="calculate">
    <x-lab::quantity label="Seats at €12 each" max="20" wire:model="quantity"
        aria-describedby="estimate-{{ $this->getId() }}" />
    <button type="submit">Calculate</button>
    <div role="status" id="estimate-{{ $this->getId() }}">
        @error('quantity')
            {{ $message }}
        @else
            @if ($total !== null)
                Last estimate · €{{ $total }}
            @endif
        @enderror
    </div>
</form>
