<?php

namespace App\Controllers;

use App\Libraries\LoginAttemptLimiter;
use App\Models\UserModel;
use CodeIgniter\Shield\Exceptions\ValidationException;

class StoreOwnerController extends BaseController
{
    public function login()
    {
        if (auth()->loggedIn()) {
            return redirect()->to('/dashboard');
        }

        if ($this->request->getGet('mode') === 'signin') {
            $lockoutRemaining = (new LoginAttemptLimiter(service('cache')))
                ->remainingLockTime((string) old('username'));

            return view('pages/storeOwner_login', [
                'lockoutRemaining' => $lockoutRemaining,
            ]);
        }

        return view('pages/storeOwner_access');
    }

    public function registerView()
    {
        if (auth()->loggedIn()) {
            return redirect()->to('/dashboard');
        }

        return view('pages/storeOwner_register');
    }

    public function authenticate()
    {
        $username = trim((string) $this->request->getPost('username'));
        $limiter = new LoginAttemptLimiter(service('cache'));
        $remainingLockTime = $limiter->remainingLockTime($username);

        if ($remainingLockTime > 0) {
            return redirect()->back()->withInput()->with('error', 'Too many failed sign-in attempts.');
        }

        $credentials = [
            'username' => $username,
            'password' => (string) $this->request->getPost('password'),
        ];

        $remember = (bool) $this->request->getPost('remember');
        $result = auth('session')->getAuthenticator()->remember($remember)->attempt($credentials);

        if (! $result->isOK()) {
            $remainingLockTime = $limiter->recordFailure($username);

            if ($remainingLockTime > 0) {
                return redirect()->back()->withInput()->with('error', 'Too many failed sign-in attempts.');
            }

            return redirect()->back()->withInput()->with('error', 'Invalid username or password');
        }

        $limiter->clear($username);

        if (auth()->user()?->inGroup('counter')) {
            return redirect()->to('/counter');
        }

        return redirect()->to('/dashboard');
    }

    public function register()
    {
        if (auth()->loggedIn()) {
            return redirect()->to('/dashboard');
        }

        $rules = [
            'name' => 'required|max_length[255]',
            'username' => 'required|min_length[3]|max_length[30]',
            'email' => 'required|valid_email|max_length[254]',
            'password' => 'required|min_length[8]|max_length[255]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to('/dashboard/counters')->withInput()->with('errors', $this->validator->getErrors());
        }

        $username = trim((string) $this->request->getPost('username'));
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $users = new UserModel();

        if ($users->findByCredentials(['username' => $username]) !== null) {
            return redirect()->back()->withInput()->with('errors', [
                'username' => 'That username is already in use.',
            ]);
        }

        if ($users->findByCredentials(['email' => $email]) !== null) {
            return redirect()->back()->withInput()->with('errors', [
                'email' => 'That email address is already registered.',
            ]);
        }

        $user = $users->createNewUser([
            'username' => $username,
            'name' => trim((string) $this->request->getPost('name')),
            'email' => $email,
            'password' => (string) $this->request->getPost('password'),
        ]);

        try {
            $users->save($user);
        } catch (ValidationException $exception) {
            return redirect()->back()->withInput()->with('errors', $users->errors());
        }

        $user = $users->findById($users->getInsertID());

        if ($user === null) {
            return redirect()->back()->withInput()->with('errors', [
                'account' => 'The account could not be loaded after registration.',
            ]);
        }

        $user->addGroup('owner');
        $user->activate();
        auth('session')->getAuthenticator()->login($user);

        return redirect()->to('/dashboard')->with('success', 'Account created and signed in successfully.');
    }

    public function createCounter()
    {
        $user = auth()->user();
        if ($user === null || (! $user->inGroup('owner') && ! $user->inGroup('admin') && ! $user->inGroup('superadmin'))) {
            return redirect()->to('/counter')->with('error', 'Only store owners can create counter accounts.');
        }

        $rules = [
            'name' => 'required|max_length[255]',
            'username' => 'required|min_length[3]|max_length[30]',
            'email' => 'required|valid_email|max_length[254]',
            'password' => 'required|min_length[8]|max_length[255]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $username = trim((string) $this->request->getPost('username'));
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $users = new UserModel();

        if ($users->findByCredentials(['username' => $username]) !== null || $users->findByCredentials(['email' => $email]) !== null) {
            return redirect()->to('/dashboard/counters')->withInput()->with('errors', [
                'account' => 'That username or email address is already in use.',
            ]);
        }

        $counter = $users->createNewUser([
            'username' => $username,
            'name' => trim((string) $this->request->getPost('name')),
            'email' => $email,
            'password' => (string) $this->request->getPost('password'),
        ]);

        try {
            $users->save($counter);
        } catch (ValidationException $exception) {
            return redirect()->to('/dashboard/counters')->withInput()->with('errors', $users->errors());
        }

        $counterId = (int) $users->getInsertID();
        $counter = $counterId > 0 ? $users->findById($counterId) : null;
        if ($counter === null) {
            return redirect()->to('/dashboard/counters')->with('error', 'The counter account could not be created.');
        }

        $counter->addGroup('counter');
        $counter->activate();

        return redirect()->to('/dashboard/counters')->with('success', 'Counter account created successfully.');
    }

    public function logout()
    {
        auth('session')->getAuthenticator()->logout();

        return redirect()->to('/login');
    }
}
