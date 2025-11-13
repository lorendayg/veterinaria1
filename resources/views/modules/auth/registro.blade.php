@extends('layouts.main')
@section('titulo_pagina','Registro de usuario')

@section('contenido')
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="card mt-4">
                    <div class="card-body">
                        <h2>Registro de Usuario</h2>
                        <form action="{{ route('registrar')}}" method="post">
                            @csrf
                            @method('POST')
                            <label for="name">Nombre</label>
                            <input type="text" class="form-control" name="name" id="name">
                            <label for="email">Correo</label>
                            <input type="email" class="form-control" name="email" id="email">
                            <label for="password">Password</label>
                            <input type="password" class="form-control" name="password" id="password">
                            <button class="btn btn-outline-success mt-4">Registrarse</button>
                            <a href="{{route('login')}}" class="btn btn-outline-warning mt-4">Logearse</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection