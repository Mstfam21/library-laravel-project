<?php

namespace App\Http\Controllers\Storage;

use App\Http\Controllers\Controller;
use App\Http\Requests\Storage\StoreStorageRequest;
use App\Http\Requests\Storage\UpdateStorageRequest;
use App\Http\Resources\Api\Storage\StorageResource;
use App\Models\Storage\Storage;
use Illuminate\Http\Request;

class StorageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $storages = Storage::paginate(5);
        return StorageResource::collection($storages);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreStorageRequest $request)
    {
        $values = $request->validated();

        return new StorageResource(Storage::create($values));
    }

    /**
     * Display the specified resource.
     */
    public function show(Storage $storage)
    {
        return new StorageResource($storage);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateStorageRequest $request, Storage $storage)
    {
        $updateValues = $request->validated();

        $storage->update($updateValues);

        return new StorageResource($storage);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Storage $storage)
    {
        $storage->delete();
        return response(status: 204); 
    }
}
