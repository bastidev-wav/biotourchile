<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {

        parent::initController($request, $response, $logger);

        $this->helpers = ['url', 'form', 'text', 'sesion', 'formato', 'carrito'];

        $locale = (string) (session('locale') ?? '');
        if ($locale !== '' && config('Biotour')->idiomaValido($locale)) {
            $request->setLocale($locale);
            service('language')->setLocale($locale);
        }
    }

    protected function render(string $vista, array $datos = []): string
    {
        return view($vista, $datos);
    }
}
