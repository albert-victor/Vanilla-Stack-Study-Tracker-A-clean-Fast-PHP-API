// frontend/script.js

/**
 * VANILLA JAVASCRIPT APPLICATION LOGIC
 * Hii ndio sehemu ya mbele (Frontend). Inawasiliana na PHP API yetu kupitia 'fetch()'
 * na kusimamia jinsi user anavyoona na kutumia mfumo.
 *
 * Mbinu: Tunatumia Single Page Application (SPA) - kubadilisha tu sections (auth/dashboard)
 * na DOM manipulation.
 */

// --- CONFIGURATION ---
const API_BASE_URL = 'http://localhost/php_study_tracker/api/index.php'; // BADILISHA HII KU-MATCH PATH YAKO
const TOPICS_ENDPOINT = `${API_BASE_URL}?route=topics`;
const USER_ENDPOINT = `${API_BASE_URL}?route=user`;

// --- GLOBAL STATE ---
let USER_TOKEN = localStorage.getItem('api_token');
let USER_NAME = localStorage.getItem('user_name');
let USER_ID = localStorage.getItem('user_id');

// --- DOM ELEMENTS ---
const appContainer = document.getElementById('app-container');
const authPage = document.getElementById('auth-page');
const dashboardPage = document.getElementById('dashboard-page');
const authMessage = document.getElementById('auth-message');
const dashboardMessage = document.getElementById('dashboard-message');

// Forms & Inputs
const loginForm = document.getElementById('login-form');
const registerForm = document.getElementById('register-form');
const topicForm = document.getElementById('topic-form');
const topicModal = document.getElementById('topic-modal');
const modalTitle = document.getElementById('modal-title');
const topicIdInput = document.getElementById('topic-id');
const topicTitleInput = document.getElementById('topic-title');
const topicDescriptionInput = document.getElementById('topic-description');
const topicStatusSelect = document.getElementById('topic-status');
const topicsListContainer = document.getElementById('topics-list');
const noTopicsMessage = document.getElementById('no-topics-message');

// Buttons & Spinners
const showRegisterBtn = document.getElementById('show-register-btn');
const showLoginBtn = document.getElementById('show-login-btn');
const addTopicBtn = document.getElementById('add-topic-btn');
const logoutBtn = document.getElementById('logout-btn');
const closeBtns = document.querySelectorAll('.close-btn');

// --- HELPER FUNCTIONS ---

/**
 * Displays a feedback message (success or error) in the specified box.
 * @param {HTMLElement} box The message container element.
 * @param {string} message The text to display.
 * @param {string} type 'success' or 'error'.
 */
function showMessage(box, message, type) {
    box.textContent = message;
    box.className = `message-box show message-${type}`;
    // Hii ni kwa ajili ya smooth fade out.
    setTimeout(() => {
        box.className = 'message-box';
        // After transition, ensure it's fully hidden and padding is removed
        setTimeout(() => box.textContent = '', 400);
    }, 5000);
}

/**
 * Sets the visibility of a spinner.
 * @param {string} id The id of the spinner element.
 * @param {boolean} show True to show, false to hide.
 */
function toggleSpinner(id, show) {
    document.getElementById(id).style.display = show ? 'block' : 'none';
}

/**
 * Handles the application's view state (Auth vs. Dashboard).
 */
function checkAuthAndRender() {
    if (USER_TOKEN && USER_NAME) {
        // User is logged in.
        authPage.style.display = 'none';
        dashboardPage.style.display = 'block';
        document.getElementById('user-name-display').textContent = USER_NAME;
        fetchTopics();
    } else {
        // User is logged out.
        dashboardPage.style.display = 'none';
        authPage.style.display = 'block';
        // Ensure we are on the login form by default
        loginForm.style.display = 'block';
        registerForm.style.display = 'none';
    }
}

// --- API COMMUNICATION ---

/**
 * Generic function to make an API call.
 * @param {string} url The full API endpoint URL.
 * @param {string} method The HTTP method (GET, POST, PUT, DELETE).
 * @param {object} data The request body data (for POST/PUT).
 * @returns {Promise<object>} The JSON response data.
 */
async function apiCall(url, method = 'GET', data = null) {
    const headers = {
        'Content-Type': 'application/json'
    };

    // Tunasoma token kutoka kwenye state (iliyotoka localStorage) na kuiweka kwenye header.
    if (USER_TOKEN) {
        headers['Authorization'] = `Bearer ${USER_TOKEN}`;
    }

    const config = {
        method: method,
        headers: headers,
        // Only include body for methods that expect one.
        body: data ? JSON.stringify(data) : null
    };

    try {
        const response = await fetch(url, config);
        const responseData = await response.json();

        if (response.ok) {
            return { success: true, data: responseData };
        } else {
            // Handle HTTP errors, especially 401 (Unauthorized)
            if (response.status === 401 && url !== `${USER_ENDPOINT}&action=login`) {
                // If token fails on a protected route, force logout.
                handleLogout(false); // don't notify
                showMessage(dashboardMessage, 'Your session expired. Please log in again.', 'error');
                return { success: false, data: { message: 'Session expired' } };
            }
            return { success: false, data: responseData };
        }
    } catch (error) {
        console.error('API Call Error:', error);
        return { success: false, data: { message: 'Network error or server unreachable.' } };
    }
}

// --- AUTHENTICATION HANDLERS ---

/**
 * Handles user login form submission.
 */
async function handleLogin(e) {
    e.preventDefault();
    toggleSpinner('login-spinner', true);
    const email = document.getElementById('login-email').value.trim();
    const password = document.getElementById('login-password').value.trim();

    if (!email || !password) {
        showMessage(authMessage, 'Please fill in both fields.', 'error');
        toggleSpinner('login-spinner', false);
        return;
    }

    const result = await apiCall(`${USER_ENDPOINT}&action=login`, 'POST', { email, password });
    toggleSpinner('login-spinner', false);

    if (result.success) {
        const data = result.data.data;
        // Hapa tunahifadhi token na jina kwenye kioo cha user ili iweze kutumika kwenye API calls zijazo.
        USER_TOKEN = data.token;
        USER_NAME = data.user_name;
        USER_ID = data.user_id;
        localStorage.setItem('api_token', USER_TOKEN);
        localStorage.setItem('user_name', USER_NAME);
        localStorage.setItem('user_id', USER_ID);
        showMessage(authMessage, result.data.message, 'success');
        checkAuthAndRender();
        loginForm.reset();
    } else {
        showMessage(authMessage, result.data.message || 'Login failed.', 'error');
    }
}

/**
 * Handles user registration form submission.
 */
async function handleRegister(e) {
    e.preventDefault();
    toggleSpinner('register-spinner', true);
    const name = document.getElementById('register-name').value.trim();
    const email = document.getElementById('register-email').value.trim();
    const password = document.getElementById('register-password').value.trim();

    if (!name || !email || !password) {
        showMessage(authMessage, 'Please fill in all fields.', 'error');
        toggleSpinner('register-spinner', false);
        return;
    }

    const result = await apiCall(`${USER_ENDPOINT}&action=register`, 'POST', { name, email, password });
    toggleSpinner('register-spinner', false);

    if (result.success) {
        showMessage(authMessage, result.data.message, 'success');
        // Switch back to login form
        showLoginBtn.click();
    } else {
        showMessage(authMessage, result.data.message || 'Registration failed.', 'error');
    }
}

/**
 * Handles user logout.
 * @param {boolean} notifyToServer Whether to notify the API to clear the token (for active logout).
 */
async function handleLogout(notifyToServer = true) {
    if (notifyToServer) {
        // Tuma ombi la ku-clear token kwenye database
        await apiCall(`${USER_ENDPOINT}&action=logout`, 'POST');
    }

    // Clear local state
    USER_TOKEN = null;
    USER_NAME = null;
    USER_ID = null;
    localStorage.removeItem('api_token');
    localStorage.removeItem('user_name');
    localStorage.removeItem('user_id');

    // Switch view
    checkAuthAndRender();
    if (notifyToServer) {
        showMessage(authMessage, 'You have been logged out.', 'success');
    }
}

// --- TOPICS CRUD HANDLERS ---

/**
 * Fetches all study topics for the logged-in user.
 */
async function fetchTopics() {
    toggleSpinner('topics-spinner', true);
    const result = await apiCall(TOPICS_ENDPOINT, 'GET');
    toggleSpinner('topics-spinner', false);

    topicsListContainer.innerHTML = ''; // Clear previous list

    if (result.success) {
        const topics = result.data.data.topics || [];
        if (topics.length === 0) {
            noTopicsMessage.style.display = 'block';
            topicsListContainer.appendChild(noTopicsMessage);
        } else {
            noTopicsMessage.style.display = 'none';
            topics.forEach(topic => {
                topicsListContainer.appendChild(createTopicCard(topic));
            });
        }
    } else {
        showMessage(dashboardMessage, result.data.message || 'Failed to fetch topics.', 'error');
    }
}

/**
 * Creates the HTML element for a single topic card.
 * @param {object} topic The topic data object.
 * @returns {HTMLElement} The created card element.
 */
function createTopicCard(topic) {
    const card = document.createElement('div');
    card.className = 'topic-card';
    card.setAttribute('data-id', topic.id);

    // Kulingana na status, tunaweka rangi tofauti.
    const statusClass = topic.status.toLowerCase().replace(' ', '-');

    card.innerHTML = `
        <div class="card-content">
            <h4 class="card-title">${topic.title}</h4>
            <p class="card-description">${topic.description || 'No description provided.'}</p>
        </div>
        <div class="card-footer">
            <span class="topic-status status-${statusClass}">${topic.status}</span>
            <div class="topic-actions">
                <button class="btn btn-secondary edit-btn" data-id="${topic.id}">Edit</button>
                <button class="btn btn-danger delete-btn" data-id="${topic.id}">Delete</button>
            </div>
        </div>
    `;

    // Attach event listeners to the buttons inside the card
    card.querySelector('.edit-btn').addEventListener('click', () => openModalForEdit(topic));
    card.querySelector('.delete-btn').addEventListener('click', () => handleDelete(topic.id, topic.title));

    return card;
}

/**
 * Opens the modal and prepares it for either creating a new topic or editing an existing one.
 * @param {object|null} topic Optional topic object for editing.
 */
function openModalForEdit(topic = null) {
    topicForm.reset(); // Safisha form kwanza.
    document.getElementById('modal-spinner').style.display = 'none';

    if (topic) {
        // EDIT Mode
        modalTitle.textContent = 'Edit Study Topic';
        topicIdInput.value = topic.id;
        topicTitleInput.value = topic.title;
        topicDescriptionInput.value = topic.description;
        topicStatusSelect.value = topic.status;
        document.getElementById('modal-submit-btn').textContent = 'Update Topic';
    } else {
        // CREATE Mode
        modalTitle.textContent = 'Add New Topic';
        topicIdInput.value = '';
        document.getElementById('modal-submit-btn').textContent = 'Save Topic';
    }

    topicModal.style.display = 'flex';
    // Smooth transition: Wait a tick before adding the 'open' class
    setTimeout(() => topicModal.classList.add('open'), 10);
}

/**
 * Handles the submission of the Create/Edit topic form.
 */
async function handleTopicSubmit(e) {
    e.preventDefault();
    toggleSpinner('modal-spinner', true);

    const id = topicIdInput.value;
    const title = topicTitleInput.value.trim();
    const description = topicDescriptionInput.value.trim();
    const status = topicStatusSelect.value;

    const method = id ? 'PUT' : 'POST'; // If ID exists, it's an update (PUT).
    const url = id ? `${TOPICS_ENDPOINT}&id=${id}` : TOPICS_ENDPOINT;

    const payload = { title, description, status };

    const result = await apiCall(url, method, payload);
    toggleSpinner('modal-spinner', false);

    if (result.success) {
        showMessage(dashboardMessage, result.data.message, 'success');
        closeModal();
        fetchTopics(); // Refresh the list
    } else {
        showMessage(dashboardMessage, result.data.message || 'Operation failed.', 'error');
    }
}

/**
 * Handles deleting a topic.
 * @param {number} id The ID of the topic to delete.
 * @param {string} title The title for confirmation message.
 */
async function handleDelete(id, title) {
    if (!confirm(`Are you sure you want to delete the topic: "${title}"?`)) {
        return;
    }

    // Temporary: disable all buttons to prevent double-click
    const actions = document.querySelectorAll('.topic-actions button');
    actions.forEach(btn => btn.disabled = true);

    const result = await apiCall(`${TOPICS_ENDPOINT}&id=${id}`, 'DELETE');

    // Re-enable buttons
    actions.forEach(btn => btn.disabled = false);

    if (result.success) {
        showMessage(dashboardMessage, result.data.message, 'success');
        // Remove card from DOM immediately for a smooth experience
        document.querySelector(`.topic-card[data-id="${id}"]`).remove();
        // Check if list is empty after deletion
        if (topicsListContainer.children.length === 0 || (topicsListContainer.children.length === 1 && topicsListContainer.children[0].id === 'no-topics-message')) {
            noTopicsMessage.style.display = 'block';
            topicsListContainer.appendChild(noTopicsMessage);
        }
    } else {
        showMessage(dashboardMessage, result.data.message || 'Deletion failed.', 'error');
    }
}


/**
 * Closes the modal with a smooth transition.
 */
function closeModal() {
    topicModal.classList.remove('open');
    setTimeout(() => {
        topicModal.style.display = 'none';
        topicForm.reset(); // Reset form state
    }, 300); // Match CSS transition time
}

// --- EVENT LISTENERS ---

// Auth Page Listeners
loginForm.addEventListener('submit', handleLogin);
registerForm.addEventListener('submit', handleRegister);
showRegisterBtn.addEventListener('click', (e) => {
    e.preventDefault();
    loginForm.style.display = 'none';
    registerForm.style.display = 'block';
    authMessage.className = 'message-box'; // Clear message box
});
showLoginBtn.addEventListener('click', (e) => {
    e.preventDefault();
    registerForm.style.display = 'none';
    loginForm.style.display = 'block';
    authMessage.className = 'message-box'; // Clear message box
});

// Dashboard Listeners
logoutBtn.addEventListener('click', () => handleLogout(true));
addTopicBtn.addEventListener('click', () => openModalForEdit(null));

// Modal Listeners
topicForm.addEventListener('submit', handleTopicSubmit);
closeBtns.forEach(btn => btn.addEventListener('click', closeModal));
topicModal.addEventListener('click', (e) => {
    // Close modal if user clicks on the backdrop (not the content)
    if (e.target === topicModal) {
        closeModal();
    }
});


// --- INITIALIZATION ---
document.addEventListener('DOMContentLoaded', checkAuthAndRender);

// ... ndani ya frontend/script.js

// --- DARK MODE TOGGLE (New Feature) ---
const themeToggleBtn = document.getElementById('theme-toggle');
const body = document.body;

function toggleTheme() {
    body.classList.toggle('dark-mode');
    const isDarkMode = body.classList.contains('dark-mode');
    localStorage.setItem('dark-mode', isDarkMode);

    // Change icon based on mode
    themeToggleBtn.querySelector('i').className = isDarkMode ? 'fas fa-sun' : 'fas fa-moon';
}

themeToggleBtn.addEventListener('click', toggleTheme);

// Load saved preference
if (localStorage.getItem('dark-mode') === 'true') {
    toggleTheme(); // Call once to apply the theme
}

// ... end of script.js

/**
 * Summary: The main application file. It uses `localStorage` to manage the session token
 * and name, a central `apiCall` function to communicate securely with the PHP backend
 * using the Bearer token, and functions to smoothly manage the Auth and Dashboard views
 * and the CRUD operations for study topics.
 */
