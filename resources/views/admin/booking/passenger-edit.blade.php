@extends('adminlte::page')

@section('title', 'Editar pasajero')

@section('content_header')
<div class="row mb-2">
    <div class="col-sm">
        <h1>Editar pasajero</h1>
    </div>
    <div class="col-sm text-right">
        <a href="{{ route('admin.booking.show', $booking) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Volver a la reserva
        </a>
    </div>
</div>
@stop

@section('content')
    @include('admin.partials.flash')

    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title">Datos del pasajero — reserva {{ $booking->external_ref ?? '#'.$booking->id }}</h3>
        </div>
        <div class="card-body">
            <p class="text-muted">Corrige los datos identificativos. El precio y las tasas de la reserva no cambian.</p>

            <form action="{{ route('admin.booking.passengers.update', [$booking, $passenger]) }}" method="POST" data-disable-on-submit>
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="name">Nombre <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" maxlength="100"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $passenger->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="last_name">Apellidos <span class="text-danger">*</span></label>
                            <input type="text" name="last_name" id="last_name" maxlength="100"
                                class="form-control @error('last_name') is-invalid @enderror"
                                value="{{ old('last_name', $passenger->last_name) }}" required>
                            @error('last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="dni_passport">DNI / Pasaporte <span class="text-danger">*</span></label>
                            <input type="text" name="dni_passport" id="dni_passport" maxlength="20"
                                class="form-control @error('dni_passport') is-invalid @enderror"
                                value="{{ old('dni_passport', $passenger->dni_passport) }}" required>
                            @error('dni_passport')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="nationality">País de nacionalidad <span class="text-danger">*</span></label>
                            <input type="text" name="nationality" id="nationality" maxlength="{{ \App\Support\Countries::MAX_LENGTH }}" list="nationalities" autocomplete="off"
                                class="form-control @error('nationality') is-invalid @enderror"
                                value="{{ old('nationality', $passenger->nationality) }}" required>
                            @error('nationality')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="gender">Género <span class="text-danger">*</span></label>
                            @php $currentGender = strtolower((string) old('gender', $passenger->gender)); @endphp
                            <select name="gender" id="gender" class="form-control @error('gender') is-invalid @enderror" required>
                                <option value="male" {{ $currentGender === 'male' ? 'selected' : '' }}>Hombre</option>
                                <option value="female" {{ $currentGender === 'female' ? 'selected' : '' }}>Mujer</option>
                            </select>
                            @error('gender')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="date_of_birth">Fecha de nacimiento <span class="text-danger">*</span></label>
                            <input type="date" name="date_of_birth" id="date_of_birth"
                                class="form-control @error('date_of_birth') is-invalid @enderror"
                                value="{{ old('date_of_birth', $passenger->date_of_birth?->format('Y-m-d')) }}" required>
                            @error('date_of_birth')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                @include('partials.nationalities')
                <button type="submit" class="btn btn-primary">Guardar cambios</button>
            </form>
        </div>
    </div>
    @include('admin.partials.disable-on-submit')
@stop
