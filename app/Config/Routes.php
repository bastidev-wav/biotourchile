<?php

use CodeIgniter\Router\RouteCollection;

$routes->group('api/v1', ['namespace' => 'App\Controllers\Api\V1', 'filter' => 'apicors'], static function (RouteCollection $routes): void {

    $routes->options('(:any)', static fn () => service('response')->setStatusCode(204));

    $routes->get('ping', static fn () => service('response')->setJSON([
        'ok'   => true,
        'data' => ['servicio' => 'biotour-api', 'version' => 'v1', 'hora' => date('c')],
    ]));

    $routes->post('auth/registro', 'Auth::registro');
    $routes->post('auth/login', 'Auth::login');
    $routes->post('auth/refresh', 'Auth::refresh');
    $routes->post('auth/logout', 'Auth::logout');

    $routes->post('auth/social', 'Auth::social');

    $routes->get('categorias', 'Catalogo::categorias');
    $routes->get('ofertas', 'Catalogo::ofertas');
    $routes->get('ofertas/destacados', 'Catalogo::destacados');
    $routes->get('ofertas/cerca', 'Catalogo::cerca');
    $routes->get('ofertas/(:num)', 'Catalogo::ficha/$1');

    $routes->get('contenido/(:segment)', 'Contenido::lista/$1');
    $routes->get('contenido/(:segment)/(:segment)', 'Contenido::ver/$1/$2');

    $routes->group('', ['filter' => 'apiauth'], static function (RouteCollection $routes): void {
        $routes->get('auth/me', 'Auth::me');

        $routes->get('perfil', 'Perfil::ver');
        $routes->put('perfil', 'Perfil::actualizar');
        $routes->post('perfil', 'Perfil::actualizar');

        $routes->post('dispositivo', 'Dispositivos::registrar');
        $routes->delete('dispositivo', 'Dispositivos::eliminar');

        $routes->group('reservas', ['filter' => 'apirol:viajero'], static function (RouteCollection $routes): void {
            $routes->get('', 'Reservas::index');
            $routes->post('', 'Reservas::crear');
            $routes->get('(:segment)', 'Reservas::ver/$1');
            $routes->post('(:segment)/cancelar', 'Reservas::cancelar/$1');
            $routes->post('(:segment)/resena', 'Reservas::resenar/$1');
            $routes->get('(:segment)/pago', 'Reservas::pago/$1');
            $routes->post('(:segment)/pago', 'Reservas::subirPago/$1');
        });

        $routes->group('favoritos', ['filter' => 'apirol:viajero'], static function (RouteCollection $routes): void {
            $routes->get('', 'Favoritos::index');
            $routes->post('(:num)', 'Favoritos::agregar/$1');
            $routes->delete('(:num)', 'Favoritos::quitar/$1');
        });

        $routes->get('conversaciones', 'Mensajeria::index');
        $routes->post('conversaciones', 'Mensajeria::iniciar');
        $routes->get('conversaciones/(:num)', 'Mensajeria::ver/$1');
        $routes->post('conversaciones/(:num)/mensajes', 'Mensajeria::enviar/$1');

        $routes->get('mensajes/(:num)/adjunto', 'Mensajeria::adjunto/$1');

        $routes->group('emprendedor', ['namespace' => 'App\Controllers\Api\V1\Emprendedor', 'filter' => 'apirol:pyme'], static function (RouteCollection $routes): void {

            $routes->get('resumen', 'Panel::resumen');
            $routes->get('resenas', 'Panel::resenas');
            $routes->get('catalogos', 'Panel::catalogos');

            $routes->post('dispositivo', 'Dispositivos::registrar');
            $routes->delete('dispositivo', 'Dispositivos::eliminar');
            $routes->get('perfil', 'Panel::perfil');
            $routes->put('perfil', 'Panel::actualizarPerfil');
            $routes->post('perfil', 'Panel::actualizarPerfil');

            $routes->get('reservas', 'Reservas::index');
            $routes->get('agenda', 'Reservas::agenda');
            $routes->get('reservas/(:segment)', 'Reservas::ver/$1');
            $routes->post('reservas/(:segment)/aprobar', 'Reservas::aprobar/$1');
            $routes->post('reservas/(:segment)/rechazar', 'Reservas::rechazar/$1');
            $routes->post('reservas/(:segment)/conversacion', 'Reservas::conversacion/$1');

            $routes->get('ofertas', 'Ofertas::index');
            $routes->post('ofertas', 'Ofertas::crear');
            $routes->get('ofertas/(:num)', 'Ofertas::ver/$1');
            $routes->put('ofertas/(:num)', 'Ofertas::actualizar/$1');
            $routes->post('ofertas/(:num)', 'Ofertas::actualizar/$1');
            $routes->post('ofertas/(:num)/fotos', 'Ofertas::fotos/$1');
            $routes->post('ofertas/(:num)/pausar', 'Ofertas::pausar/$1');
            $routes->post('ofertas/(:num)/activar', 'Ofertas::activar/$1');
        });
    });
});

$routes->group('', ['namespace' => 'App\Controllers\Portal'], static function (RouteCollection $routes): void {
    $routes->get('/', 'Home::index');

    $routes->get('sitemap.xml', 'Seo::sitemap');

    $routes->get('buscar', 'Busqueda::index');
    $routes->get('cerca-de-mi', 'Busqueda::cerca');
    $routes->get('planifica', 'Planifica::index');
    $routes->post('planifica', 'Planifica::resultado');

    $routes->get('destinos', 'Listado::destinos');
    $routes->get('ofertas/(:segment)', 'Ficha::ver/$1');
    $routes->get('categorias/(:segment)', 'Listado::categoria/$1');
    $routes->get('comunas/(:segment)', 'Listado::comuna/$1');

    $routes->get('media/(:segment)/(:segment)', 'Media::servir/$1/$2');

    $routes->get('registro', 'Auth::registro');
    $routes->post('registro', 'Auth::procesarRegistro');
    $routes->get('login', 'Auth::login');
    $routes->post('login', 'Auth::procesarLogin');
    $routes->get('logout', 'Auth::logout');
    $routes->get('recuperar', 'Auth::recuperar');
    $routes->post('recuperar', 'Auth::procesarRecuperar');
    $routes->get('restablecer/(:segment)', 'Auth::restablecer/$1');
    $routes->post('restablecer/(:segment)', 'Auth::procesarRestablecer/$1');

    $routes->get('auth/google', 'Auth::google');
    $routes->get('auth/google/callback', 'Auth::googleCallback');

    $routes->get('auth/facebook', 'Auth::facebook');
    $routes->get('auth/facebook/callback', 'Auth::facebookCallback');

    $routes->get('idioma/(:segment)', 'Idioma::set/$1');

    $routes->get('moneda/(:segment)', 'Moneda::set/$1');

    $routes->get('planes', 'Planes::index');
    $routes->post('planes/solicitar', 'Planes::solicitar');

    $routes->get('planes/pagar/(:num)', 'Planes::pagar/$1');
    $routes->get('planes/checkout/(:segment)', 'Planes::checkout/$1');
    $routes->post('planes/checkout/(:segment)', 'Planes::confirmarPago/$1');
    $routes->get('planes/retorno/(:segment)', 'Planes::retornoPago/$1');
    $routes->get('planes/cancelar/(:segment)', 'Planes::cancelarPago/$1');

    $routes->post('planes/pago/webhook', 'Planes::webhook');
    $routes->get('planes/pago/webhook', 'Planes::webhook');

    $routes->get('suma-tu-negocio', 'SumaTuNegocio::index');
    $routes->post('suma-tu-negocio', 'SumaTuNegocio::enviar');

    $routes->get('carrito', 'Carrito::index');
    $routes->post('carrito/agregar', 'Carrito::agregar');
    $routes->post('carrito/actualizar', 'Carrito::actualizar');
    $routes->post('carrito/(:num)/quitar', 'Carrito::quitar/$1');
    $routes->post('carrito/vaciar', 'Carrito::vaciar');
    $routes->post('carrito/cupon', 'Carrito::cupon');
    $routes->post('carrito/cupon/quitar', 'Carrito::quitarCupon');
    $routes->get('carrito/pago', 'Carrito::pago');

    $routes->get('quienes-somos', 'Paginas::quienesSomos');
    $routes->get('contacto', 'Paginas::contacto');
    $routes->post('contacto', 'Paginas::enviarContacto');
    $routes->get('privacidad', 'Paginas::privacidad');
    $routes->get('eliminar-mis-datos', 'Paginas::eliminarDatos');
    $routes->get('terminos', 'Paginas::terminos');
    $routes->get('terminos/viajeros', 'Paginas::terminosViajeros');
    $routes->get('terminos/emprendedores', 'Paginas::terminosEmprendedores');
    $routes->get('blog', 'Paginas::blog');
    $routes->get('blog/(:segment)', 'Paginas::contenido/blog/$1');
    $routes->get('rutas', 'Paginas::rutas');
    $routes->get('rutas/(:segment)', 'Paginas::contenido/ruta/$1');
    $routes->get('eventos', 'Paginas::eventos');
    $routes->get('eventos/(:segment)', 'Paginas::contenido/evento/$1');
});

$routes->get('mensajes/adjunto/(:num)', 'Portal\MensajeAdjunto::ver/$1', ['filter' => 'rol:viajero,pyme']);

$routes->get('reservar/(:num)', 'Portal\Reserva::form/$1');
$routes->get('reservar/ocupadas/(:num)', 'Portal\Reserva::ocupadas/$1');
$routes->post('reservar/confirmar', 'Portal\Reserva::confirmar');

$routes->group('cuenta', ['filter' => 'rol:viajero'], static function (RouteCollection $routes): void {
    $routes->get('', 'Cuenta::index');
    $routes->get('reservas', 'Cuenta::reservas');
    $routes->get('reservas/comprobante/(:segment)', 'Cuenta::comprobante/$1');
    $routes->get('reservas/pagar/(:segment)', 'Cuenta::pagar/$1');
    $routes->post('reservas/pagar/(:segment)', 'Cuenta::subirComprobante/$1');
    $routes->post('reservas/cancelar', 'Cuenta::cancelar');
    $routes->post('reservas/calificar', 'Cuenta::calificar');

    $routes->get('favoritos', 'Cuenta::favoritos');
    $routes->get('favoritos/ids', 'Cuenta::favoritosIds');
    $routes->post('favoritos/alternar', 'Cuenta::favoritosAlternar');
    $routes->get('perfil', 'Cuenta::perfil');
    $routes->post('perfil', 'Cuenta::guardarPerfil');
    $routes->post('password', 'Cuenta::cambiarPassword');

    $routes->get('mensajes', 'Cuenta::mensajes');
    $routes->post('mensajes/iniciar', 'Cuenta::iniciarMensaje');
    $routes->get('mensajes/(:num)', 'Cuenta::conversacion/$1');
    $routes->post('mensajes/(:num)', 'Cuenta::enviarMensaje/$1');
});

$routes->group('emprendedor', ['filter' => 'rol:pyme'], static function (RouteCollection $routes): void {
    $routes->get('', 'Emprendedor::index');
    $routes->get('reservas', 'Emprendedor::reservas');
    $routes->post('reservas/estado', 'Emprendedor::cambiarEstado');

    $routes->get('ofertas', 'Emprendedor::ofertas');
    $routes->get('ofertas/(:num)/editar', 'Emprendedor::editarOferta/$1');
    $routes->post('ofertas/(:num)/editar', 'Emprendedor::actualizarOferta/$1');
    $routes->post('ofertas/(:num)/estado', 'Emprendedor::cambiarEstadoOferta/$1');

    $routes->get('estadisticas', 'Emprendedor::estadisticas');
    $routes->get('resenas', 'Emprendedor::resenas');
    $routes->post('resenas/responder', 'Emprendedor::responderResena');
    $routes->get('publicar', 'Emprendedor::publicar');
    $routes->post('publicar', 'Emprendedor::guardarPublicacion');

    $routes->get('mensajes', 'Emprendedor::mensajes');
    $routes->get('mensajes/(:num)', 'Emprendedor::conversacion/$1');
    $routes->post('mensajes/(:num)', 'Emprendedor::enviarMensaje/$1');

    $routes->get('perfil', 'Emprendedor::perfil');
    $routes->post('perfil', 'Emprendedor::actualizarPerfil');
    $routes->post('password', 'Emprendedor::cambiarPassword');
});

$routes->group('admin', ['namespace' => 'App\Controllers\Admin'], static function (RouteCollection $routes): void {

    $routes->get('login', 'Auth::login');
    $routes->post('login', 'Auth::procesarLogin');
    $routes->get('logout', 'Auth::logout');

    $routes->get('manifest.webmanifest', 'Pwa::manifest');
    $routes->get('sw.js', 'Pwa::serviceWorker');
    $routes->get('offline', 'Pwa::offline');

    $routes->group('', ['filter' => 'rol:administradora'], static function (RouteCollection $routes): void {
        $routes->get('', 'Dashboard::index');
        $routes->get('dashboard', 'Dashboard::index');

        $routes->get('pymes', 'Pymes::index');
        $routes->get('pymes/sii', 'Pymes::sii');
        $routes->get('pymes/(:num)/comprobante', 'Pymes::comprobante/$1');
        $routes->get('pymes/nueva', 'Pymes::nueva');
        $routes->post('pymes', 'Pymes::crear');
        $routes->get('pymes/(:num)/editar', 'Pymes::editar/$1');
        $routes->post('pymes/(:num)', 'Pymes::actualizar/$1');
        $routes->post('pymes/(:num)/estado', 'Pymes::cambiarEstado/$1');
        $routes->post('pymes/(:num)/sancion', 'Pymes::sancionar/$1');
        $routes->post('pymes/(:num)/eliminar', 'Pymes::eliminar/$1');

        $routes->get('ofertas', 'Ofertas::index');
        $routes->get('ofertas/nueva', 'Ofertas::nueva');
        $routes->post('ofertas', 'Ofertas::crear');
        $routes->get('ofertas/(:num)/editar', 'Ofertas::editar/$1');
        $routes->post('ofertas/(:num)', 'Ofertas::actualizar/$1');
        $routes->post('ofertas/(:num)/estado', 'Ofertas::cambiarEstado/$1');

        $routes->get('ofertas/(:num)/media', 'Media::index/$1');
        $routes->post('ofertas/(:num)/media', 'Media::subir/$1');
        $routes->post('media/(:num)/eliminar', 'Media::eliminar/$1');
        $routes->post('ofertas/(:num)/media/orden', 'Media::reordenar/$1');

        $routes->get('cambios', 'Cambios::index');
        $routes->post('cambios/(:num)/aprobar', 'Cambios::aprobar/$1');
        $routes->post('cambios/(:num)/rechazar', 'Cambios::rechazar/$1');

        $routes->post('solicitudes-pyme/(:num)/rechazar', 'Cambios::rechazarPyme/$1');

        $routes->get('reportes', 'Reportes::index');
        $routes->get('estadisticas', 'Reportes::index');
        $routes->get('reportes/excel', 'Reportes::exportarExcel');
        $routes->get('reportes/excel.xlsx', 'Reportes::exportarXlsx');
        $routes->get('reportes/visual', 'Reportes::reporteVisual');
        $routes->get('reportes/reservas.csv', 'Reportes::exportarReservas');

        $routes->get('resenas', 'Resenas::index');
        $routes->post('resenas/modo', 'Resenas::modo');
        $routes->get('resenas/(:num)', 'Resenas::ver/$1');
        $routes->post('resenas/(:num)/moderar', 'Resenas::moderar/$1');
        $routes->post('resenas/(:num)/ocultar', 'Resenas::ocultar/$1');
        $routes->post('resenas/(:num)/mostrar', 'Resenas::mostrar/$1');

        $routes->get('reservas', 'Reservas::index');
        $routes->get('reservas/(:num)', 'Reservas::ver/$1');
        $routes->get('pagos', 'Pagos::index');
        $routes->get('mensajes', 'Mensajes::index');
        $routes->get('mensajes/(:num)', 'Mensajes::ver/$1');

        $routes->get('avisos', 'Avisos::index');
        $routes->post('avisos/enviar', 'Avisos::enviar');

        $routes->get('banners', 'Banners::index');
        $routes->get('banners/nuevo', 'Banners::nuevo');
        $routes->post('banners', 'Banners::crear');
        $routes->get('banners/(:num)/editar', 'Banners::editar/$1');
        $routes->post('banners/(:num)', 'Banners::actualizar/$1');
        $routes->post('banners/(:num)/eliminar', 'Banners::eliminar/$1');

        $routes->get('usuarios', 'Usuarios::index');
        $routes->post('usuarios/crear', 'Usuarios::crear');
        $routes->post('usuarios/(:num)/rol', 'Usuarios::cambiarRol/$1');
        $routes->post('usuarios/(:num)/estado', 'Usuarios::cambiarEstado/$1');
        $routes->post('usuarios/(:num)/sancion', 'Usuarios::sancionar/$1');

        $routes->get('catalogos', 'Catalogos::index');
        $routes->post('catalogos/comuna/(:num)', 'Catalogos::alternarComuna/$1');
        $routes->get('catalogos/comuna/(:num)/editar', 'Catalogos::editarComuna/$1');
        $routes->post('catalogos/comuna/(:num)/actualizar', 'Catalogos::actualizarComuna/$1');
        $routes->post('catalogos/comuna', 'Catalogos::crearComuna');
        $routes->post('catalogos/categoria', 'Catalogos::crearCategoria');
        $routes->post('catalogos/etiqueta', 'Catalogos::crearEtiqueta');
        $routes->post('catalogos/etiqueta/(:num)/eliminar', 'Catalogos::eliminarEtiqueta/$1');
        $routes->post('catalogos/visibilidad', 'Catalogos::guardarVisibilidad');
        $routes->post('catalogos/demo', 'Catalogos::guardarDemo');

        $routes->get('comisiones', 'Comisiones::index');
        $routes->get('comisiones/csv', 'Comisiones::exportarCsv');
        $routes->post('comisiones/(:num)/cobrar', 'Comisiones::marcarCobrada/$1');

        $routes->get('cupones', 'Cupones::index');
        $routes->get('cupones/nuevo', 'Cupones::nuevo');
        $routes->post('cupones', 'Cupones::crear');
        $routes->get('cupones/(:num)/editar', 'Cupones::editar/$1');
        $routes->post('cupones/(:num)', 'Cupones::actualizar/$1');
        $routes->post('cupones/(:num)/alternar', 'Cupones::alternar/$1');
        $routes->post('cupones/(:num)/eliminar', 'Cupones::eliminar/$1');

        $routes->get('planes', 'Planes::index');
        $routes->get('planes/(:num)/editar', 'Planes::editar/$1');
        $routes->post('planes/(:num)', 'Planes::actualizar/$1');
        $routes->post('planes/(:num)/alternar', 'Planes::alternar/$1');

        $routes->get('parametros', 'Parametros::index');
        $routes->post('parametros', 'Parametros::guardar');

        $routes->get('contenido', 'Contenido::index');
        $routes->get('contenido/nuevo', 'Contenido::nuevo');
        $routes->post('contenido', 'Contenido::crear');
        $routes->post('contenido/subir-imagen', 'Contenido::subirImagen');
        $routes->get('contenido/(:num)/editar', 'Contenido::editar/$1');
        $routes->post('contenido/(:num)/editar', 'Contenido::actualizar/$1');
        $routes->post('contenido/(:num)/eliminar', 'Contenido::eliminar/$1');
    });
});

$routes->set404Override('App\Controllers\Errores::noEncontrado');
