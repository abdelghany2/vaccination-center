// Navigation component generator

/**
 * Generate sidebar navigation for admin pages
 * @param {string} role - User role (super-admin or center-admin)
 * @returns {string} - HTML string for sidebar
 */
function generateSidebar(role) {
  const superAdminLinks = [
    { href: 'dashboard.html', icon: '📊', label: 'Dashboard' },
    { href: 'cities.html', icon: '🏙️', label: 'Cities' },
    { href: 'vaccination-centers.html', icon: '🏥', label: 'Vaccination Centers' },
    { href: 'vaccines.html', icon: '💉', label: 'Vaccines' },
    { href: 'end-users.html', icon: '👥', label: 'Users' }
  ];
  
  const centerAdminLinks = [
    { href: 'reservations.html', icon: '📅', label: 'Reservations & Schedule' }
  ];
  
  const links = role === 'super-admin' ? superAdminLinks : centerAdminLinks;
  const title = role === 'super-admin' ? 'Super Admin' : 'Center Admin';
  
  return `
    <div class="sidebar-header">
      <h2 class="sidebar-title">${title}</h2>
      <p class="text-sm text-muted">Vaccination System</p>
    </div>
    <nav>
      <ul class="sidebar-nav">
        ${links.map(link => `
          <li class="sidebar-nav-item">
            <a href="${link.href}" class="sidebar-nav-link">
              <span class="sidebar-nav-icon">${link.icon}</span>
              <span>${link.label}</span>
            </a>
          </li>
        `).join('')}
        <li class="sidebar-nav-item">
          <a href="#" onclick="logout(); return false;" class="sidebar-nav-link">
            <span class="sidebar-nav-icon">🚪</span>
            <span>Logout</span>
          </a>
        </li>
      </ul>
    </nav>
  `;
}

/**
 * Generate top navbar for user pages
 * @returns {string} - HTML string for navbar
 */
function generateUserNavbar() {
  const links = [
    { href: 'home.html', icon: '🏠', label: 'Home' },
    { href: 'vaccines.html', icon: '💉', label: 'Vaccines' },
    { href: 'reservations.html', icon: '📅', label: 'My Reservations' },
    { href: 'profile.html', icon: '👤', label: 'Profile' }
  ];
  
  return `
    <div class="navbar-container">
      <a href="home.html" class="navbar-brand">
        <span class="navbar-brand-icon">💉</span>
        <span class="navbar-brand-text">Vaccination System</span>
      </a>
      <button class="navbar-toggle" aria-label="Toggle navigation">
        <span class="navbar-toggle-icon">☰</span>
      </button>
      <nav class="navbar-menu">
        <ul class="navbar-nav">
          ${links.map(link => `
            <li>
              <a href="${link.href}" class="nav-link">
                <span class="nav-link-icon">${link.icon}</span>
                <span>${link.label}</span>
              </a>
            </li>
          `).join('')}
          <li>
            <a href="#" onclick="logout(); return false;" class="nav-link nav-link-logout">
              <span class="nav-link-icon">🚪</span>
              <span>Logout</span>
            </a>
          </li>
        </ul>
      </nav>
    </div>
  `;
}

/**
 * Initialize sidebar navigation
 * @param {string} role - User role
 */
function initSidebar(role) {
  const sidebar = document.querySelector('.admin-sidebar');
  if (sidebar) {
    sidebar.innerHTML = generateSidebar(role);

    // Create Mobile Sidebar Toggle
    const mainContent = document.querySelector('.admin-main');
    if (mainContent) {
        const toggleBtn = document.createElement('button');
        toggleBtn.className = 'btn btn-secondary sidebar-toggle';
        toggleBtn.innerHTML = '<span class="sidebar-nav-icon" style="margin:0">☰</span>';
        toggleBtn.setAttribute('aria-label', 'Toggle Sidebar');
        
        // Insert before the first child of admin-main
        mainContent.insertBefore(toggleBtn, mainContent.firstChild);

        toggleBtn.addEventListener('click', (e) => {
            e.stopPropagation(); // Prevent immediate closing
            sidebar.classList.toggle('mobile-open');
        });

        // Close sidebar when clicking outside
        document.addEventListener('click', (e) => {
            if (window.innerWidth <= 768 && 
                sidebar.classList.contains('mobile-open') && 
                !sidebar.contains(e.target) && 
                !toggleBtn.contains(e.target)) {
                sidebar.classList.remove('mobile-open');
            }
        });
    }
  }
}

/**
 * Initialize user navbar
 */
function initUserNavbar() {
  const navbar = document.querySelector('.user-navbar');
  if (navbar) {
    navbar.innerHTML = generateUserNavbar();
    
    // Mobile toggle logic
    const toggleBtn = navbar.querySelector('.navbar-toggle');
    const navMenu = navbar.querySelector('.navbar-menu');
    
    if (toggleBtn && navMenu) {
      toggleBtn.addEventListener('click', () => {
        navMenu.classList.toggle('active');
      });
    }
  }
}
