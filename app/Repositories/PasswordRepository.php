<?php

namespace App\Repositories;

use App\Mail\VerificationMail;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Interfaces\PasswordInterface;
use App\Interfaces\UserInterface;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Illuminate\Support\Facades\Mail;

class PasswordRepository implements PasswordInterface
{
    public function __construct(private readonly UserInterface $users) {}

    public function change_password($request)
    {
        if (!Hash::check($request['old_password'], auth()->user()->password)) {
            throw new NotFoundHttpException('Old Password wroung');
        }

        #Update the new Password
        User::whereId(auth()->user()->id)->update([
            'password' => Hash::make($request['new_password'])
        ]);

        return true;
    }

    public function get_email($email)
    {
        $data = $this->users->validateEmail($email['email']);

        if (!$data) {
            throw new NotFoundHttpException('There is no account related to this email.');
        }

        Mail::to($email['email'])->send(new VerificationMail($email['email']));

        return true;
    }

    public function reset_password($data)
    {
        $verificationCode = DB::table('password_reset_tokens')
            ->where('token', $data['code'])
            ->first();

        if ($verificationCode == null) {
            throw new NotFoundHttpException('Your code expired');
        }

        $user = User::where('email', $verificationCode->email)->firstOrFail();
        $user->update(['password' => Hash::make($data['new_password'])]);

        DB::table('password_reset_tokens')->where('email', $verificationCode->email)->delete();

        return true;
    }
}
