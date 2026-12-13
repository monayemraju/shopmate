<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BannerController extends Controller
{
    public function index()
    {
        return view('admin.banners.index', [
            'banners' => Banner::orderBy('sort_order')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.banners.form', ['banner' => new Banner()]);
    }

    public function store(Request $request)
    {
        $data = $this->check($request, true);

        $this->save(new Banner(), $data, $request);

        return redirect('/admin/banners')->with('success', 'Banner added');
    }

    public function edit($id)
    {
        return view('admin.banners.form', ['banner' => Banner::findOrFail($id)]);
    }

    public function update(Request $request, $id)
    {
        $banner = Banner::findOrFail($id);
        $data = $this->check($request, false);

        $this->save($banner, $data, $request);

        return redirect('/admin/banners')->with('success', 'Banner updated');
    }

    public function destroy($id)
    {
        $banner = Banner::findOrFail($id);

        $this->removeImage($banner->image);
        $banner->delete();

        return redirect('/admin/banners')->with('success', 'Banner deleted');
    }

    private function check(Request $request, bool $isNew)
    {
        return $request->validate([
            'title' => 'required|string|max:120',
            'subtitle' => 'nullable|string|max:200',
            'badge' => 'nullable|string|max:30',
            'button_text' => 'required|string|max:30',
            'link' => ['required', 'string', 'max:255', 'regex:/^(\/|https?:\/\/)/'],
            'sort_order' => 'nullable|integer|min:0|max:999',
            'image' => [$isNew ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ], [
            'link.regex' => 'The link must start with / (like /shop) or with https://',
            'image.max' => 'The image must be 3 MB or smaller',
            'image.mimes' => 'The image must be a JPG, PNG or WebP file',
        ]);
    }

    private function save(Banner $banner, array $data, Request $request)
    {
        $banner->title = $data['title'];
        $banner->subtitle = $data['subtitle'] ?? null;
        $banner->badge = $data['badge'] ?? null;
        $banner->button_text = $data['button_text'];
        $banner->link = $data['link'];
        $banner->sort_order = $data['sort_order'] ?? 0;
        $banner->is_active = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $this->removeImage($banner->image);

            $name = Str::random(20) . '.' . $request->file('image')->extension();
            $request->file('image')->move(public_path('uploads/banners'), $name);
            $banner->image = 'uploads/banners/' . $name;
        }

        $banner->save();
    }

    private function removeImage(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/')) {
            @unlink(public_path($path));
        }
    }
}
