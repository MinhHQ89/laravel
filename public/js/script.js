/**
 * CRUD Application - Main Script (Laravel Version)
 * 
 * This script handles all client-side functionality for the users CRUD:
 * - Form validation and submission
 * - AJAX communication with Laravel backend
 * - Table rendering and updates
 * - Modal management for confirmations
 * - Notification system for user feedback
 * 
 * Key Features:
 * - Single-page application (SPA) behavior
 * - Real-time form validation
 * - Responsive UI interactions
 * - Error handling and user feedback
 * 
 * Architecture:
 * - Modular function organization
 * - Event-driven programming
 * - Async/await for AJAX calls
 * - Laravel CSRF token integration
 * 
 * IMPORTANT: API Base URL Configuration
 * - Uses window.API_BASE_URL from Laravel layout
 * - Automatically handles subdirectory setups
 * - CSRF token from window.CSRF_TOKEN
 * - No hardcoded URLs for flexibility
 */

// ========================================
// GLOBAL VARIABLES
// ========================================
let isEditing = false;
let currentUserId = null;

// ========================================
// DOM ELEMENTS
// ========================================
let userForm, userIdInput, nameInput, emailInput, phoneInput;
let submitBtn, clearBtn, usersTableBody;
let confirmModal, confirmMessage, confirmYes, confirmNo;
let notification;

// ========================================
// INITIALIZATION
// ========================================

// Initialize when page is fully loaded
document.addEventListener('DOMContentLoaded', function() {
    getElements();
    loadUsers();
    setupEventListeners();
});

// ========================================
// UTILITY FUNCTIONS
// ========================================

// Get all required HTML elements
function getElements() {
    userForm = document.getElementById('userForm');
    userIdInput = document.getElementById('userId');
    nameInput = document.getElementById('name');
    emailInput = document.getElementById('email');
    phoneInput = document.getElementById('phone');
    submitBtn = document.getElementById('submitBtn');
    clearBtn = document.getElementById('clearBtn');
    usersTableBody = document.getElementById('usersTableBody');
    confirmModal = document.getElementById('confirmModal');
    confirmMessage = document.getElementById('confirmMessage');
    confirmYes = document.getElementById('confirmYes');
    confirmNo = document.getElementById('confirmNo');
    notification = document.getElementById('notification');
}

// Setup event listeners
function setupEventListeners() {
    // Form submit event
    userForm.addEventListener('submit', handleFormSubmit);
    
    // Clear button event
    clearBtn.addEventListener('click', clearForm);
    
    // Modal Yes button event
    confirmYes.addEventListener('click', confirmAction);
    
    // Modal No button event
    confirmNo.addEventListener('click', closeModal);
    
    // Close modal when clicking outside
    window.addEventListener('click', function(event) {
        if (event.target === confirmModal) {
            closeModal();
        }
    });
}

// ========================================
// VALIDATION FUNCTIONS - Simplest approach
// ========================================

// Validate name field
function validateName() {
    const nameInput = document.getElementById('name');
    const nameError = document.getElementById('nameError');
    const name = nameInput.value.trim();
    
    // Clear previous errors
    nameError.textContent = '';
    nameError.classList.remove('show');
    
    // Check if empty
    if (name === '') {
        nameError.textContent = 'Name is required';
        nameError.classList.add('show');
        return false;
    }
    
    // Check for special characters
    if (!/^[a-zA-Z\s]+$/.test(name)) {
        nameError.textContent = 'Name can only contain letters and spaces';
        nameError.classList.add('show');
        return false;
    }
    
    return true;
}

// Validate email field
function validateEmail() {
    const emailInput = document.getElementById('email');
    const emailError = document.getElementById('emailError');
    const email = emailInput.value.trim();
    
    // Clear previous errors
    emailError.textContent = '';
    emailError.classList.remove('show');
    
    // Check if empty
    if (email === '') {
        emailError.textContent = 'Email is required';
        emailError.classList.add('show');
        return false;
    }
    
    // Check email format (simple validation like crud_simple)
    if (!email.includes('@') || !email.includes('.')) {
        emailError.textContent = 'Please enter a valid email';
        emailError.classList.add('show');
        return false;
    }
    
    return true;
}

// Validate phone field (optional)
function validatePhone() {
    const phoneInput = document.getElementById('phone');
    const phoneError = document.getElementById('phoneError');
    const phone = phoneInput.value.trim();
    
    // Clear previous errors
    phoneError.textContent = '';
    phoneError.classList.remove('show');
    
    // Phone is optional, so if empty, it's valid
    if (phone === '') {
        return true;
    }
    
    // Check for valid phone characters (like crud_simple)
    if (!/^[\d\s\-\+\(\)]+$/.test(phone)) {
        phoneError.textContent = 'Phone can only contain numbers and phone characters';
        phoneError.classList.add('show');
        return false;
    }
    
    return true;
}

// Validate entire form
function validateForm() {
    const nameValid = validateName();
    const emailValid = validateEmail();
    const phoneValid = validatePhone();
    
    // Return true if all fields are valid
    return nameValid && emailValid && phoneValid;
}

// Clear all error messages
function clearAllErrors() {
    const errors = document.querySelectorAll('.error-message');
    
    errors.forEach(error => {
        error.textContent = '';
        error.classList.remove('show');
    });
}

// ========================================
// CRUD OPERATIONS - Laravel AJAX endpoints
// ========================================

/**
 * Load all users from the server
 * 
 * Fetches users list via AJAX using Laravel API endpoint.
 * Uses window.API_BASE_URL to handle subdirectory setups correctly.
 * 
 * @returns {Promise<void>}
 */
async function loadUsers() {
    try {
        // Use API_BASE_URL from Laravel configuration
        // This ensures correct URL even with subdirectory setup
        const response = await fetch(`${window.API_BASE_URL}/users/list`);
        const result = await response.json();
        
        if (result.success) {
            displayUsers(result.data);
        } else {
            showMessage(result.message, 'error');
        }
    } catch (error) {
        showMessage('Failed to load users', 'error');
    }
}

// Handle form submission (create new or update user)
async function handleFormSubmit(e) {
    e.preventDefault();
    
    // Clear previous errors
    clearAllErrors();
    
    // Validate form before submitting
    if (!validateForm()) {
        return;
    }
    
    try {
        // Step 1: Get data from form
        const formData = new FormData(e.target);
        
        // Step 2: Determine action (create new or update)
        const userId = formData.get('id');
        let result;
        
        if (userId) {
            // Update existing user
            result = await updateUser(formData);
        } else {
            // Create new user
            result = await createUser(formData);
        }
        
        // Step 3: Process result
        if (result) {
            clearForm();
            loadUsers();
        }
    } catch (error) {
        showMessage('An error occurred: ' + error.message, 'error');
    }
}

// Create new user
async function createUser(formData) {
    try {
        // Step 1: Call API to create new user
        const response = await fetch(`${window.API_BASE_URL}/users`, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': window.CSRF_TOKEN
            }
        });
        
        // Step 2: Convert response to JSON
        const result = await response.json();
        
        // Step 3: Check result
        if (result.success) {
            showMessage(result.message, 'success');
            return true;
        } else {
            showMessage(result.message, 'error');
            return false;
        }
    } catch (error) {
        showMessage('Failed to create user: ' + error.message, 'error');
        return false;
    }
}

// Update user
async function updateUser(formData) {
    try {
        // Step 1: Call API to update user
        const response = await fetch(`${window.API_BASE_URL}/users/${currentUserId}`, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': window.CSRF_TOKEN,
                'X-HTTP-Method-Override': 'PUT'
            }
        });
        
        // Step 2: Convert response to JSON
        const result = await response.json();
        
        // Step 3: Check result
        if (result.success) {
            showMessage(result.message, 'success');
            return true;
        } else {
            showMessage(result.message, 'error');
            return false;
        }
    } catch (error) {
        showMessage('Failed to update user: ' + error.message, 'error');
        return false;
    }
}

// Edit user
async function editUser(userId) {
    try {
        // Step 1: Call API to get user information
        const response = await fetch(`${window.API_BASE_URL}/users/${userId}`);
        
        // Step 2: Convert response to JSON
        const result = await response.json();
        
        // Step 3: Check result and fill form
        if (result.success) {
            const user = result.data;
            fillFormWithUserData(user);
            setEditMode(true);
        } else {
            showMessage(result.message, 'error');
        }
    } catch (error) {
        showMessage('Failed to get user information: ' + error.message, 'error');
    }
}

// Delete user
function deleteUser(userId) {
    currentUserId = userId;
    confirmMessage.textContent = 'Delete this user?';
    confirmModal.style.display = 'block';
}

// ========================================
// UI FUNCTIONS
// ========================================

// Fill form with user data
function fillFormWithUserData(user) {
    currentUserId = user.id;
    isEditing = true;
    
    // Fill form with user information
    userIdInput.value = user.id;
    nameInput.value = user.name;
    emailInput.value = user.email;
    phoneInput.value = user.phone || '';
    
    // Update interface
    submitBtn.textContent = 'Update';
    userForm.scrollIntoView({ behavior: 'smooth' });
}

// Set edit mode
function setEditMode(editing) {
    isEditing = editing;
    if (editing) {
        submitBtn.textContent = 'Update';
    } else {
        submitBtn.textContent = 'Save';
    }
}

// Display users list in table
function displayUsers(users) {
    usersTableBody.innerHTML = '';
    
    if (users.length === 0) {
        usersTableBody.innerHTML = '<tr><td colspan="6" class="no-data">No users found</td></tr>';
        return;
    }
    
    users.forEach(user => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${user.id}</td>
            <td>${user.name}</td>
            <td>${user.email}</td>
            <td>${user.phone || '-'}</td>
            <td>${formatDate(user.created_at)}</td>
            <td class="actions">
                <button onclick="editUser(${user.id})" class="action-btn edit">Edit</button>
                <button onclick="deleteUser(${user.id})" class="action-btn delete">Delete</button>
            </td>
        `;
        usersTableBody.appendChild(row);
    });
}

// Clear form
function clearForm() {
    userForm.reset();
    userIdInput.value = '';
    currentUserId = null;
    isEditing = false;
    submitBtn.textContent = 'Save';
    
    // Clear all error messages
    clearAllErrors();
}

// Close modal
function closeModal() {
    confirmModal.style.display = 'none';
}

// Confirm delete action
async function confirmAction() {
    if (currentUserId) {
        try {
            // Step 1: Create FormData with user ID
            const formData = new FormData();
            formData.append('id', currentUserId);
            
            // Step 2: Call API to delete user
            const response = await fetch(`${window.API_BASE_URL}/users/${currentUserId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': window.CSRF_TOKEN
                }
            });
            
            // Step 3: Convert response to JSON
            const result = await response.json();
            
            // Step 4: Check result
            if (result.success) {
                showMessage(result.message, 'success');
                loadUsers(); // Reload list
            } else {
                showMessage(result.message, 'error');
            }
        } catch (error) {
            showMessage('Failed to delete user: ' + error.message, 'error');
        }
    }
    closeModal();
}

// Show notification
function showMessage(message, type = 'info') {
    notification.textContent = message;
    notification.className = `notification ${type}`;
    notification.style.display = 'block';
    
    setTimeout(() => {
        notification.style.display = 'none';
    }, 3000);
}

// Format date
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString() + ' ' + date.toLocaleTimeString();
}
