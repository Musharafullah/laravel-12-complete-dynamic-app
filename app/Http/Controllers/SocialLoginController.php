<?php

namespace App\Http\Controllers;

use App\Constants\Constants;
use App\Interfaces\SettingInterface;
use App\Models\User;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;

class SocialLoginController extends Controller
{
    protected function getProviderConfig($provider)
    {
        $settingRepo = app(SettingInterface::class);
        $setting = $settingRepo->index();

        $isActive = $provider . '_active';
        $api = $provider . '_api_key';
        $secret = $provider . '_api_secret';
        $url = $provider . '_redirect_url';

        if ($setting && (string) $setting->{$isActive} === '1') {
            config([
                "services.$provider.client_id" => $setting->$api,
                "services.$provider.client_secret" => $setting->$secret,
                "services.$provider.redirect" => $setting->$url,
            ]);
        } else {
            abort(404);
        }
    }

    private function resolveUserFromProvider($provider, $socialUser): User
    {
        if ($provider == 'google') {
            return User::firstOrCreate(
                ['email' => $socialUser->getEmail()],
                [
                    'first_name' => $socialUser->user['given_name'] ?? $socialUser->getName(),
                    'last_name' => $socialUser->user['family_name'] ?? null,
                    'provider_id' => $socialUser->getId(),
                    'provider' => $provider,
                    'email_verified_at' => ($socialUser->user['email_verified'] ?? false) ? now() : null,
                ]
            );
        }

        if ($provider == 'github') {
            return User::firstOrCreate(
                ['email' => $socialUser->getEmail()],
                [
                    'first_name' => $socialUser->getName() ?: $socialUser->getNickname(),
                    'about' => $socialUser->user['bio'] ?? null,
                    'provider_id' => $socialUser->getId(),
                    'provider' => $provider,
                    'email_verified_at' => now(),
                ]
            );
        }

        return User::firstOrCreate(
            ['email' => $socialUser->getEmail()],
            [
                'first_name' => $socialUser->getName() ?: $socialUser->getNickname() ?: ucfirst($provider) . ' User',
                'provider_id' => $socialUser->getId(),
                'provider' => $provider,
                'email_verified_at' => now(),
            ]
        );
    }

    /**
     * Redirect the user to the provider's authentication page.
     *
     * @param string $provider
     * @return \Illuminate\Http\Response
     */
    public function redirectToProvider($provider)
    {
        $this->getProviderConfig($provider);
        return Socialite::driver($provider)->redirect();
    }

    /**
     * Obtain the user information from the provider.
     *
     * @param string $provider
     * @return \Illuminate\Http\Response
     */
    public function handleProviderCallback($provider)
    {
        try {
            $this->getProviderConfig($provider);

            $socialUser = Socialite::driver($provider)->user();
            $user = $this->resolveUserFromProvider($provider, $socialUser);

            $user->file()->updateOrCreate([], [
                'name' => 'profile',
                'path' => $socialUser->getAvatar(),
                'type' => Constants::PROFILETYPE,
            ]);

            Auth::login($user, true);
            return redirect()->route('auth');
        } catch (\Exception $e) {
            return redirect()->route('login')->withErrors('Unable to login, try again later.');
        }
    }
}
