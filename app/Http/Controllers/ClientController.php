<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Services\ApiResponse;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //Check if the token allows this result:
        if (!auth()->user()->tokenCan("clients:list")) {
            return ApiResponse::error("Access denied.", 401);
        }

        //Return all clients in the database:
        return ApiResponse::success(Client::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //Validate the request:
        $request->validate([
            "name" => "required",
            "email" => "required|email|unique:clients",
            "phone" => "required"
        ]);

        //Add a new client to the database:
        $client = Client::create($request->all());

        return ApiResponse::success($client);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //Check if the token allows this result:
        if (!auth()->user()->tokenCan("clients:detail")) {
            return ApiResponse::error("Access denied.", 401);
        }
        
        //Show client details:
        $client = Client::find($id);

        //Return a response:
        if ($client) {
            return ApiResponse::success($client);
        } else {
            return ApiResponse::error("Client not found.");
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //Validate the request:
        $request->validate([
            "name" => "required",
            "email" => "required|email|unique:clients,email," . $id,
            "phone" => "required"
        ]);

        //Update the client data in database:
        $client = Client::find($id);

        if ($client) {
            $client->update($request->all());
            return ApiResponse::success($client);
        } else {
            return ApiResponse::error("Client not found.");
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //Delete the client:
        $client = Client::find($id);

        if ($client) {
            $client->delete();
            return ApiResponse::success("Client deleted successfully.");
        } else {
            return ApiResponse::error("Client not found.");
        }
    }
}
