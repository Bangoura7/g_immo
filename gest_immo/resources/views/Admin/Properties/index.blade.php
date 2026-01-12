@extends('Admin.admin')


@section('titre', 'Tous les biens')

@section('content')


        <div class="d-flex justify-content-between align-items-center">

            <h1>@yield('titre')</h1>
            <a href="{{ route('admin.property.create') }}" class="btn btn-primary">Ajouter un bien</a>

        </div>
        

        <table class="table table-striped">

            <thead>

                <tr>
                    <th>Titre</th>
                    <th>Surface</th>
                    <th>Prix</th>
                    <th>Ville</th>
                    <th class="text-end">Actions</th>
                </tr>

            </thead>

            <tbody>

                @foreach ($properties as $property)
                    <tr>
                        <td>{{ $property->title }}</td>
                        <td>{{ $property->surface }} m²</td>
                        <td>{{ number_format($property->price, 0, ',', ' ') }} GNF</td>
                        <td>{{ $property->city }}</td>
                        <td class="text-end">
                            
                            <div class="d-flex justify-content-end gap-2">

                                <a href="{{ route('admin.property.edit', $property) }}" class="btn btn-primary btn-sm">Éditer</a>

                                <form action="{{ route('admin.property.destroy', $property) }}" method="post" class="d-inline">

                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce bien ?')">Supprimer</button>

                                </form>

                            </div>

                        </td>
                    </tr>
                @endforeach

            </tbody>

        </table>

        {{ $properties->links() }}

   

@endsection
