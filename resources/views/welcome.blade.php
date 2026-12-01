@extends('layouts.marketplace')

@section('contenido')
<div class="bg-white border rounded-4 shadow-sm overflow-hidden mb-4">
    <div class="row g-0 align-items-center">
        <div class="col-lg-5 p-4 p-md-5">
            <span class="badge badge-acento px-3 py-2 mb-3 fw-semibold">
                Comercio Justo y Cultura Local • Huánuco
            </span>

            <h1 class="fw-bold mb-3" style="color: var(--color-secundario); line-height: 1.2;">
                Marketplace de Productos Artesanales Huanuqueño
            </h1>

            <p class="text-muted mb-4">
                Conectamos talleres artesanales y pequeños productores de Huánuco con compradores de todo el país, preservando nuestra tradición textil, cerámica y manualidad.
            </p>

            @auth
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ url('/dashboard') }}" class="btn btn-primario px-4 py-2 fw-semibold">
                        Ir a Mi Panel
                    </a>
                </div>
            @else
                <p class="small text-muted mb-3">
                    Inicia sesión o regístrate para explorar el catálogo o gestionar tu taller artesanal:
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('login') }}" class="btn btn-primario px-4 py-2 fw-semibold">
                        Iniciar Sesión
                    </a>
                    <a href="{{ route('register') }}" class="btn px-4 py-2 fw-semibold text-white" style="background-color: var(--color-secundario);">
                        Crear Cuenta
                    </a>
                </div>
            @endauth
        </div>

        <div class="col-lg-7">
            <img
                src="{{ asset('images/Portada_huanuco.jpg') }}"
                alt="Productos Artesanales Huanuqueño - Fabian E"
                class="img-fluid w-100 h-100"
                style="object-fit: cover; min-height: 360px;"
            >
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-md-4">
        <div class="bg-white p-4 border rounded-3 shadow-sm h-100">
            <h6 class="fw-bold mb-2" style="color: var(--color-secundario);">Artesanía 100% Huanuqueña</h6>
            <p class="small text-muted mb-0">
                Tejidos, cerámica, recuerdos de los Negritos de Huánuco y piezas elaboradas a mano por maestros locales.
            </p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="bg-white p-4 border rounded-3 shadow-sm h-100">
            <h6 class="fw-bold mb-2" style="color: var(--color-secundario);">Compra Directa y Segura</h6>
            <p class="small text-muted mb-0">
                Carrito en sesión en tiempo real y pagos rápidos mediante Yape / Plin, tarjeta o transferencia.
            </p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="bg-white p-4 border rounded-3 shadow-sm h-100">
            <h6 class="fw-bold mb-2" style="color: var(--color-secundario);">Apoyo al Productor Local</h6>
            <p class="small text-muted mb-0">
                Gestión transparente de stock, pedidos y valoraciones directas para fortalecer cada taller.
            </p>
        </div>
    </div>
</div>
@endsection