<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Image;
use App\Models\EncryptionLog;

class SyncEncryptionLogs extends Command
{
    protected $signature   = 'logs:sync';
    protected $description = 'Create encryption logs for the existing images.';

    public function handle()
    {
        // Jinke logs nahi hain woh images
        $images = Image::whereNotIn('id', 
                EncryptionLog::select('image_id')->distinct()
            )
            ->whereIn('status', ['uploaded', 'encrypted', 'decrypted'])
            ->get();

        $this->info("Total images found: {$images->count()}");

        $bar = $this->output->createProgressBar($images->count());
        $bar->start();

        foreach ($images as $image) {

            // Upload log
            EncryptionLog::create([
                'user_id'          => $image->user_id,
                'image_id'         => $image->id,
                'action'           => 'upload',
                'algorithms'       => $image->algorithms_used,
                'duration_seconds' => null,
                'ip_address'       => null,
                'status'           => 'success',
                'created_at'       => $image->created_at,
            ]);

            // Encrypt log
            if (in_array($image->status, ['encrypted', 'decrypted'])) {
                EncryptionLog::create([
                    'user_id'          => $image->user_id,
                    'image_id'         => $image->id,
                    'action'           => 'encrypt',
                    'algorithms'       => $image->algorithms_used,
                    'duration_seconds' => $image->encryption_time,
                    'ip_address'       => null,
                    'status'           => 'success',
                    'created_at'       => $image->updated_at,
                ]);
            }

            // Decrypt log
            if ($image->status === 'decrypted' && $image->decrypted_path) {
                EncryptionLog::create([
                    'user_id'          => $image->user_id,
                    'image_id'         => $image->id,
                    'action'           => 'decrypt',
                    'algorithms'       => $image->algorithms_used,
                    'duration_seconds' => null,
                    'ip_address'       => null,
                    'status'           => 'success',
                    'created_at'       => $image->updated_at,
                ]);
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info('Logs sync complete!');
    }
}