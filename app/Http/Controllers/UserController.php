<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class UserController extends Controller
{
    /**
     * Display a listing of users.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        $users = User::with(['departement', 'classe', 'banque', 'grade_relation', 'status'])->get();
        
        return response()->json([
            'success' => true,
            'data' => $users
        ], Response::HTTP_OK);
    }

    /**
     * Store a newly created user in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'telephone' => 'nullable|string',
            'sexe' => 'nullable|in:M,F',
            'departement_id' => 'nullable|exists:departements,id',
            'classe_id' => 'nullable|exists:classes,id',
            'avatar' => 'required',
            'npi' => 'nullable|unique:users,npi',
            'ifu' => 'nullable|unique:users,ifu',
            'status_id' => 'nullable|exists:statuses,id',
            'grade_id' => 'nullable|exists:grades,id',
            'banque_id' => 'nullable|exists:banques,id',
            'matricule' => 'nullable|unique:users,matricule',
            'is_senateur' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], Response::HTTP_BAD_REQUEST);
        }

        $input = $request->all();
        $input['password'] = Hash::make($request->password);
        
        $user = User::create($input);
        
        return response()->json([
            'success' => true,
            'message' => 'User created successfully',
            'data' => $user
        ], Response::HTTP_CREATED);
    }

    /**
     * Display the specified user.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        $user = User::with(['departement', 'classe', 'banque', 'grade_relation', 'status'])
                   ->find($id);
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ], Response::HTTP_NOT_FOUND);
        }
        
        return response()->json([
            'success' => true,
            'data' => $user
        ], Response::HTTP_OK);
    }

    /**
     * Update the specified user in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        $user = User::find($id);
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ], Response::HTTP_NOT_FOUND);
        }
        
        $validator = Validator::make($request->all(), [
            'nom' => 'sometimes|required|string|max:255',
            'prenom' => 'sometimes|required|string|max:255',
            'email' => ['sometimes', 'required', 'email', Rule::unique('users')->ignore($id)],
            'telephone' => 'nullable|string',
            'sexe' => 'nullable|in:M,F',
            'departement_id' => 'nullable|exists:departements,id',
            'classe_id' => 'nullable|exists:classes,id',
            'avatar' => 'sometimes',
            'npi' => ['nullable', Rule::unique('users')->ignore($id)],
            'ifu' => ['nullable', Rule::unique('users')->ignore($id)],
            'status_id' => 'nullable|exists:statuses,id',
            'grade_id' => 'nullable|exists:grades,id',
            'banque_id' => 'nullable|exists:banques,id',
            'matricule' => ['nullable', Rule::unique('users')->ignore($id)],
            'is_senateur' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], Response::HTTP_BAD_REQUEST);
        }
        
        // Handle password separately if it's provided
        if ($request->has('password') && !empty($request->password)) {
            $request->merge(['password' => Hash::make($request->password)]);
        }
        
        $user->update($request->all());
        
        return response()->json([
            'success' => true,
            'message' => 'User updated successfully',
            'data' => $user
        ], Response::HTTP_OK);
    }

    /**
     * Remove the specified user from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        $user = User::find($id);
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ], Response::HTTP_NOT_FOUND);
        }
        
        $user->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'User deleted successfully'
        ], Response::HTTP_OK);
    }
}