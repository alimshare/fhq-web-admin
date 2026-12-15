<?php

namespace App\Http\Controllers;

use App\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    /**
     * Display a listing of the settings.
     */
    public function index()
    {
        $settings = Setting::all();
        return view('settings.index', compact('settings'));
    }

    /**
     * Show the form for creating a new setting.
     */
    public function create()
    {
        return view('settings.create');
    }

    /**
     * Store a newly created setting in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'key' => 'required|unique:settings',
            'value' => 'nullable',
            'type' => 'required|in:string,int,bool,json,image,file',
            'group' => 'nullable',
            'description' => 'nullable',
            'image' => 'nullable|image|max:2048',
            'file' => 'nullable|file|mimes:docx|max:5120',
        ]);

        if ($data['type'] === 'image' && $request->hasFile('image')) {
            $path = $request->file('image')->store('settings', 'public');
            $data['value'] = '/storage/' . $path;
        }

        if ($data['type'] === 'file' && $request->hasFile('file')) {
            $data['value'] = $request->file('file')->store('template/settings');
        }

        unset($data['image'], $data['file']);
        Setting::create($data);

        return redirect()->route('settings.index')->with('success', 'Setting created successfully.');
    }

    /**
     * Display the specified setting.
     */
    public function show(Setting $setting)
    {
        return view('settings.show', compact('setting'));
    }

    /**
     * Show the form for editing the specified setting.
     */
    public function edit(Setting $setting)
    {
        return view('settings.edit', compact('setting'));
    }

    /**
     * Update the specified setting in storage.
     */
    public function update(Request $request, Setting $setting)
    {
        $rules = [
            'key' => 'required|unique:settings,key,' . $setting->id,
            'value' => 'nullable',
            'type' => 'required|in:string,int,bool,json,image,file',
            'group' => 'nullable',
            'description' => 'nullable',
        ];

        if ($request->input('type') === 'image') {
            $rules['image'] = 'nullable|image|max:2048';
        }

        if ($request->input('type') === 'file') {
            $rules['file'] = 'nullable|file|mimes:docx|max:5120';
        }

        $data = $request->validate($rules);

        if ($data['type'] === 'image' && $request->hasFile('image')) {
            $path = $request->file('image')->store('settings', 'public');
            $data['value'] = '/storage/' . $path;
            $data['type'] = 'image';
        }

        if ($data['type'] === 'file') {
            if ($request->hasFile('file')) {
                $this->deleteStoredFile($setting);
                $data['value'] = $request->file('file')->store('template/settings');
            } elseif (filter_var($request->input('remove_file'), FILTER_VALIDATE_BOOLEAN)) {
                $this->deleteStoredFile($setting);
                $data['value'] = null;
            } else {
                $data['value'] = $setting->value; // jangan timpa path file dari input teks
            }
        }

        unset($data['image'], $data['file']);
        $setting->update($data);

        return redirect()->route('settings.index')->with('success', 'Setting updated successfully.');
    }

    /**
     * Download the file stored in a `file` type setting.
     */
    public function download(Setting $setting)
    {
        abort_unless($setting->type === 'file' && $setting->value && Storage::exists($setting->value), 404);

        return Storage::download($setting->value, $setting->key.'.docx');
    }

    private function deleteStoredFile(Setting $setting)
    {
        if ($setting->type === 'file' && $setting->value) {
            Storage::delete($setting->value);
        }
    }

    /**
     * Remove the specified setting from storage.
     */
    public function destroy(Setting $setting)
    {
        $setting->delete();

        return redirect()->route('settings.index')->with('success', 'Setting deleted successfully.');
    }
}
