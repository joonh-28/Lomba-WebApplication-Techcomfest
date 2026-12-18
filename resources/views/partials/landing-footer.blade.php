<!-- Footer -->
<footer class="footer" id="kontak" role="contentinfo">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="{{ route('home') }}" class="logo footer-logo" aria-label="FlavorLand - Beranda">
                    <span class="footer-logo-flavor">flavor</span><span class="footer-logo-land">Land</span>
                </a>
                <p class="footer-tagline">Platform pemesanan makanan online untuk food court modern. Cepat, aman, dan tanpa antri.</p>
            </div>
                <div class="footer-nav-col">
                    <h4 class="footer-nav-title">Bantuan</h4>
                    <ul>
                        <li><a href="{{ route('customer.about') }}">Tentang Kami</a></li>
                        <li><a href="{{ route('customer.faq') }}">FAQ</a></li>
                        <li><a href="{{ route('customer.contact') }}">Kontak</a></li>
                    </ul>
                </div>
                <div class="footer-nav-col">
                    <h4 class="footer-nav-title">Mitra</h4>
                    <ul>
                        <li><a href="{{ route('login') }}">Login Admin</a></li>
                        <li><a href="{{ route('customer.contact') }}">Daftarkan Foodcourt</a></li>
                    </ul>
                </div>
        </div>

    </div>
</footer>
