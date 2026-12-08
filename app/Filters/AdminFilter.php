<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Padanan middleware 'role:admin' di Laravel:
 * hanya user dengan role admin yang boleh lewat.
 */
class AdminFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $user = session()->get('user');

        if (! $user) {
            return redirect()->to('/');
        }

        if (($user['role'] ?? '') !== 'admin') {
            return service('response')
                ->setStatusCode(403)
                ->setBody('403 - Anda tidak punya akses ke halaman ini.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
