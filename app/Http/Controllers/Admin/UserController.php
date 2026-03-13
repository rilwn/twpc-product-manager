<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\Contracts\UserServiceInterface;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(
        private readonly UserServiceInterface $userService
    ) {}

    public function index(): View
    {
        $users = $this->userService->getAllUsers();

        return view('admin.users.index', compact('users'));
    }

    public function block(User $user): RedirectResponse
    {
        if ($user->isAdmin()) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Cannot block an admin user.');
        }

        $this->userService->blockUser($user);

        return redirect()
            ->route('admin.users.index')
            ->with('success', "User \"{$user->name}\" has been blocked.");
    }

    public function unblock(User $user): RedirectResponse
    {
        $this->userService->unblockUser($user);

        return redirect()
            ->route('admin.users.index')
            ->with('success', "User \"{$user->name}\" has been unblocked.");
    }
}
