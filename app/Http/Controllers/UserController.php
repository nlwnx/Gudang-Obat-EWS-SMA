<?php

namespace App\Http\Controllers;

use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Exception;

class UserController extends Controller
{
    protected $userService;

    // Inject UserService langsung ke constructor
    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function index()
    {
        $users = $this->userService->getAllStaffExceptCurrent(auth()->id());

        return Inertia::render('Staff/Index', [
            'users' => $this->userService->getAllStaffExceptCurrent(Auth::id())
        ]);
    }

    public function store(Request $request)
    {
        // Tetap lakukan HTTP Validation di controller untuk memastikan request valid
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => ['required', Rules\Password::defaults()],
            'role' => 'required|string|in:admin,dokter,apoteker',
        ]);

        // Oper eksekusi ke service layer
        $this->userService->registerNewStaff($validated);

        return redirect()->back()->with('success', 'Staff baru berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        try {
            // Oper eksekusi ke service layer
            $this->userService->deleteStaff((int)$id, auth()->id());
            return redirect()->back()->with('success', 'Akun staff berhasil dihapus!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}