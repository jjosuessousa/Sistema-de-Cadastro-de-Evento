@extends('layouts.main')

@section('title', 'HDC Events - Criar Evento')

@section('content')
<div id="create-event-container" class="col-md-6 offset-md-3">
    <h1>Crie o seu evento</h1>
    <form action="/events" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label for="image">Imagem do Evento:</label>
            <input type="file" class="form-control-file" id="image" name="image">
        </div>
        <div class="form-group">
            <label for="title">Evento:</label>
            <input type="text" class="form-control" id="title" name="title" placeholder="Título do evento">
        </div>
        <div class="form-group">
            <label for="title">Cidade:</label>
            <input type="text" class="form-control" id="city" name="city" placeholder="Local do evento">
            
        </div>
        <div class="form-group">
            <label for="title">O evento é Privado:</label>
            <select name="private" id="private" class="form-control">
                <option value="0">Nao</option>
                <option value="1">Sim</option>
            </select>
        </div>
        <div class="form-group">
            <label for="title">Descriçao:</label>
            <textarea name="description" id="description" class="form-control" placeholder="oque vai acontecer no evento"></textarea>
        </div>

       <button type="submit" class="btn btn-primary">Criar Evento</button>
    </form>
</div>
@endsection
