{{-- Shared fields, used by both the create and edit pages. --}}
<div class="form-group">
    <label for="name">Full Name</label>

    <input
        type="text"
        name="name"
        id="name"
        value="{{ old('name', $user->name ?? '') }}"
        required
    >

    @error('name')
        <p class="error-text">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
    <label for="email">Email Address</label>

    <input
        type="email"
        name="email"
        id="email"
        value="{{ old('email', $user->email ?? '') }}"
        required
    >

    @error('email')
        <p class="error-text">{{ $message }}</p>
    @enderror
</div>

@if (!isset($user))

    <div class="form-group">
        <label for="password">Initial Password</label>

        <input
            type="password"
            name="password"
            id="password"
            minlength="12"
            autocomplete="new-password"
            required
        >

        @error('password')
            <p class="error-text">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label for="password_confirmation">
            Confirm Password
        </label>

        <input
            type="password"
            name="password_confirmation"
            id="password_confirmation"
            minlength="12"
            autocomplete="new-password"
            required
        >
    </div>

@endif

<div class="form-group">
    <label for="role">User Role</label>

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
        <p class="error-text">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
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
        <p class="error-text">{{ $message }}</p>
    @enderror
</div>
