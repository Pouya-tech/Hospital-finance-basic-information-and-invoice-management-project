<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdatePasswordRequest;
use App\Http\Requests\Admin\UpdateProfileRequest;
use App\Models\Specialty;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Symfony\Component\HttpFoundation\RedirectResponse as HttpFoundationRedirectResponse;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function edit()
    {
        return view('admin.profile.edit');
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = $request->user();

        $user->update($request->validated());

        return redirect()->route('admin.profile.edit')
            ->with('success', 'اطلاعات پروفایل با موفقیت بروزرسانی شد.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        $user = $request->user();

        $user->update([
            'password' => Hash::make($request->validated('password')),
        ]);
        //   logout if password change was a success (remember to make it better with app method)
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('success', 'کلمه عبور با موفقیت تغیر کرد,لطفا مجدد وارد شوید');
    }
    public function destroy(Specialty $specialty): RedirectResponse
    {
        // If this specialty has a doc it wont get deleted
        if ($specialty->doctors()->exists()) {
            return redirect()
                ->route('admin.specialties.index')
                ->with('error', 'این تخصص قابل حذف نیست؛ ابتدا پزشکان مرتبط را تغییر دهید.');
        }

        try {
            $specialty->delete();

            return redirect()
                ->route('admin.specialties.index')
                ->with('success', 'تخصص با موفقیت حذف شد.');
        } catch (QueryException $exception) {
            // محافظت اضافی در برابر محدودیت کلید خارجی پایگاه داده
            return redirect()
                ->route('admin.specialties.index')
                ->with('error', 'این تخصص به اطلاعات دیگری وابسته است و قابل حذف نیست.');
        }
    }
}