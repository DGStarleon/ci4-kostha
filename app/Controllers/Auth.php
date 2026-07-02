<?php 
namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController 
{
    /**
     * Tampilkan halaman login
     */
    public function login() 
    { 
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }
        
        $data['profil'] = model('ProfilPerusahaanModel')->first();
        return view('auth/login', $data); 
    }
    
    /**
     * Proses login manual
     */
    public function processLogin() 
    {
        if (!$this->validate([
            'username' => 'required|min_length[3]',
            'password' => 'required|min_length[6]'
        ])) {
            return redirect()->back()->withInput()->with('validation', $this->validator);
        }
        
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        
        $userModel = new UserModel();
        $user = $userModel->where('username', $username)->first();
        
        $passwordValid = false;
        if ($user) {
            if (password_verify($password, $user['password'])) {
                $passwordValid = true;
            } elseif (md5($password) === $user['password']) {
                $passwordValid = true;
                $userModel->update($user['id'], [
                    'password' => password_hash($password, PASSWORD_BCRYPT)
                ]);
            }
        }
        
        if ($user && $passwordValid) {
            session()->regenerate();
            session()->set([
                'id_user'      => $user['id'],
                'nama_lengkap' => $user['nama_lengkap'],
                'role'         => $user['role'] ?? 'admin',
                'logged_in'    => true,
            ]);
            return redirect()->to('/dashboard')->with('success', 'Login berhasil!');
        }
        
        return redirect()->back()->withInput()->with('error', 'Username atau password salah');
    }

    /**
     * LOGIN GOOGLE
     */
    public function googleLogin()
    {
        if (!class_exists(\Google_Client::class)) {
            return redirect()->to('/login')->with('error', 'Google Client belum terinstall');
        }

        $client = new \Google_Client();
        $client->setClientId(env('google.clientId'));
        $client->setClientSecret(env('google.clientSecret'));
        $client->setRedirectUri(env('google.redirectUri'));
        $client->addScope(['email', 'profile']);

        return redirect()->to($client->createAuthUrl());
    }

    /**
     * CALLBACK GOOGLE
     */
    public function callback()
    {
        $code = $this->request->getGet('code');

        if (!$code) {
            return redirect()->to('/login')->with('error', 'Kode tidak ada');
        }

        $client = new \Google_Client();
        $client->setClientId(env('google.clientId'));
        $client->setClientSecret(env('google.clientSecret'));
        $client->setRedirectUri(env('google.redirectUri'));

        $token = $client->fetchAccessTokenWithAuthCode($code);

        if (isset($token['error']) || !isset($token['access_token'])) {
            return redirect()->to('/login')->with('error', 'Token gagal');
        }

        $client->setAccessToken($token['access_token']);

        $service = new \Google_Service_Oauth2($client);
        $googleUser = $service->userinfo->get();

        if (!$googleUser || empty($googleUser->email)) {
            return redirect()->to('/login')->with('error', 'User tidak valid');
        }

        $userModel = new UserModel();
        $user = $userModel->where('username', $googleUser->email)->first();

        if (!$user) {
            $userModel->insert([
                'username' => $googleUser->email,
                'nama_lengkap' => $googleUser->name ?? 'User Google',
                'password' => password_hash(uniqid(), PASSWORD_BCRYPT),
                'role' => 'admin'
            ]);

            $user = $userModel->where('username', $googleUser->email)->first();
        }

        session()->set([
            'id_user'      => $user['id'],
            'nama_lengkap' => $user['nama_lengkap'],
            'role'         => $user['role'] ?? 'admin',
            'logged_in'    => true,
        ]);

        return redirect()->to('/dashboard')->with('success', 'Login Google berhasil');
    }
    
    /**
     * Logout
     */
    public function logout() 
    { 
        session()->destroy(); 
        return redirect()->to('/login')->with('success', 'Anda telah logout'); 
    }
}