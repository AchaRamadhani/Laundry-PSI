<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('partials.head')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v={{ filemtime(public_path('css/admin.css')) }}">
</head>
<body class="admin-body">
    <div class="admin-shell">
        <aside class="admin-sidebar" id="laundrySidebar">
            <a class="admin-brand" href="{{ route('dashboard') }}" aria-label="G'Laundry, dashboard">
                <img src="{{ asset('images/logo-g-laundry.png') }}" alt="Logo G'Laundry">
            </a>

            <nav class="admin-nav" aria-label="Navigasi admin">
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <x-icons.ui name="home" variant="solid" />
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('cucian.index') }}" class="{{ request()->routeIs('cucian.*') ? 'active' : '' }}">
                    <x-icons.ui name="clipboard-document-list" variant="solid" />
                    <span>Data Cucian</span>
                </a>
                <a href="{{ route('transaksi.index') }}" class="{{ request()->routeIs('transaksi.*') ? 'active' : '' }}">
                    <x-icons.ui name="shopping-cart" variant="solid" />
                    <span>Transaksi</span>
                </a>
                <a href="{{ route('update-status.index') }}" class="{{ request()->routeIs('update-status.*') ? 'active' : '' }}">
                    <x-icons.ui name="clipboard-document-check" variant="outline" />
                    <span>Update Status</span>
                </a>
                <a href="{{ route('pelanggan.index') }}" class="{{ request()->routeIs('pelanggan.*') ? 'active' : '' }}">
                    <x-icons.ui name="users" variant="solid" />
                    <span>Pelanggan</span>
                </a>
                <a href="{{ route('paket-laundry.index') }}" class="{{ request()->routeIs('paket-laundry.*') ? 'active' : '' }}">
                    <x-icons.ui name="cube" variant="solid" />
                    <span>Paket Laundry</span>
                </a>
                <a href="{{ route('segmentasi.index') }}" class="{{ request()->routeIs('segmentasi.*') ? 'active' : '' }}">
                    <x-icons.ui name="chart-pie" variant="solid" />
                    <span>Segmentasi</span>
                </a>
                <a href="{{ route('settings.index') }}" class="{{ request()->routeIs('settings.*') ? 'active' : '' }}">
                    <x-icons.ui name="cog-6-tooth" variant="solid" />
                    <span>Pengaturan</span>
                </a>
            </nav>

            <div class="admin-sidebar-bottom">
                <form method="POST" action="{{ route('logout') }}" id="adminLogoutForm">
                    @csrf
                    <button class="admin-logout" type="button" onclick="requestAdminLogout(this)">
                        <x-icons.ui name="arrow-right-end-on-rectangle" variant="outline" />
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <div class="admin-overlay" id="laundryOverlay" onclick="toggleLaundrySidebar()"></div>

        <div class="admin-workspace">
            <header class="admin-header">
                <button class="admin-menu-toggle" type="button" onclick="toggleLaundrySidebar()" aria-label="Buka menu admin" aria-expanded="false">
                    <x-icons.ui name="bars-3" variant="outline" />
                </button>

                <label class="admin-search">
                    <x-icons.ui name="magnifying-glass" variant="outline" />
                    <input type="search" placeholder="Cari pelanggan, nota, atau layanan..." aria-label="Cari pelanggan, nota, atau layanan">
                </label>

                <div class="admin-profile" role="group" aria-label="Akun admin">
                    <span class="admin-avatar" aria-hidden="true"><img src="{{ asset('images/contact-admin-illustration.png') }}" alt=""></span>
                    <span class="admin-profile-text"><strong>{{ auth()->user()->name ?? 'Admin Laundry' }}</strong><small>Administrator</small></span>
                </div>
            </header>

            <main class="admin-main">
                {{ $slot }}
            </main>
        </div>
    </div>

    <div class="logout-confirm-backdrop" id="logoutConfirmModal" hidden>
        <section class="logout-confirm-dialog" role="dialog" aria-modal="true" aria-labelledby="logoutConfirmTitle" aria-describedby="logoutConfirmDescription" tabindex="-1">
            <img class="logout-confirm-logo" src="{{ asset('images/logo-g-laundry.png') }}" alt="Logo G'Laundry">
            <h2 id="logoutConfirmTitle">Keluar dari Sistem?</h2>
            <p id="logoutConfirmDescription">Apakah Anda yakin logout dari akun<br class="logout-confirm-desktop-break"> admin G'Laundry?</p>
            <div class="logout-confirm-divider"></div>
            <div class="logout-confirm-actions">
                <button class="logout-cancel-button" type="button" onclick="closeAdminLogoutModal()">Batal</button>
                <button class="logout-accept-button" type="button" onclick="submitAdminLogout()">Ya, logout</button>
            </div>
            <div class="logout-confirm-divider logout-confirm-footer-divider"></div>
            <div class="logout-confirm-note">
                <x-icons.ui name="shield-check" variant="solid" />
                <span>Pastikan perubahan yang diperlukan sudah disimpan sebelum Anda logout.</span>
            </div>
        </section>
    </div>

    <div class="whatsapp-choice-backdrop" id="whatsappChoiceModal" hidden>
        <section class="whatsapp-choice-dialog" role="dialog" aria-modal="true" aria-labelledby="whatsappChoiceTitle" aria-describedby="whatsappChoiceDescription" tabindex="-1">
            <button class="whatsapp-choice-close" type="button" data-whatsapp-close aria-label="Tutup">&times;</button>
            <span class="whatsapp-choice-icon"><x-icons.whatsapp /></span>
            <h2 id="whatsappChoiceTitle">Pesan WhatsApp siap digunakan</h2>
            <p id="whatsappChoiceDescription">Pilih untuk membuka WhatsApp atau menyalin teks pesan.</p>
            <label class="whatsapp-choice-label" for="whatsappChoiceMessage">Teks pesan</label>
            <textarea id="whatsappChoiceMessage" rows="5" readonly></textarea>
            <div class="whatsapp-choice-actions">
                <button class="whatsapp-choice-open" type="button" data-whatsapp-open>Buka WhatsApp</button>
                <button class="whatsapp-choice-copy" type="button" data-whatsapp-copy>Salin teks pesan</button>
            </div>
            <p class="whatsapp-choice-status" id="whatsappChoiceStatus" role="status" aria-live="polite"></p>
        </section>
    </div>

    @persist('toast')
        <flux:toast.group>
            <flux:toast />
        </flux:toast.group>
    @endpersist

    @fluxScripts

    <script src="{{ asset('js/admin-dropdowns.js') }}?v={{ filemtime(public_path('js/admin-dropdowns.js')) }}"></script>
    <script src="{{ asset('js/admin-form-validation.js') }}?v={{ filemtime(public_path('js/admin-form-validation.js')) }}"></script>
    <script src="{{ asset('js/admin-whatsapp-choice.js') }}?v={{ filemtime(public_path('js/admin-whatsapp-choice.js')) }}"></script>

    <script>
        let logoutTriggerButton = null;

        function requestAdminLogout(button) {
            try {
                if (localStorage.getItem('g-laundry-confirm-logout') === 'false') {
                    document.getElementById('adminLogoutForm').requestSubmit();
                    return;
                }
            } catch (error) {
                // Show the dialog if browser storage is unavailable.
            }

            logoutTriggerButton = button;
            const modal = document.getElementById('logoutConfirmModal');
            modal.hidden = false;
            document.body.classList.add('logout-modal-open');
            modal.querySelector('.logout-cancel-button').focus();
        }

        function closeAdminLogoutModal() {
            const modal = document.getElementById('logoutConfirmModal');
            modal.hidden = true;
            document.body.classList.remove('logout-modal-open');
            logoutTriggerButton?.focus();
        }

        function submitAdminLogout() {
            document.getElementById('adminLogoutForm').requestSubmit();
        }

        document.getElementById('logoutConfirmModal').addEventListener('click', (event) => {
            if (event.target === event.currentTarget) closeAdminLogoutModal();
        });

        document.addEventListener('keydown', (event) => {
            const modal = document.getElementById('logoutConfirmModal');
            if (modal.hidden) return;

            if (event.key === 'Escape') {
                closeAdminLogoutModal();
                return;
            }

            if (event.key === 'Tab') {
                const focusable = [...modal.querySelectorAll('button:not([disabled])')];
                const first = focusable[0];
                const last = focusable[focusable.length - 1];

                if (event.shiftKey && document.activeElement === first) {
                    event.preventDefault();
                    last.focus();
                } else if (!event.shiftKey && document.activeElement === last) {
                    event.preventDefault();
                    first.focus();
                }
            }
        });

        function toggleLaundrySidebar() {
            const sidebar = document.getElementById('laundrySidebar');
            const overlay = document.getElementById('laundryOverlay');
            const toggle = document.querySelector('.admin-menu-toggle');
            const isOpen = sidebar.classList.toggle('open');
            overlay.classList.toggle('show', isOpen);
            toggle?.setAttribute('aria-expanded', String(isOpen));
        }
    </script>
</body>
</html>
