<nav class="admin-nav">
    <p>MeepleMatchups Admin Portal</p>
    <a href="/admin/dashboard" class="<?= e(url_path_matches('/admin/dashboard') ? 'active' : '') ?>">Dashboard</a>
    <a href="/admin/members" class="<?= e(url_path_matches('/admin/members') ? 'active' : '') ?>">Member Data</a>
    <a href="/admin/venues" class="<?= e(url_path_matches('/admin/venues') ? 'active' : '') ?>">Venue Listings</a>
    <a href="/admin/logout">Log Out</a>
</nav>