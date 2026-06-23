<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SettingsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Settings page load karo
    public function index()
    {
        $data = [];
        $data['settings'] = auth()->user()->getSettings();
        $data['algorithm_arr'] = ['quantum' => 'Quantum Encryption', 'chaos' => 'Chaos Encryption', 'dna' => 'DNA Encryption'];
        $data['encryption_strength_arr'] = ['128' => '128-bit (Fast)', '256' => '256-bit (Standard)', '512' => '512-bit (High Security)', 'quantum' => 'Quantum-resistant'];
        $data['output_format_arr'] = ['same' => 'Same as input', 'png' => 'PNG', 'jpg' => 'JPEG', 'webp' => 'WebP', 'encrypted' => 'Encrypted Format (.enc)'];
        $data['parallel_processing_arr'] = [
            '1' => '1 image at a time',
            '2' => '2 images simultaneously',
            '4' => '4 images simultaneously',
            '8' => '8 images simultaneously',
        ];

        return view('settings', $data);
    }

    // Save karo — tab ke hisaab se
    public function update(Request $request)
    {
        $tab = $request->input('tab', 'encryption');
        if ($request->input('auto_encrypt') && $request->input('auto_encrypt') == 'on') {

            $request->input('auto_encrypt', '1');
        }
        $rules = match ($tab) {
            'encryption' => [
                'default_algorithm' => 'required|in:quantum,chaos,dna,hybrid',
                'encryption_strength' => 'required|in:128,256,512',
                'auto_encrypt' => 'nullable',
                'keep_original' => 'nullable',
                'output_format' => 'required|in:same,png,jpg',
                'parallel_processing' => 'required|in:1,2,4,8',
                'quality_speed' => 'required|integer|min:0|max:100',
                'gpu_acceleration' => 'nullable',
            ],
            'account' => [
                'name' => 'required|min:4|max:100',
                'email' => 'required|min:4|max:100',
            ],
            'privacy' => [
                'anonymous_data_collection' => 'boolean',
                'auto_delete_originals' => 'boolean',
                'encrypt_metadata' => 'boolean',
                'data_retention_days' => 'required|in:7,30,90,365,0',
            ],
            'notifications' => [
                'email_notifications' => 'boolean',
                'encryption_complete_alerts' => 'boolean',
                'security_alerts' => 'boolean',
                'product_newsletter' => 'boolean',
                'notification_frequency' => 'required|in:instant,daily,weekly',
            ],
            'advanced' => [
                'encryption_mode' => 'required|in:standard,cbc,ctr',
                'key_rotation' => 'required|in:never,weekly,monthly,yearly',
                'detailed_logging' => 'boolean',
            ],
            default => [],
        };

        $validated = $request->validate($rules);
        // Checkboxes jo untick hon unhe false karo

        $booleanFields = [
            'auto_encrypt',
            'keep_original',
            'gpu_acceleration',
            'anonymous_data_collection', 'auto_delete_originals',
            'encrypt_metadata', 'email_notifications',
            'encryption_complete_alerts', 'security_alerts',
            'product_newsletter', 'detailed_logging',
        ];

        foreach ($booleanFields as $field) {
            if (in_array($field, array_keys($rules))) {
                $validated[$field] = $request->boolean($field);
            }
        }

        $save = auth()->user()->getSettings()->update($validated);

        if ($save) {
            return redirect('/settings?tab='.$tab)->with('success', 'settings saved');
        }

    }

    // API Key generate karo
    public function generateApiKey()
    {
        $apiKey = 'cs_'.Str::random(40);

        auth()->user()->getSettings()->update(['api_key' => $apiKey]);

        return response()->json([
            'status' => true,
            'api_key' => $apiKey,
        ]);
    }

    // Account delete karo
    public function deleteAccount(Request $request)
    {
        $request->validate([
            'password' => 'required|current_password',
        ]);

        $user = auth()->user();

        // User ki saari images aur files delete karo
        foreach ($user->images as $image) {
            foreach ([
                $image->original_path,
                $image->encrypted_path ? str_replace('storage/', '', $image->encrypted_path) : null,
                $image->decrypted_path ? str_replace('storage/', '', $image->decrypted_path) : null,
            ] as $path) {
                if ($path && Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }
            }
        }

        auth()->logout();
        $user->delete(); // Cascade: settings, images, logs sab delete

        return response()->json([
            'status' => true,
            'redirect' => route('login'),
        ]);
    }

    // Settings reset karo
    public function reset()
    {
        $settings = auth()->user()->getSettings();
        $settings->delete();
        auth()->user()->getSettings(); // Default se naya banao

        return response()->json([
            'status' => true,
            'message' => 'Settings reset to defaults!',
        ]);
    }

    public function profileSave(Request $request)
    {
        $user = auth()->user();

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|min:4|max:100',
            'email' => [
                'required',
                'email',
                'max:100',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'current_password' => [
                'required_with:new_password,confirm_password',
                function ($attribute, $value, $fail) use ($request, $user) {

                    if (
                        ($request->filled('new_password') || $request->filled('confirm_password'))
                        && ! Hash::check($value, $user->password)
                    ) {
                        $fail('Current password is incorrect.');
                    }
                },
            ],
            'new_password' => 'nullable|required_with:current_password,confirm_password|min:8',
            'confirm_password' => 'nullable|required_with:current_password,new_password|same:new_password',
        ]);
        
        if ($validator->fails()) {
            return redirect('/settings?tab=account')
                ->withErrors($validator)
                ->withInput();
        }

        $validated = $validator->validated();

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        if ($request->filled('new_password')) {
            $updateData['password'] = Hash::make($request->new_password);
        }

        $user->update($updateData);

        return redirect('/settings?tab=account')
            ->with('success', 'Settings saved successfully.');
    }
}
