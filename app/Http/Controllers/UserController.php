<?php

namespace App\Http\Controllers;

use App\Dto\UserDto;
use App\Http\Requests\User\UserRequest;
use Illuminate\Http\Request;
use App\Http\Requests\User\UpdateProfileRequest;
use App\Http\Requests\User\UserUpdateRequest;
use App\Interfaces\UserInterface;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UserController extends BaseController
{
    /**
     * Create a new controller instance.
     *
     * @return $reauest, $modal
     */
    public function __construct(UserInterface $repo)
    {
        $this->setRepo($repo, "auth/pages/users", "users");
    }

    public function index()
    {
        $data['all'] = $this->_repo->get_all_users();
        return view($this->_directory . '.all', compact('data'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(UserRequest $request)
    {
        try {
            $this->_repo->store(UserDto::fromRequest($request->validated()));
            return redirect()->back()->with('success', 'User successfully created.');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', __('language.something_went_wrong'));
        }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param Request Validation $validation
     * @return \Illuminate\Http\Response
     */
    public function update(UserUpdateRequest $request, $id)
    {
        try {
            $this->_repo->update($id, UserDto::fromRequest($request->validated()));
            return redirect()->back()->with('success', 'User updated created.');
        } catch (\Throwable $th) {
            if ($th instanceof NotFoundHttpException) {
                $message = $th->getMessage(); // Get the exception message
                return redirect()->back()->with('error', $message);
            } else {
                return redirect()->back()->with('error', __('language.something_went_wrong'));
            }
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param $id
     * @return \Illuminate\Http\Response
     */
    public function editprofile()
    {
        $data = Auth::user();
        return view($this->_directory . '.profile.my_profile', compact('data'));
    }

    /**
     * Update My profile.
     *
     * @param Request Validation $validation
     * @return \Illuminate\Http\Response
     */
    public function updatemyprofile(UpdateProfileRequest $request)
    {
        try {
            $this->_repo->update(Auth::id(), UserDto::fromRequest($request->validated()));
            return redirect()->route('myprofile')->with('success', 'Profile Updated succesfully');
        } catch (\Throwable $th) {
            $message = $th->getMessage();
            if ($th instanceof NotFoundHttpException) {
                return redirect()->route('myprofile')->with('error', $message);
            } else {
                return redirect()->route('myprofile')->with('error', __('language.something_went_wrong'));
            }
        }
    }

    public function safety_privacy()
    {
        return view($this->_directory . '.profile.privacy_safety');
    }

    public function getStaff($user)
    {
        $data['all'] = $this->_repo->getStaff($user);
        return view($this->_directory . '.all', compact('data'));
    }

    public function uploadPostImage(Request $request)
    {
        $request->validate([
            'upload' => ['required', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:4096'],
        ]);

        $file = $request->file('upload');
        $name = Str::random(8) . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('post/editor', $name, 'public');

        return response()->json([
            'uploaded' => true,
            'url' => Storage::disk('public')->url($path),
        ]);
    }
}
