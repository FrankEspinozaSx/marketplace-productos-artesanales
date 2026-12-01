@extends('layouts.marketplace')

@section('contenido')
<div class="bg-white border rounded-3 shadow-sm p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-1" style="color: var(--color-secundario);">Editar Producto Artesanal</h4>
            <p class="text-muted small mb-0">Actualiza precio, stock, descripción o fotografía del producto.</p>
        </div>
        <a href="{{ route('artesano.productos.index') }}" class="btn btn-outline-secondary btn-sm">
            Volver al Inventario
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('artesano.productos.update', $producto->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Nombre del Producto *</label>
                <input type="text" name="nombre" class="form-control" value="{{ old('nombre', $producto->nombre) }}" required>
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Categoría *</label>
                <select name="categoria" class="form-select" required>
                    @foreach ($categorias as $cat)
                        <option value="{{ $cat }}" {{ old('categoria', $producto->categoria) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Región de Origen</label>
                <select name="region" class="form-select">
                    @foreach ($regiones as $reg)
                        <option value="{{ $reg }}" {{ old('region', $producto->region ?? 'Huánuco') === $reg ? 'selected' : '' }}>{{ $reg }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Precio (S/) *</label>
                <input type="number" step="0.01" min="1" name="precio" class="form-control" value="{{ old('precio', $producto->precio) }}" required>
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Stock Disponible *</label>
                <input type="number" min="0" name="stock" class="form-control" value="{{ old('stock', $producto->stock) }}" required>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Cambiar Imagen (opcional)</label>
                <input type="file" name="imagen" class="form-control" accept="image/jpeg,image/png,image/webp">
                @if (!empty($producto->imagen))
                    <div class="mt-2 d-flex align-items-center gap-2">
                        <img src="{{ asset($producto->imagen) }}" alt="{{ $producto->nombre }}" class="rounded border" style="width: 56px; height: 56px; object-fit: cover;">
                        <span class="small text-muted">Imagen actual conservada si no eliges otra.</span>
                    </div>
                @endif
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold">Descripción Artesanal</label>
                <textarea name="descripcion" rows="3" class="form-control">{{ old('descripcion', $producto->descripcion) }}</textarea>
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-primario px-4 fw-semibold">
                Actualizar Producto
            </button>
            <a href="{{ route('artesano.productos.index') }}" class="btn btn-light border">
                Cancelar
            </a>
        </div>
    </form>
</div>
@endsection