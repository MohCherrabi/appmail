<?php

namespace App\Console\Commands;

use App\Models\VerificationId;
use Illuminate\Console\Command;

class GenerateVerificationIds extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'verification:generate {count=10 : Number of verification IDs to generate}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate random verification IDs';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $count = (int) $this->argument('count');

        $this->info("Generating {$count} random verification IDs...");

        $bar = $this->output->createProgressBar($count);
        $bar->start();

        for ($i = 0; $i < $count; $i++) {
            $verificationId = $this->generateRandomVerificationId();

            VerificationId::create([
                'verification_id' => $verificationId,
                'is_used' => false
            ]);

            $bar->advance();
        }

        $bar->finish();
        $this->newLine();

        $this->info("Successfully generated {$count} verification IDs!");

        // Show some examples
        $examples = VerificationId::where('is_used', false)
            ->latest()
            ->take(5)
            ->pluck('verification_id')
            ->toArray();

        if (!empty($examples)) {
            $this->info("Examples of generated IDs:");
            foreach ($examples as $id) {
                $this->line("  - {$id}");
            }
        }
    }

    /**
     * Generate a random verification ID
     */
    private function generateRandomVerificationId(): string
    {
        // Generate 6 characters: 3 letters + 3 numbers
        $letters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $numbers = '0123456789';

        $randomLetters = '';
        $randomNumbers = '';

        // Generate 3 random letters
        for ($i = 0; $i < 3; $i++) {
            $randomLetters .= $letters[rand(0, strlen($letters) - 1)];
        }

        // Generate 3 random numbers
        for ($i = 0; $i < 3; $i++) {
            $randomNumbers .= $numbers[rand(0, strlen($numbers) - 1)];
        }

        return $randomLetters . $randomNumbers;
    }
}
