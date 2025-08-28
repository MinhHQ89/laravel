@extends('layout')

@section('content')
{{-- 
    Users CRUD Interface
    
    This view provides a single-page CRUD interface for managing users.
    It includes:
    - Form section for creating/editing users (left column)
    - Table section for displaying all users (right column)
    - Modal for delete confirmation
    - Notification area for user feedback
--}}

<div class="container">
    {{-- Page Header --}}
    <header>
        <h1>CRUD</h1>
    </header>

    <main>
        {{-- Form Section - Left Column (32%) --}}
        {{-- Used for both creating new users and editing existing ones --}}
        <section class="form">
            <h2>User</h2>
            <form id="userForm">
                {{-- CSRF Token for Laravel security --}}
                @csrf
                {{-- Hidden field to store user ID when editing --}}
                <input type="hidden" id="userId" name="id">
                
                {{-- Name Field (Required) --}}
                <div class="form-group">
                    <label for="name">Name <span class="required-star">*</span></label>
                    <input type="text" id="name" name="name" class="form-input">
                    <div id="nameError" class="error-message"></div>
                </div>
                
                {{-- Email Field (Required) --}}
                <div class="form-group">
                    <label for="email">Email <span class="required-star">*</span></label>
                    <input type="email" id="email" name="email" class="form-input">
                    <div id="emailError" class="error-message"></div>
                </div>
                
                {{-- Phone Field (Optional) --}}
                <div class="form-group">
                    <label for="phone">Phone</label>
                    <input type="tel" id="phone" name="phone" class="form-input">
                    <div id="phoneError" class="error-message"></div>
                </div>
                
                {{-- Form Action Buttons --}}
                <div class="form-actions">
                    <button type="submit" id="submitBtn" class="btn btn-primary">Save</button>
                    <button type="button" id="clearBtn" class="btn btn-outline">Clear</button>
                </div>
            </form>
        </section>

        {{-- Users List Section - Right Column (68%) --}}
        {{-- Displays all users in a responsive table format --}}
        <section class="list">
            <h2>Users Management</h2>
            <div class="table-container">
                <table id="usersTable">
                    {{-- Table Header --}}
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    {{-- Table Body - Dynamically populated by JavaScript --}}
                    <tbody id="usersTableBody">
                        {{-- Users will be loaded here via AJAX --}}
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    {{-- Confirmation Modal --}}
    {{-- Used for confirming delete actions --}}
    <div id="confirmModal" class="modal">
        <div class="modal-content">
            <h3>Confirm</h3>
            <p id="confirmMessage">Are you sure?</p>
            <div class="modal-actions">
                <button id="confirmYes" class="btn btn-danger">Yes</button>
                <button id="confirmNo" class="btn btn-secondary">No</button>
            </div>
        </div>
    </div>

    {{-- Notification Area --}}
    {{-- Displays success/error messages to the user --}}
    <div id="notification" class="notification"></div>
</div>
@endsection
