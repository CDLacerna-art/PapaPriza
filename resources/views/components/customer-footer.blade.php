<footer class="site-footer">
    <p class="footer-brand"><strong>PapaPriza</strong> — Good food is better when shared.</p>
    <nav class="footer-nav" aria-label="Footer">
        <a href="{{ url('/') }}">Home</a>
        <a href="{{ url('/menu') }}">Menu</a>
        <a href="{{ url('/contact') }}">Contact</a>
        @auth
            @if (strtolower((string) Auth::user()->email) !== strtolower((string) config('app.admin_email')))
                <a href="{{ route('customer.orders') }}">My Orders</a>
            @endif
        @else
            <a href="{{ route('customer.login') }}">Customer Login</a>
        @endauth
    </nav>
    <p class="footer-copy">&copy; 2026 PapaPriza. Pizza made with love.</p>
</footer>
