<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMessageContactDirectRequest;
use App\Http\Requests\UpdateMessageContactDirectRequest;
use App\Models\MessageContactDirect;

class MessageContactDirectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $messageContactDirects = MessageContactDirect::all();
        return $this->customJsonResponse("Listes des messages récupérés : ", $messageContactDirects);
    }

}
