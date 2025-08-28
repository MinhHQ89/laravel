<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

/**
 * User Controller - Handles all CRUD operations for users
 * 
 * This controller provides both traditional Laravel resource methods
 * and AJAX endpoints for single-page application functionality.
 * 
 * Features:
 * - Single-page CRUD interface
 * - AJAX communication
 * - Form validation
 * - Error handling
 */
class UserController extends Controller
{
    /**
     * Display the main CRUD interface for users.
     * 
     * Returns the users.index view which contains the form and table
     * for managing users in a single-page application.
     * 
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('users.index');
    }

    // ========================================
    // AJAX ENDPOINTS FOR SINGLE-PAGE APPLICATION
    // ========================================
    
    /**
     * Get all users for AJAX request.
     * 
     * Returns a JSON response with all users ordered by ID descending.
     * Used to populate the users table in the frontend.
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function getUsers()
    {
        $users = User::orderBy('id', 'desc')->get();
        return response()->json(['success' => true, 'data' => $users]);
    }

    /**
     * Get a single user by ID for AJAX request.
     * 
     * Used when editing a user to populate the form with existing data.
     * Returns JSON response with user data or error message.
     * 
     * @param int $id User ID
     * @return \Illuminate\Http\JsonResponse
     */
    public function getUser($id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User not found']);
        }
        return response()->json(['success' => true, 'data' => $user]);
    }

    /**
     * Store a newly created user via AJAX.
     * 
     * Validates the input data and creates a new user.
     * Sets a default password for new users.
     * 
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        // Validation rules for user creation
        $validator = Validator::make($request->all(), [
            'name' => 'required|min:2',                    // Name is required, minimum 2 characters
            'email' => 'required|email|unique:users,email', // Email is required, must be unique
            'phone' => 'nullable|string|max:20'            // Phone is optional, max 20 characters
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()]);
        }

        try {
            // Create new user with validated data
            User::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => Hash::make('password123') // Default password for new users
            ]);
            return response()->json(['success' => true, 'message' => 'User created successfully']);
        } catch (\Exception $e) {
            // Return error response if user creation fails
            return response()->json(['success' => false, 'message' => 'Failed to create user']);
        }
    }

    /**
     * Update an existing user via AJAX.
     * 
     * Validates the input data and updates the user.
     * Ensures email uniqueness excluding the current user.
     * 
     * @param \Illuminate\Http\Request $request
     * @param int $id User ID to update
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        // Find the user to update
        $user = User::find($id);
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User not found']);
        }

        // Validation rules for user update
        $validator = Validator::make($request->all(), [
            'name' => 'required|min:2',                                    // Name is required, minimum 2 characters
            'email' => 'required|email|unique:users,email,' . $id,        // Email must be unique, excluding current user
            'phone' => 'nullable|string|max:20'                            // Phone is optional, max 20 characters
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()->first()]);
        }

        try {
            // Update user with validated data
            $user->update([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone
            ]);
            return response()->json(['success' => true, 'message' => 'User updated successfully']);
        } catch (\Exception $e) {
            // Return error response if user update fails
            return response()->json(['success' => false, 'message' => 'Failed to update user']);
        }
    }

    /**
     * Delete a user via AJAX.
     * 
     * Finds the user by ID and permanently deletes them.
     * Returns success or error message in JSON format.
     * 
     * @param int $id User ID to delete
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        // Find the user to delete
        $user = User::find($id);
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'User not found']);
        }

        try {
            // Permanently delete the user
            $user->delete();
            return response()->json(['success' => true, 'message' => 'User deleted successfully']);
        } catch (\Exception $e) {
            // Return error response if user deletion fails
            return response()->json(['success' => false, 'message' => 'Failed to delete user']);
        }
    }
}
