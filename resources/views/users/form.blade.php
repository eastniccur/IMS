<div>
    <label for="name">Full Name</label>
    <br>

    <input
        type="text"
        name="name"
        id="name"
        value="{{ old('name', $user->name ?? '') }}"
        required
    >

    @error('name')
        <p style="color: red;">{{ $message }}</p>
    @enderror
</div>

<br>

<div>
    <label for="email">Email Address</label>
    <br>

    <input
        type="email"
        name="email"
        id="email"
        value="{{ old('email', $user->email ?? '') }}"
        required
    >

    @error('email')
        <p style="color: red;">{{ $message }}</p>
    @enderror
</div>

<br>

@if (!isset($user))

    <div>
        <label for="password">Initial Password</label>
        <br>

        <input
            type="password"
            name="password"
            id="password"
            minlength="12"
            autocomplete="new-password"
            required
        >

        @error('password')
            <p style="color: red;">{{ $message }}</p>
        @enderror
    </div>

    <br>

    <div>
        <label for="password_confirmation">
            Confirm Password
        </label>

        <br>

        <input
            type="password"
            name="password_confirmation"
            id="password_confirmation"
            minlength="12"
            autocomplete="new-password"
            required
        >
    </div>

    <br>

@endif

<div>
    <label for="role">Employee Role</label>
    <br>

    <select name="role" id="role" required>

        <option value="">Select Role</option>

        @foreach ($roles as $role)

            <option
                value="{{ $role->name }}"
                @selected(
                    old(
                        'role',
                        isset($user)
                            ? $user->getRoleNames()->first()
                            : ''
                    ) === $role->name
                )
            >
                {{ $role->name }}
            </option>

        @endforeach

    </select>

    @error('role')
        <p style="color: red;">{{ $message }}</p>
    @enderror
</div>

<br>

<div>
    <label for="is_active">Account Status</label>

    <select name="is_active" id="is_active">

        <option
            value="1"
            @selected(old('is_active', $user->is_active ?? true) == 1)
        >
            Active
        </option>

        <option
            value="0"
            @selected(old('is_active', $user->is_active ?? true) == 0)
        >
            Inactive
        </option>

    </select>

    @error('is_active')
        <p style="color: red;">{{ $message }}</p>
    @enderror
</div>

<br>