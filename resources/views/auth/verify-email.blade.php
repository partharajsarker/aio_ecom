<x-guest-layout>
    @section('title', 'Email Verification')
    
    <!-- Session Status -->
    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            A new verification link has been sent to the email address you provided during registration.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="text-center mb-4">
        <i class="bi bi-envelope-check text-primary" style="font-size: 3rem;"></i>
        <h4 class="mt-3">Verify Your Email</h4>
    </div>
    
    <p class="text-center text-muted mb-4">
        Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn't receive the email, we will gladly send you another.
    </p>

    <div class="d-grid gap-2">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-primary btn-lg w-100">
                <i class="bi bi-envelope"></i> Resend Verification Email
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-secondary">
                <i class="bi bi-box-arrow-right"></i> Log Out
            </button>
        </form>
    </div>
</x-guest-layout>
