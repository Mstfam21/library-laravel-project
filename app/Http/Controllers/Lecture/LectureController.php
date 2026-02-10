<?php

namespace App\Http\Controllers\Lecture;

use App\Http\Controllers\Controller;
use App\Http\Requests\Lecture\StoreLectureRequest;
use App\Http\Requests\Lecture\UpdateLectureRequest;
use App\Http\Resources\Api\Lecture\LectureResource;
use App\Models\Lecture\Lecture;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LectureController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $lecutres = Lecture::all();

        return LectureResource::collection($lecutres);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLectureRequest $request)
    {
        $values = $request->validated();
        return DB::transaction(function () use ($values) {

            $lecture = Lecture::create($values);
            $lecture->categories()->sync($values);

            $lecture->load('categories');

            return new LectureResource($lecture);
        });
    }

    /**
     * Display the specified resource.
     */
    public function show(Lecture $lecture, Request $request)
    {
        $relations = explode(',', $request->get('include', ''));
        $lecture->load(array_intersect($relations, ['storage', 'categories']));
        return  new LectureResource($lecture);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateLectureRequest $request, Lecture $lecture)
    {
        $values = $request->validated();
        return DB::transaction(function () use ($values, $lecture) {
            $lecture->update($values);
            $lecture->categories()->sync($values);

            $lecture->load('categories');

            return new LectureResource($lecture);
        });
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Lecture $lecture)
    {
        $lecture->delete();
        return response(status: 204); 
    }
}
