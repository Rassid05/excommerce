<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class GuestFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // kalau sudah login
        if (session()->get('logged_in')) {

            $role = session()->get('role');

            // redirect sesuai role
            if (in_array($role, ['admin', 'super_admin'])) {
                return redirect()->to('/dashboard');
            } else {
                return redirect()->to('/');
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        //
    }
}