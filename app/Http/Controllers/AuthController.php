<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\ProviderInvite;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Show the user registration / create account form.
     */
    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        return view('auth.register');
    }

    /**
     * Handle account registration.
     */
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'country_code' => ['required', 'string', 'max:10'],
            'phone' => ['required', 'string', 'max:30'],
            'city' => ['nullable', 'string', 'max:100'],
        ]);

        $fullPhone = $validated['country_code'].' '.$validated['phone'];

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'client', // Registration is for Adopter Clients only
            'phone' => $fullPhone,
            'city' => $validated['city'] ?? null,
        ]);

        Auth::login($user);
        $ipAddress = $request->ip();
        defer(static function () use ($user, $ipAddress): void {
            ActivityLog::record($user, 'register', 'auth', "{$user->name} created a new client account.", User::class, $user->id, [], $ipAddress);
        });

        $adoptDogId = $request->input('dog_id') ?: session()->pull('intended_adopt_dog_id');
        if ($adoptDogId && $user->isClient()) {
            return redirect()->route('adoption.create', $adoptDogId)
                ->with('success', 'Account created! Complete your adoption application below.');
        }

        return redirect($this->redirectPathForUser($user))
            ->with('success', 'Account created successfully! Welcome to your Adopter Client Dashboard.');
    }

    /**
     * Show the unlisted, single-use dog provider registration form.
     */
    public function showProviderRegister(string $token): View
    {
        $this->resolveActiveProviderInvite($token);

        return view('auth.provider-register', [
            'token' => $token,
        ]);
    }

    /**
     * Register a new dog provider account using a single-use invite token, expiring it immediately.
     */
    public function registerProvider(Request $request, string $token): RedirectResponse
    {
        $invite = $this->resolveActiveProviderInvite($token);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'country_code' => ['required', 'string', 'max:10'],
            'phone' => ['required', 'string', 'max:30'],
            'city' => ['nullable', 'string', 'max:100'],
        ]);

        if (! $invite->consumeOnce()) {
            abort(404);
        }

        $fullPhone = $validated['country_code'].' '.$validated['phone'];

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'provider',
            'phone' => $fullPhone,
            'city' => $validated['city'] ?? null,
        ]);

        $invite->update(['used_by' => $user->id]);

        Auth::login($user);
        $request->session()->regenerate();

        ActivityLog::record(
            $user,
            'register',
            'auth',
            "{$user->name} created a new dog provider account via one-time invite.",
            User::class,
            $user->id,
            ['role' => 'provider', 'invite_id' => $invite->id],
            $request->ip()
        );

        return redirect()->route('provider.dashboard')
            ->with('success', 'Provider account created successfully! Welcome to your Dog Provider Portal.');
    }

    /**
     * Abort with 404 unless the provided invite token is unused and unexpired.
     */
    private function resolveActiveProviderInvite(string $token): ProviderInvite
    {
        $invite = ProviderInvite::findActive($token);

        if (! $invite) {
            abort(404);
        }

        return $invite;
    }

    /**
     * Redirect the user to the real Google or Facebook OAuth 2.0 sign-in screen.
     */
    public function socialRedirect(Request $request, string $provider): RedirectResponse
    {
        $provider = strtolower($provider);
        $providerName = ucfirst($provider);

        if (! in_array($provider, ['google', 'facebook'], true)) {
            return redirect()->route('login')->withErrors(['email' => 'Unsupported social login provider.']);
        }

        $clientId = config("services.{$provider}.client_id");
        $clientSecret = config("services.{$provider}.client_secret");

        if (! is_string($clientId) || trim($clientId) === '' || ! is_string($clientSecret) || trim($clientSecret) === '') {
            $envPrefix = strtoupper($provider);

            return redirect()->route('login')->withErrors([
                'email' => "{$providerName} Sign-In is not configured yet. Set {$envPrefix}_CLIENT_ID and {$envPrefix}_CLIENT_SECRET in .env to enable real {$providerName} accounts.",
            ]);
        }

        $state = Str::random(40);
        $request->session()->put("oauth_state_{$provider}", $state);
        $redirectUri = config("services.{$provider}.redirect") ?: route('social.callback', ['provider' => $provider]);

        if ($provider === 'google') {
            $authUrl = 'https://accounts.google.com/o/oauth2/v2/auth?'.http_build_query([
                'client_id' => $clientId,
                'redirect_uri' => $redirectUri,
                'response_type' => 'code',
                'scope' => 'openid email profile',
                'state' => $state,
                'prompt' => 'select_account',
            ]);

            return redirect()->away($authUrl);
        }

        $authUrl = 'https://www.facebook.com/v19.0/dialog/oauth?'.http_build_query([
            'client_id' => $clientId,
            'redirect_uri' => $redirectUri,
            'response_type' => 'code',
            'scope' => 'email,public_profile',
            'state' => $state,
        ]);

        return redirect()->away($authUrl);
    }

    /**
     * Handle the OAuth 2.0 callback from Google or Facebook and sign the user in.
     */
    public function socialCallback(Request $request, string $provider): RedirectResponse
    {
        $provider = strtolower($provider);
        $providerName = ucfirst($provider);

        if (! in_array($provider, ['google', 'facebook'], true)) {
            return redirect()->route('login')->withErrors(['email' => 'Unsupported social login provider.']);
        }

        if ($request->filled('error')) {
            return redirect()->route('login')->withErrors([
                'email' => "{$providerName} sign-in was cancelled.",
            ]);
        }

        $expectedState = (string) $request->session()->pull("oauth_state_{$provider}", '');
        $incomingState = (string) $request->query('state', '');
        $code = (string) $request->query('code', '');

        if ($expectedState === '' || $incomingState === '' || ! hash_equals($expectedState, $incomingState) || $code === '') {
            return redirect()->route('login')->withErrors([
                'email' => "{$providerName} authentication state could not be verified. Please try again.",
            ]);
        }

        $clientId = (string) config("services.{$provider}.client_id");
        $clientSecret = (string) config("services.{$provider}.client_secret");
        $redirectUri = config("services.{$provider}.redirect") ?: route('social.callback', ['provider' => $provider]);

        $profile = $this->fetchOAuthProfile($provider, $code, $clientId, $clientSecret, $redirectUri);
        if (! $profile || empty($profile['email'])) {
            return redirect()->route('login')->withErrors([
                'email' => "Unable to retrieve a verified email address from your {$providerName} account.",
            ]);
        }

        $user = User::firstOrCreate(
            ['email' => strtolower((string) $profile['email'])],
            [
                'name' => (string) ($profile['name'] ?: $providerName.' User'),
                'password' => Hash::make(Str::random(32)),
                'role' => 'client',
            ]
        );

        Auth::login($user);
        $request->session()->regenerate();
        $ipAddress = $request->ip();
        defer(static function () use ($user, $providerName, $ipAddress): void {
            ActivityLog::record($user, 'login', 'auth', "{$user->name} signed in via {$providerName} ({$user->role}).", User::class, $user->id, [], $ipAddress);
        });

        return redirect($this->redirectPathForUser($user))
            ->with('success', "Signed in with {$providerName} as {$user->name}!");
    }

    /**
     * Exchange OAuth authorization code for a token and return the provider's user profile.
     *
     * @return array{email: string, name: string}|null
     */
    private function fetchOAuthProfile(string $provider, string $code, string $clientId, string $clientSecret, string $redirectUri): ?array
    {
        try {
            if ($provider === 'google') {
                $tokenResponse = Http::timeout(8)->asForm()->post('https://oauth2.googleapis.com/token', [
                    'code' => $code,
                    'client_id' => $clientId,
                    'client_secret' => $clientSecret,
                    'redirect_uri' => $redirectUri,
                    'grant_type' => 'authorization_code',
                ]);

                $accessToken = $tokenResponse->json('access_token');
                if (! $tokenResponse->successful() || ! is_string($accessToken) || $accessToken === '') {
                    return null;
                }

                $userResponse = Http::timeout(8)->withToken($accessToken)->get('https://www.googleapis.com/oauth2/v3/userinfo');
                if (! $userResponse->successful()) {
                    return null;
                }

                return [
                    'email' => (string) $userResponse->json('email', ''),
                    'name' => (string) $userResponse->json('name', ''),
                ];
            }

            $tokenResponse = Http::timeout(8)->get('https://graph.facebook.com/v19.0/oauth/access_token', [
                'client_id' => $clientId,
                'client_secret' => $clientSecret,
                'redirect_uri' => $redirectUri,
                'code' => $code,
            ]);

            $accessToken = $tokenResponse->json('access_token');
            if (! $tokenResponse->successful() || ! is_string($accessToken) || $accessToken === '') {
                return null;
            }

            $userResponse = Http::timeout(8)->get('https://graph.facebook.com/me', [
                'fields' => 'id,name,email',
                'access_token' => $accessToken,
            ]);

            if (! $userResponse->successful()) {
                return null;
            }

            return [
                'email' => (string) $userResponse->json('email', ''),
                'name' => (string) $userResponse->json('name', ''),
            ];
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Show the login form.
     */
    public function showLogin(Request $request): View|RedirectResponse
    {
        if ($request->input('intent') === 'adopt' && $request->filled('dog_id')) {
            session(['intended_adopt_dog_id' => $request->input('dog_id')]);
        }

        if (Auth::check()) {
            return redirect($this->redirectPathForUser(Auth::user()));
        }

        return view('auth.login');
    }

    /**
     * Authenticate the user.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $user = Auth::user();
            $ipAddress = $request->ip();
            $plainPassword = $credentials['password'];
            defer(static function () use ($user, $ipAddress, $plainPassword): void {
                if ($user instanceof User && Hash::needsRehash($user->password)) {
                    $user->forceFill(['password' => Hash::make($plainPassword)])->saveQuietly();
                }

                ActivityLog::record($user, 'login', 'auth', "{$user->name} signed into {$user->role} dashboard.", User::class, $user->id, [], $ipAddress);
            });

            $adoptDogId = $request->input('dog_id') ?: session()->pull('intended_adopt_dog_id');
            if ($adoptDogId && $user->isClient()) {
                return redirect()->route('adoption.create', $adoptDogId)
                    ->with('success', "Welcome back, {$user->name}! Complete your adoption application below.");
            }

            return redirect()->intended($this->redirectPathForUser($user))
                ->with('success', "Welcome back, {$user->name}!");
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Resolve the target dashboard path based on user role.
     */
    protected function redirectPathForUser(User $user): string
    {
        return match ($user->role) {
            'admin' => route('admin.dashboard'),
            'provider' => route('provider.dashboard'),
            default => route('client.dashboard'),
        };
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request): RedirectResponse
    {
        $user = Auth::user();
        if ($user) {
            $ipAddress = $request->ip();
            defer(static function () use ($user, $ipAddress): void {
                ActivityLog::record($user, 'logout', 'auth', "{$user->name} signed out of the platform.", User::class, $user->id, [], $ipAddress);
            });
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'You have been safely signed out.');
    }
}
