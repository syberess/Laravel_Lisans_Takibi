<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Models\License;
use Illuminate\Support\Facades\Log;
class SendLicenseEmailJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public License $license)
    {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info('Lisans e-postası gönderildi.',[
            'license_id' => $this->license->id,
            'user_id' => $this->license->user_id,
            'lisense_key' => $this->license->license_key,
        ]);
    }
}
