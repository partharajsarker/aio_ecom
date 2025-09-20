<x-guest-layout>
    @section('title', 'Register')
    
    <h4 class="text-center mb-4">Create Account</h4>
    <p class="text-center text-muted mb-4">Join our marketplace today</p>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="mb-3">
            <label for="name" class="form-label">Full Name</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" 
                       name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                       placeholder="Enter your full name">
            </div>
            @error('name')
                <div class="invalid-feedback d-block">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- Email Address -->
        <div class="mb-3">
            <label for="email" class="form-label">Email Address</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" 
                       name="email" value="{{ old('email') }}" required autocomplete="username"
                       placeholder="Enter your email">
            </div>
            @error('email')
                <div class="invalid-feedback d-block">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" 
                       name="password" required autocomplete="new-password"
                       placeholder="Enter your password">
            </div>
            @error('password')
                <div class="invalid-feedback d-block">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="mb-3">
            <label for="password_confirmation" class="form-label">Confirm Password</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                <input id="password_confirmation" type="password" class="form-control @error('password_confirmation') is-invalid @enderror" 
                       name="password_confirmation" required autocomplete="new-password"
                       placeholder="Confirm your password">
            </div>
            @error('password_confirmation')
                <div class="invalid-feedback d-block">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- Role Selection -->
        <div class="mb-3">
            <label for="role" class="form-label">Account Type</label>
            <select id="role" name="role" class="form-select @error('role') is-invalid @enderror" required>
                <option value="">Select account type</option>
                <option value="customer" {{ old('role') === 'customer' ? 'selected' : '' }}>Customer - Shop products</option>
                <option value="vendor" {{ old('role') === 'vendor' ? 'selected' : '' }}>Vendor - Sell products</option>
            </select>
            @error('role')
                <div class="invalid-feedback d-block">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <!-- Submit Button -->
        <div class="d-grid">
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="bi bi-person-plus"></i> Create Account
            </button>
        </div>

        <hr class="my-4">
        <div class="text-center">
            <p class="mb-0">Already have an account? 
                <a href="{{ route('login') }}" class="text-decoration-none">Sign in here</a>
            </p>
        </div>
    </form>
</x-guest-layout>
