<?php

declare(strict_types=1);

namespace App\Controllers\Api\V1;

use App\Controllers\Api\BaseApi;
use App\Libraries\ServicioJwt;
use App\Models\ConsentimientoModel;
use App\Models\EstadoModel;
use App\Models\PymeModel;
use App\Models\RefreshTokenModel;
use App\Models\UsuarioModel;
use App\Models\ViajeroModel;
use CodeIgniter\HTTP\ResponseInterface;

class Auth extends BaseApi
{

    public function registro(): ResponseInterface
    {
        if (! $this->limite('registro', 5, MINUTE)) {
            return $this->error('demasiados_intentos', 'Demasiados intentos. Espera un momento.', 429);
        }

        $datos = [
            'nombre'    => trim((string) $this->dato('nombre', '')),
            'apellidos' => trim((string) $this->dato('apellidos', '')),
            'email'     => strtolower(trim((string) $this->dato('email', ''))),
            'password'  => (string) $this->dato('password', ''),
            'telefono'  => trim((string) $this->dato('telefono', '')),
            'pais'      => trim((string) $this->dato('pais', '')) ?: 'Chile',
        ];

        $validacion = service('validation');
        $validacion->setRules([
            'nombre'    => 'required|min_length[2]|max_length[100]',
            'apellidos' => 'required|min_length[2]|max_length[100]',
            'email'     => 'required|valid_email|is_unique[usuario.email]|max_length[150]',
            'password'  => 'required|min_length[8]|max_length[72]',
            'telefono'  => 'permit_empty|max_length[20]',
        ], [
            'email'    => ['is_unique' => 'Ya existe una cuenta con ese correo.'],
            'password' => ['min_length' => 'La contraseña debe tener al menos 8 caracteres.'],
        ]);

        if (! $validacion->run($datos)) {
            return $this->validacion($validacion->getErrors());
        }

        $usuarioModel = new UsuarioModel();
        $estadoModel  = new EstadoModel();

        $id = (int) $usuarioModel->insert([
            'rol_id'        => $usuarioModel->rolId('viajero'),
            'estado_id'     => $estadoModel->id('usuario', 'activo'),
            'nombre'        => $datos['nombre'],
            'apellidos'     => $datos['apellidos'],
            'email'         => $datos['email'],
            'telefono'      => $datos['telefono'] ?: null,
            'password_hash' => password_hash($datos['password'], PASSWORD_DEFAULT),
            'creado_en'     => date('Y-m-d H:i:s'),
        ], true);

        (new ConsentimientoModel())->registrar($id);
        $viajeroModel = new ViajeroModel();
        $viajeroModel->asegurar($id);
        $perfil = $viajeroModel->porUsuario($id);
        $viajeroModel->update($perfil['id'], ['pais' => $datos['pais']]);

        $usuario = $usuarioModel->conRol($id);

        return $this->exito($this->emitirTokens($usuario), 201);
    }

    public function login(): ResponseInterface
    {
        if (! $this->limite('login', 10, MINUTE)) {
            return $this->error('demasiados_intentos', 'Demasiados intentos. Espera un momento.', 429);
        }

        $email = strtolower(trim((string) $this->dato('email', '')));
        $pass  = (string) $this->dato('password', '');

        if ($email === '' || $pass === '') {
            return $this->error('credenciales', 'Ingresa correo y contraseña.', 400);
        }

        $model   = new UsuarioModel();
        $usuario = $model->porEmail($email);

        if ($usuario && $model->estaBloqueado($usuario)) {
            return $this->error('bloqueado', 'Cuenta bloqueada temporalmente por intentos fallidos.', 423);
        }

        if (! $usuario || empty($usuario['password_hash']) || ! password_verify($pass, $usuario['password_hash'])) {
            if ($usuario) {
                $model->registrarFallo($usuario);
            }

            return $this->error('credenciales', 'Correo o contraseña incorrectos.', 401);
        }

        $model->reiniciarIntentos((int) $usuario['id']);

        if ($model->estaInactiva($usuario)) {
            return $this->error('inactiva', 'Tu cuenta esta desactivada.', 403);
        }

        if (($usuario['sancion'] ?? 'ninguna') === 'suspendida'
            && (empty($usuario['sancion_hasta']) || $usuario['sancion_hasta'] >= date('Y-m-d'))) {
            return $this->error('suspendida', 'Tu cuenta esta suspendida temporalmente.', 403);
        }

        $conRol = $model->conRol((int) $usuario['id']);

        if (! in_array($conRol['rol'] ?? '', config('Jwt')->rolesApp, true)) {
            return $this->error('rol_no_permitido', 'Esta cuenta no puede usar la app.', 403);
        }

        return $this->exito($this->emitirTokens($conRol));
    }

    public function refresh(): ResponseInterface
    {
        $token = trim((string) $this->dato('refresh_token', ''));
        if ($token === '') {
            return $this->error('falta_token', 'Falta el refresh_token.', 400);
        }

        $model    = new RefreshTokenModel();
        $registro = $model->porToken($token);

        if (! $registro) {
            return $this->error('token_invalido', 'Refresh token invalido.', 401);
        }

        if (! $model->vigente($registro)) {
            if ((int) $registro['revocado'] === 1) {
                $model->revocarFamilia($registro['familia']);
            }

            return $this->error('token_invalido', 'Refresh token expirado o revocado.', 401);
        }

        $usuario = (new UsuarioModel())->conRol((int) $registro['usuario_id']);
        if (! $usuario) {
            return $this->error('token_invalido', 'La cuenta ya no existe.', 401);
        }

        $jwt          = new ServicioJwt();
        $nuevoRefresh = $jwt->nuevoRefresh();
        $model->rotar((int) $registro['id'], $nuevoRefresh);
        $model->registrar(
            (int) $usuario['id'],
            $nuevoRefresh,
            $registro['familia'],
            $jwt->ttlRefresh(),
            $this->request->getUserAgent()->getAgentString(),
            $this->request->getIPAddress()
        );

        return $this->exito([
            'access_token'  => $jwt->emitirAcceso($usuario),
            'refresh_token' => $nuevoRefresh,
            'token_type'    => 'Bearer',
            'expires_in'    => $jwt->ttlAcceso(),
            'usuario'       => $this->perfilPublico($usuario),
        ]);
    }

    public function logout(): ResponseInterface
    {
        $token = trim((string) $this->dato('refresh_token', ''));
        if ($token !== '') {
            (new RefreshTokenModel())->revocar($token);
        }

        return $this->exito(['mensaje' => 'Sesion cerrada.']);
    }

    public function me(): ResponseInterface
    {
        $usuario = (new UsuarioModel())->conRol((int) $this->usuarioId());
        if (! $usuario) {
            return $this->noEncontrado('Usuario no encontrado.');
        }

        return $this->exito($this->perfilPublico($usuario));
    }

    public function social(): ResponseInterface
    {
        if (! $this->limite('social', 20, MINUTE)) {
            return $this->error('demasiados_intentos', 'Demasiados intentos. Espera un momento.', 429);
        }

        $proveedor = strtolower(trim((string) $this->dato('proveedor', '')));
        $token     = trim((string) $this->dato('token', ''));
        if ($token === '') {
            return $this->error('falta_token', 'Falta el token del proveedor.', 400);
        }

        if ($proveedor === 'google') {
            $perfil = $this->perfilGoogle($token);
        } elseif ($proveedor === 'facebook') {
            $perfil = $this->perfilFacebook($token);
        } else {
            return $this->error('proveedor', 'Proveedor no soportado.', 400);
        }

        if ($perfil === null) {
            return $this->error('token_invalido', 'No pudimos validar tu cuenta con el proveedor.', 401);
        }

        $usuario = $this->viajeroDesdeSocial($perfil);

        if (! in_array($usuario['rol'] ?? '', config('Jwt')->rolesApp, true)) {
            return $this->error('rol_no_permitido', 'Esta cuenta no puede usar la app.', 403);
        }

        return $this->exito($this->emitirTokens($usuario));
    }

    private function perfilGoogle(string $token): ?array
    {
        $g = null;

        try {

            $resp = service('curlrequest')->get('https://oauth2.googleapis.com/tokeninfo', [
                'query'       => ['id_token' => $token],
                'http_errors' => false,
                'timeout'     => 8,
            ]);
            if ($resp->getStatusCode() === 200) {
                $datos = json_decode((string) $resp->getBody(), true);
                if (is_array($datos) && ! empty($datos['sub'])) {

                    $cfg        = config('Biotour');
                    $permitidos = array_values(array_filter(array_map('trim', array_merge(
                        [$cfg->googleClientId],
                        explode(',', $cfg->googleAppClientIds)
                    ))));
                    if ($permitidos !== [] && ! in_array((string) ($datos['aud'] ?? ''), $permitidos, true)) {
                        log_message('error', 'Google social: aud no permitido (' . ($datos['aud'] ?? '') . ')');
                    } else {
                        $g = $datos;
                    }
                }
            }

            if ($g === null) {
                $resp = service('curlrequest')->get('https://www.googleapis.com/oauth2/v3/userinfo', [
                    'headers'     => ['Authorization' => 'Bearer ' . $token],
                    'http_errors' => false,
                    'timeout'     => 8,
                ]);
                if ($resp->getStatusCode() === 200) {
                    $datos = json_decode((string) $resp->getBody(), true);
                    if (is_array($datos) && ! empty($datos['sub'])) {
                        $g = $datos;
                    }
                }
            }
        } catch (\Throwable $e) {
            log_message('error', 'Google social: ' . $e->getMessage());

            return null;
        }

        if (! is_array($g) || empty($g['sub'])) {
            return null;
        }

        $partes = preg_split('/\s+/', trim((string) ($g['name'] ?? '')), 2) ?: [];

        return [
            'campo'     => 'google_id',
            'id'        => (string) $g['sub'],
            'email'     => strtolower((string) ($g['email'] ?? '')),
            'nombre'    => $g['given_name']  ?? ($partes[0] ?? 'Viajero'),
            'apellidos' => $g['family_name'] ?? ($partes[1] ?? ''),
            'picture'   => $g['picture'] ?? null,
        ];
    }

    private function perfilFacebook(string $accessToken): ?array
    {
        $cfg   = config('Biotour');
        $query = [
            'fields'       => 'id,name,first_name,last_name,email,picture.type(large)',
            'access_token' => $accessToken,
        ];
        if ($cfg->facebookClientSecret !== '') {
            $query['appsecret_proof'] = hash_hmac('sha256', $accessToken, $cfg->facebookClientSecret);
        }

        try {
            $resp = service('curlrequest')->get('https://graph.facebook.com/v19.0/me', [
                'query'       => $query,
                'http_errors' => false,
                'timeout'     => 8,
            ]);
            if ($resp->getStatusCode() !== 200) {
                return null;
            }
            $f = json_decode((string) $resp->getBody(), true);
        } catch (\Throwable $e) {
            log_message('error', 'Facebook social: ' . $e->getMessage());

            return null;
        }

        if (! is_array($f) || empty($f['id'])) {
            return null;
        }

        return [
            'campo'     => 'facebook_id',
            'id'        => (string) $f['id'],
            'email'     => strtolower((string) ($f['email'] ?? '')),
            'nombre'    => $f['first_name'] ?? ($f['name'] ?? 'Viajero'),
            'apellidos' => $f['last_name'] ?? '',
            'picture'   => $f['picture']['data']['url'] ?? null,
        ];
    }

    private function viajeroDesdeSocial(array $p): array
    {
        $model       = new UsuarioModel();
        $estadoModel = new EstadoModel();
        $campo       = $p['campo'];
        $metodo      = $campo === 'google_id' ? 'porGoogleId' : 'porFacebookId';

        $usuario = $model->{$metodo}($p['id']);
        if (! $usuario && $p['email'] !== '') {
            $usuario = $model->porEmail($p['email']);
        }

        if (! $usuario) {
            $prefijo = $campo === 'google_id' ? 'google_' : 'facebook_';
            $id = (int) $model->insert([
                'rol_id'    => $model->rolId('viajero'),
                'estado_id' => $estadoModel->id('usuario', 'activo'),
                'nombre'    => mb_substr((string) $p['nombre'], 0, 100),
                'apellidos' => mb_substr((string) $p['apellidos'], 0, 100),
                'email'     => $p['email'] !== '' ? $p['email'] : ($prefijo . $p['id'] . '@sin-correo.local'),
                $campo      => $p['id'],
                'creado_en' => date('Y-m-d H:i:s'),
            ], true);

            (new ConsentimientoModel())->registrar($id);
            $viajeroModel = new ViajeroModel();
            $viajeroModel->asegurar($id);
            $perfil = $viajeroModel->porUsuario($id);
            $viajeroModel->update($perfil['id'], [
                'avatar_ruta' => $p['picture'],
                'pais'        => 'Chile',
            ]);

            return $model->conRol($id);
        }

        if (empty($usuario[$campo])) {
            $model->update((int) $usuario['id'], [$campo => $p['id']]);
        }

        return $model->conRol((int) $usuario['id']);
    }

    private function emitirTokens(array $usuario): array
    {
        $jwt     = new ServicioJwt();
        $access  = $jwt->emitirAcceso($usuario);
        $refresh = $jwt->nuevoRefresh();
        $familia = $jwt->nuevaFamilia();

        (new RefreshTokenModel())->registrar(
            (int) $usuario['id'],
            $refresh,
            $familia,
            $jwt->ttlRefresh(),
            $this->request->getUserAgent()->getAgentString(),
            $this->request->getIPAddress()
        );

        return [
            'access_token'  => $access,
            'refresh_token' => $refresh,
            'token_type'    => 'Bearer',
            'expires_in'    => $jwt->ttlAcceso(),
            'usuario'       => $this->perfilPublico($usuario),
        ];
    }

    private function perfilPublico(array $usuario): array
    {
        $avatar = null;
        $pymeId = null;

        if (($usuario['rol'] ?? '') === 'viajero') {
            $perfil = (new ViajeroModel())->porUsuario((int) $usuario['id']);
            $avatar = avatar_url($perfil['avatar_ruta'] ?? null);
        } elseif (($usuario['rol'] ?? '') === 'pyme') {
            $pyme   = (new PymeModel())->porUsuario((int) $usuario['id']);
            $avatar = avatar_url($pyme['logo_ruta'] ?? null);
            $pymeId = $pyme ? (int) $pyme['id'] : null;
        }

        return [
            'id'       => (int) $usuario['id'],
            'nombre'   => $usuario['nombre'],
            'apellidos'=> $usuario['apellidos'] ?? '',
            'email'    => $usuario['email'],
            'rol'      => $usuario['rol'],
            'telefono' => $usuario['telefono'] ?? null,
            'avatar'   => $avatar,
            'pyme_id'  => $pymeId,
        ];
    }

    private function limite(string $accion, int $max, int $segundos): bool
    {

        $clave = 'api-' . $accion . '-' . md5((string) $this->request->getIPAddress());

        return service('throttler')->check($clave, $max, $segundos);
    }
}
