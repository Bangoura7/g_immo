@extends('Admin.admin')

@section('titre', $property->exists ? "Editer un bien ": "Creer un bien")

@section('content')

    <h1>@yield('titre')</h1>
    <form 
        class="vstack gap-2"
        action="{{ $property->exists ? route('admin.property.update', $property) : route('admin.property.store') }}" 
        method="POST"
    >

        @csrf

        @method($property->exists ? 'PUT' : 'POST')


        <div class="row">

            @include('shared.input', ['class' => 'col','label' => 'Titre','name' => 'title','value' =>  $property->title,])

            <div class="col row">

                @include('shared.input', ['class' => 'col','name' => 'surface','value' =>  $property->surface,])
                @include('shared.input', ['class' => 'col','name' => 'price', 'label' => 'Prix','value' =>  $property->price,])

            </div>

        </div>

        @include('shared.input', ['type' => 'textarea','name' => 'description', 'value' => $property->description,])

        <div class="row">

            @include('shared.input', ['class' => 'col','name' => 'rooms', 'label' => 'Piece','value' =>  $property->rooms,])
            @include('shared.input', ['class' => 'col','name' => 'bedrooms', 'label' => 'Chambre','value' =>  $property->bedrooms,])
            @include('shared.input', ['class' => 'col','name' => 'floor', 'label' => 'Etage','value' =>  $property->floor,])
        
        </div>

         <div class="row">

            @include('shared.input', ['class' => 'col','name' => 'city', 'label' => 'Ville','value' =>  $property->city,])
            @include('shared.input', ['class' => 'col','name' => 'addresse', 'label' => 'Addresse','value' =>  $property->addresse,])
            @include('shared.input', ['class' => 'col','name' => 'postal_code', 'label' => 'Code Postale','value' =>  $property->postal_code,])
        
        </div>

        @include('shared.checkbox', ['name' => 'sold', 'label' => 'Vendu','value' =>  $property->sold,])

        <div>
            <button class="btn btn-primary">
                @if ($property->exists)
                    Mettre à jour le bien
                @else
                    Créer le bien
                
                @endif
            </button>
        </div>
@endsection