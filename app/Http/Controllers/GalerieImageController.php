<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGalerieImageRequest;
use App\Http\Requests\UpdateGalerieImageRequest;
use App\Models\GalerieImage;

class GalerieImageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $galerieImages = GalerieImage::all();
        return $this->customJsonResponse("Listes des images récupérées : ", $galerieImages);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreGalerieImageRequest $request)
    {
        $galerieImage = new GalerieImage();
        $galerieImage->fill($request->validated());
        
        if ($request->hasFile('chemin_storage')) {
            $galerieImage->chemin_storage = $request->file('chemin_storage')->store('public/galerie_images');
        }

        $galerieImage->save();
        return $this->customJsonResponse("Image créée", $galerieImage);
    }

    /**
     * Display the specified resource.
     */
    public function show(GalerieImage $galerieImage)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(GalerieImage $galerieImage)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateGalerieImageRequest $request, GalerieImage $galerieImage)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(GalerieImage $galerieImage)
    {
        //
    }
}
