<header class="mp-header">
<div class="mp-header-inner">
<div class="mp-search-wrap">
<svg class="mp-search-icon" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M15.5 14h-.79l-.28-.27A6.471 6.471 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
<input type="text" id="topSearchInput" class="mp-search-input" placeholder="Cari pulsa, data, game, aksesoris..." oninput="handleTopSearch(this.value)"/>
</div>
<div class="mp-header-right">
<button class="mp-icon-btn" onclick="openModal('helpModal')" title="Cara Order" type="button"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 17h-2v-2h2v2zm2.07-7.75-.9.92C13.45 12.9 13 13.5 13 15h-2v-.5c0-1.1.45-2.1 1.17-2.83l1.24-1.26c.37-.36.59-.86.59-1.41 0-1.1-.9-2-2-2s-2 .9-2 2H8c0-2.21 1.79-4 4-4s4 1.79 4 4c0 .88-.36 1.68-.93 2.25z"/></svg></button>
<?php if (isset($_SESSION['user_id'])): ?>
<a class="mp-user-pill" href="user/dashboard.php" title="Dashboard Member">
<svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/></svg>
<span><?= htmlspecialchars($_SESSION['user_name']) ?></span>
</a>
<a class="mp-icon-btn" href="user/logout.php" title="Keluar"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M17 7l-1.41 1.41L18.17 11H8v2h10.17l-2.58 2.58L17 17l5-5zM4 5h8V3H4c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h8v-2H4V5z"/></svg></a>
<?php else: ?>
<a class="mp-rd-guest-link" href="user/login.php" title="Login / Daftar Member">
<svg class="mp-rd-logo" width="34" height="24" viewBox="0 0 38 26" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="RD">
<rect x="1" y="1" width="36" height="24" rx="7" fill="#fff7ed" stroke="#ea580c" stroke-width="1.8"/>
<text x="19" y="17.5" text-anchor="middle" fill="#ea580c" font-family="system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif" font-size="12.5" font-weight="900" letter-spacing="0.6">RD</text>
</svg>
</a>
<?php endif; ?>
</div>
</div>
</header>
