// Utility functions for the vanilla app

/**
 * Get query parameter from URL
 * @param {string} name - Parameter name
 * @returns {string|null} - Parameter value or null
 */
function getQueryParam(name) {
  const urlParams = new URLSearchParams(window.location.search);
  return urlParams.get(name);
}

/**
 * Format date to readable string
 * @param {string} dateString - Date string
 * @returns {string} - Formatted date
 */
function formatDate(dateString) {
  const date = new Date(dateString);
  const options = { year: 'numeric', month: 'long', day: 'numeric' };
  return date.toLocaleDateString('en-US', options);
}

/**
 * Show alert message
 * @param {string} message - Alert message
 * @param {string} type - Alert type (info, success, warning, error)
 */
function showAlert(message, type = 'info') {
  const alertContainer = document.getElementById('alert-container');
  if (!alertContainer) return;
  
  const alertDiv = document.createElement('div');
  alertDiv.className = `alert alert-${type}`;
  alertDiv.innerHTML = `
    <div class="alert-content">
      <p class="alert-description">${message}</p>
    </div>
  `;
  
  alertContainer.appendChild(alertDiv);
  
  // Auto-remove after 5 seconds
  setTimeout(() => {
    alertDiv.remove();
  }, 5000);
}

/**
 * Basic form validation
 * @param {string} formId - Form element ID
 * @returns {boolean} - True if valid, false otherwise
 */
function validateForm(formId) {
  const form = document.getElementById(formId);
  if (!form) return false;
  
  const inputs = form.querySelectorAll('input[required], select[required], textarea[required]');
  let isValid = true;
  
  inputs.forEach(input => {
    if (!input.value.trim()) {
      isValid = false;
      input.classList.add('error');
    } else {
      input.classList.remove('error');
    }
  });
  
  return isValid;
}

/**
 * Navigate to a page
 * @param {string} path - Relative path to navigate to
 */
function navigateTo(path) {
  window.location.href = path;
}

/**
 * Get current page name from URL
 * @returns {string} - Current page name
 */
function getCurrentPage() {
  const path = window.location.pathname;
  const page = path.split('/').pop() || 'index.html';
  return page.replace('.html', '');
}

/**
 * Set active navigation link
 * @param {string} currentPage - Current page name
 */
function setActiveNavLink(currentPage) {
  const navLinks = document.querySelectorAll('.nav-link, .sidebar-nav-link');
  navLinks.forEach(link => {
    const href = link.getAttribute('href');
    if (href && href.includes(currentPage)) {
      link.classList.add('nav-link-active', 'sidebar-nav-link-active');
    }
  });
}

/**
 * Simulate logout (clear session and redirect)
 */
function logout() {
  // Clear any stored session data
  localStorage.clear();
  sessionStorage.clear();
  
  // Redirect to login page
  navigateTo('../auth/login.html');
}

/**
 * Handle form submission with preventDefault
 * @param {string} formId - Form element ID
 * @param {Function} callback - Callback function to execute on submit
 */
function handleFormSubmit(formId, callback) {
  const form = document.getElementById(formId);
  if (!form) return;
  
  form.addEventListener('submit', (e) => {
    e.preventDefault();
    if (validateForm(formId)) {
      callback(e);
    }
  });
}

/**
 * Create HTML element with classes and content
 * @param {string} tag - HTML tag name
 * @param {string|string[]} classes - Class name(s)
 * @param {string} content - Inner HTML content
 * @returns {HTMLElement} - Created element
 */
function createElement(tag, classes = '', content = '') {
  const element = document.createElement(tag);
  if (classes) {
    const classList = Array.isArray(classes) ? classes : [classes];
    element.classList.add(...classList);
  }
  if (content) {
    element.innerHTML = content;
  }
  return element;
}

/**
 * Render table from data
 * @param {string} containerId - Container element ID
 * @param {Array} data - Data array
 * @param {Array} columns - Column definitions
 */
function renderTable(containerId, data, columns) {
  const container = document.getElementById(containerId);
  if (!container) return;
  
  let tableHTML = `
    <div class="table-container">
      <table class="table">
        <thead class="table-header">
          <tr>
            ${columns.map(col => `<th class="table-header-cell">${col.label}</th>`).join('')}
          </tr>
        </thead>
        <tbody class="table-body">
  `;
  
  if (data.length === 0) {
    tableHTML += `
      <tr class="table-row">
        <td class="table-cell" colspan="${columns.length}">
          <div class="empty-state">
            <p class="empty-state-description">No data available</p>
          </div>
        </td>
      </tr>
    `;
  } else {
    data.forEach(item => {
      tableHTML += '<tr class="table-row">';
      columns.forEach(col => {
        const value = col.render ? col.render(item) : item[col.key];
        tableHTML += `<td class="table-cell" data-label="${col.label}">${value}</td>`;
      });
      tableHTML += '</tr>';
    });
  }
  
  tableHTML += `
        </tbody>
      </table>
    </div>
  `;
  
  container.innerHTML = tableHTML;
}

/**
 * Initialize page - set active nav and run page-specific init
 */
function initPage() {
  const currentPage = getCurrentPage();
  setActiveNavLink(currentPage);
}

// Run init when DOM is loaded
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initPage);
} else {
  initPage();
}
