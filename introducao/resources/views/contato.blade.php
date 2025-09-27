@extends('layouts.main')


@section('title', 'Contato')


@section('content')


@foreach($teste as $teste)

<p>{{$teste -> title}}-- {{$teste -> description}} --{{$teste -> city}}</p>

@endforeach

@endsection

