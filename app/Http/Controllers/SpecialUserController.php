<?php

namespace App\Http\Controllers;

use App\Models\SpecialUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SpecialUserController extends Controller
{
    public function index()
    {
        $vips = SpecialUser::with(['frame','entranceEffect','car','flyingMessage','gifts'])
            ->latest()
            ->paginate(20);

        return view('special_users.index', compact('vips'));
    }

    public function create()
    {
        return view('special_users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:20',
            'coin_threshold' => 'required|string|max:20',
            'validity' => 'required|string',

            'vip_icon' => 'nullable|max:50048',
            'vip_image' => 'nullable|max:50048',

            // hasOne images
            'frame_image' => 'nullable|max:50048',
            'entrance_effect_image' => 'nullable|max:50048',
            'car_image' => 'nullable|max:50048',
            'flying_message_image' => 'nullable|max:50048',

            // gifts (multiple)
            'gift_images' => 'nullable|array',
            'gift_images.*' => 'max:50048',
            'gift_status' => 'nullable|array',
            'gift_status.*' => 'nullable|in:active,deactivated',
        ]);

        DB::transaction(function () use ($request) {

            $vip = SpecialUser::create([
                'name' => $request->name,
                'coin_threshold' => $request->coin_threshold,
                'validity' => $request->validity,
                'vip_icon' => $this->uploadImage($request, 'vip_icon', 'vip/icons'),
                'vip_image' => $this->uploadImage($request, 'vip_image', 'vip/images'),
            ]);

            // hasOne: updateOrCreate only if file exists
            $this->saveHasOneFile($vip, 'frame', 'frame_image', 'frame');
            $this->saveHasOneFile($vip, 'entranceEffect', 'entrance_effect_image', 'entrance');
            $this->saveHasOneFile($vip, 'car', 'car_image', 'cars');
            $this->saveHasOneFile($vip, 'flyingMessage', 'flying_message_image', 'flying');

            // gifts: multiple
            if ($request->hasFile('gift_images')) {
                $statuses = $request->gift_status ?? [];

                foreach ($request->file('gift_images') as $i => $file) {
                    $path = $this->uploadSingleFile($file, 'gift_images');

                    $vip->gifts()->create([
                        'image' => $path,
                        'status' => $statuses[$i] ?? 'active',
                    ]);
                }
            }
        });

        return redirect()->route('special-users.index')->with('success', 'VIP created successfully!');
    }

    public function show($id)
    {
        $vip = SpecialUser::with(['frame','entranceEffect','car','flyingMessage','gifts'])->findOrFail($id);
        return view('special_users.show', compact('vip'));
    }

    public function edit($id)
    {
        $vip = SpecialUser::with(['frame','entranceEffect','car','flyingMessage','gifts'])->findOrFail($id);
        return view('special_users.edit', compact('vip'));
    }

    public function update(Request $request, $id)
    {
        $vip = SpecialUser::with(['frame','entranceEffect','car','flyingMessage','gifts'])->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:20',
            'coin_threshold' => 'required|string|max:20',
            'validity' => 'required|string',

            'vip_icon' => 'nullable|max:50048',
            'vip_image' => 'nullable|max:50048',

            // hasOne images
            'frame_image' => 'nullable|max:50048',
            'entrance_effect_image' => 'nullable|max:50048',
            'car_image' => 'nullable|max:50048',
            'flying_message_image' => 'nullable|max:50048',

            // gifts (add new)
            'gift_images' => 'nullable|array',
            'gift_images.*' => 'max:50048',
            'gift_status' => 'nullable|array',
            'gift_status.*' => 'nullable|in:active,deactivated',

            // gifts (delete selected)
            'delete_gift_ids' => 'nullable|array',
            'delete_gift_ids.*' => 'integer',
        ]);

        DB::transaction(function () use ($request, $vip) {

            // -------------------------
            // update main vip
            // -------------------------
            $vip->name = $request->name;
            $vip->coin_threshold = $request->coin_threshold;
            $vip->validity = $request->validity;

            // replace vip_icon
            if ($request->hasFile('vip_icon')) {
                $this->deletePublicFile($vip->vip_icon);
                $vip->vip_icon = $this->uploadImage($request, 'vip_icon', 'vip/icons');
            }

            // replace vip_image
            if ($request->hasFile('vip_image')) {
                $this->deletePublicFile($vip->vip_image);
                $vip->vip_image = $this->uploadImage($request, 'vip_image', 'vip/images');
            }

            $vip->save();

            // -------------------------
            // replace hasOne images
            // -------------------------
            $this->replaceHasOneFile($vip, 'frame', 'frame_image', 'frame');
            $this->replaceHasOneFile($vip, 'entranceEffect', 'entrance_effect_image', 'entrance');
            $this->replaceHasOneFile($vip, 'car', 'car_image', 'cars');
            $this->replaceHasOneFile($vip, 'flyingMessage', 'flying_message_image', 'flying');

            // -------------------------
            // delete selected gifts
            // -------------------------
            $deleteIds = $request->delete_gift_ids ?? [];
            if (!empty($deleteIds)) {
                $gifts = $vip->gifts()->whereIn('id', $deleteIds)->get();

                foreach ($gifts as $gift) {
                    $this->deletePublicFile($gift->image);
                    $gift->delete();
                }
            }

            // -------------------------
            // add new gifts
            // -------------------------
            if ($request->hasFile('gift_images')) {
                $statuses = $request->gift_status ?? [];

                foreach ($request->file('gift_images') as $i => $file) {
                    $path = $this->uploadSingleFile($file, 'gift_images');

                    $vip->gifts()->create([
                        'image' => $path,
                        'status' => $statuses[$i] ?? 'active',
                    ]);
                }
            }
        });

        return redirect()->route('special-users.edit', $vip->id)->with('success', 'VIP updated successfully!');
    }

    public function destroy($id)
    {
        $vip = SpecialUser::with(['frame','entranceEffect','car','flyingMessage','gifts'])->findOrFail($id);

        DB::transaction(function () use ($vip) {

            // delete vip images
            $this->deletePublicFile($vip->vip_icon);
            $this->deletePublicFile($vip->vip_image);

            // delete hasOne images (and rows will be deleted by FK cascade, but images must be deleted manually)
            if ($vip->frame) $this->deletePublicFile($vip->frame->image);
            if ($vip->entranceEffect) $this->deletePublicFile($vip->entranceEffect->image);
            if ($vip->car) $this->deletePublicFile($vip->car->image);
            if ($vip->flyingMessage) $this->deletePublicFile($vip->flyingMessage->image);

            // delete gift images
            foreach ($vip->gifts as $gift) {
                $this->deletePublicFile($gift->image);
            }

            $vip->delete(); // cascades children rows
        });

        return redirect()->route('special-users.index')->with('success', 'VIP deleted successfully!');
    }

    // =========================================================
    // Helpers (your upload system with move() to public_path)
    // =========================================================

    private function uploadImage(Request $request, string $fieldName, string $folder): ?string
    {
        if (!$request->hasFile($fieldName)) return null;

        $file = $request->file($fieldName);
        return $this->uploadSingleFile($file, $folder);
    }

    private function uploadSingleFile($file, string $folder): string
    {
        $timestamp = time();
        $filename = $timestamp . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

        $destination = public_path($folder);

        if (!file_exists($destination)) {
            mkdir($destination, 0755, true);
        }

        $file->move($destination, $filename);

        return $folder . '/' . $filename; // save this in DB
    }

    private function deletePublicFile(?string $relativePath): void
    {
        if (!$relativePath) return;

        $fullPath = public_path($relativePath);
        if (file_exists($fullPath)) {
            @unlink($fullPath);
        }
    }

    /**
     * Create hasOne row if file exists (STORE)
     */
    private function saveHasOneFile(SpecialUser $vip, string $relationName, string $fieldName, string $folder): void
    {
        if (!$vip->$relationName() || !$vip->$relationName) {
            // ok
        }

        if (!request()->hasFile($fieldName)) return;

        $path = $this->uploadImage(request(), $fieldName, $folder);

        $vip->$relationName()->updateOrCreate(
            ['vip_id' => $vip->id],
            ['image' => $path]
        );
    }

    /**
     * Replace hasOne image + delete old file (UPDATE)
     */
    private function replaceHasOneFile(SpecialUser $vip, string $relationName, string $fieldName, string $folder): void
    {
        if (!request()->hasFile($fieldName)) return;

        $old = $vip->$relationName; // loaded relation model or null
        if ($old && !empty($old->image)) {
            $this->deletePublicFile($old->image);
        }

        $path = $this->uploadImage(request(), $fieldName, $folder);

        $vip->$relationName()->updateOrCreate(
            ['vip_id' => $vip->id],
            ['image' => $path]
        );
    }
}
