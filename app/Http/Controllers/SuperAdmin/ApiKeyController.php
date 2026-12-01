<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\ApiKey;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApiKeyController extends Controller
{
    /**
     * Display a listing of API Keys.
     */
    public function index()
    {
        $apiKeys = ApiKey::with('User')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('roles.SuperAdmin.apikey.index', compact('apiKeys'));
    }

    /**
     * Store a newly created API Key.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'expires_in_days' => 'nullable|integer|in:30,90,365',
        ]);

        $expiresInDays = $request->input('expires_in_days') ? (int) $request->input('expires_in_days') : null;
        $result = ApiKey::generate(
            name: $request->input('name'),
            userId: Auth::id(),
            expiresInDays: $expiresInDays
        );

        return redirect()->route('superadmin.apikey.index')
            ->with('success', 'API Key berhasil digenerate!')
            ->with('new_api_key', $result['plain_key'])
            ->with('new_api_key_name', $request->input('name'));
    }

    /**
     * Toggle active/inactive status of an API Key.
     */
    public function toggle(ApiKey $apiKey)
    {
        $apiKey->update([
            'is_active' => !$apiKey->is_active,
        ]);

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Status API Key berhasil diperbarui.',
                'is_active' => $apiKey->is_active,
            ]);
        }

        return redirect()->back()->with('success', 'Status API Key berhasil diperbarui.');
    }

    /**
     * Remove the specified API Key (revoke).
     */
    public function destroy(ApiKey $apiKey)
    {
        $apiKey->delete();

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'API Key berhasil dicabut dan dihapus.',
            ]);
        }

        return redirect()->route('superadmin.apikey.index')->with('success', 'API Key berhasil dicabut.');
    }
}

