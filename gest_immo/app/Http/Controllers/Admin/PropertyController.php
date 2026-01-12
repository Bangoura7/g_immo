<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminPropertyFormRequest;
use Illuminate\Http\Request;
use App\Models\Property;

class PropertyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('Admin.Properties.index', [
           'properties' => Property::orderBy('created_at', 'desc')->paginate(25)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $property = new Property();
    
        $property->fill([
            'surface' => 48,
            'rooms' => 3,
            'bedrooms' => 1,
            'floor' => 0,
            'price' => 1000000,
            'city' => 'Conakry',
            'addresse' => 'Quartier Almamya',
            'postal_code' => '00224',
            'sold' => false,
        ]);


        return view('Admin.Properties.form', [
            'property' => $property
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AdminPropertyFormRequest $request)
    {
        $property = Property::create($request->all());
        return to_route('admin.property.index')->with('success', "Le bien {$property->title} a été créé avec succès !");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }
    public function edit(Property $property)
    {
      
        return view('Admin.Properties.form', [
            'property' => $property
        ]);
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(AdminPropertyFormRequest $request, Property $property)
    {
        return to_route('admin.property.index')->with('success', "Le bien {$property->title} a été mis à jour avec succès !"); 
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Property  $property)
    {
        $property->delete();
        return to_route('admin.property.index')->with('success', "Le bien {$property->title} a été supprimé avec succès !");
    }
}
