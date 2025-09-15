<div>
    <form wire:submit="submitForm">
        <div>
            <label for="name">Name:</label>
            <input type="text" wire:model="name" placeholder="Your name">
            {{-- @error('name')
                <span class="error">{{ $message }}</span>
            @enderror --}}
        </div>

        <div>
            <label for="email">Email: </label>
            <input type="email" wire:model="email" placeholder="Your email">
            {{-- @error('email')
                <span class="error">{{ $message }}</span>
            @enderror --}}
        </div>

        <div class="mt-3">
            <button class="btn btn-info px-4" type="submit">Submit</button>
        </div>
    </form>

    <hr>

    <p>Name: {{ $name }}</p>
    <p>Email: {{ $email }}</p>

</div>
